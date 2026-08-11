<?php

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Theme Setup
|--------------------------------------------------------------------------
*/

function company_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus(array(
        'primary' => 'Primary Menu'
    ));
}

add_action('after_setup_theme', 'company_theme_setup');


/*
|--------------------------------------------------------------------------
| Load CSS and JavaScript
|--------------------------------------------------------------------------
*/

function company_enqueue_assets()
{
    wp_enqueue_style(
        'company-style',
        get_template_directory_uri() . '/css/main.css',
        array(),
        '1.0'
    );

    wp_enqueue_script(
        'company-script',
        get_template_directory_uri() . '/js/main.js',
        array(),
        '1.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'company_enqueue_assets');


/*
|--------------------------------------------------------------------------
| Redirect users after login
|--------------------------------------------------------------------------
*/

function company_login_redirect($redirect_to,$request,$user){

    if(!isset($user->roles)){

        return home_url('/login');

    }

    if(in_array('administrator',$user->roles)){

        return home_url('/admin-dashboard');

    }

    return home_url('/order');

}

add_filter(
    'login_redirect',
    'company_login_redirect',
    10,
    3
);

/*
|--------------------------------------------------------------------------
| Protect Pages
|--------------------------------------------------------------------------
*/

function company_protect_pages()
{

    if (is_admin()) {
        return;
    }

    $public_pages = array(
        'login'
    );

    if (is_page($public_pages)) {
        return;
    }

    if (!is_user_logged_in()) {

        wp_redirect(home_url('/login'));

        exit;
    }

}

add_action('template_redirect', 'company_protect_pages');

function company_register_order_meta()
{

    register_post_meta('bento_order', 'employee_id', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'integer'
    ));

    register_post_meta('bento_order', 'menu_id', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'integer'
    ));

    register_post_meta('bento_order', 'notes', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string'
    ));

    register_post_meta('bento_order', 'order_date', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string'
    ));

    register_post_meta('bento_order', 'submit_time', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string'
    ));

}

add_action(
    'init',
    'company_register_order_meta'
);

function company_register_post_types() {

    register_post_type('bento_menu', array(
        'label' => 'Bento Menus',
        'public' => true,
        'show_in_menu' => true,
        'supports' => array('title'),
    ));

    register_post_type('bento_order', array(
        'label' => 'Orders',
        'public' => false,
        'show_ui' => true,
        'supports' => array('title'),
    ));

}

add_action('init', 'company_register_post_types');

function company_get_order_for_date($user_id, $date_string)
{
    $orders = get_posts(array(
        'post_type' => 'bento_order',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'meta_query' => array(
            'relation' => 'AND',
            array(
                'key' => 'employee_id',
                'value' => (int) $user_id
            ),
            array(
                'key' => 'order_date',
                'value' => $date_string
            )
        ),
        'orderby' => 'date',
        'order' => 'DESC'
    ));

    return $orders ? $orders[0] : null;
}

function company_is_order_locked_for_date($date_string)
{
    $today = current_time('Y-m-d');

    if ($date_string < $today) {
        return true;
    }

    if ($date_string > $today) {
        return false;
    }

    return current_time('H:i') >= '08:00';
}

function company_upsert_order_for_date($user, $date_string, $menu_id, $notes)
{
    $existing_order = company_get_order_for_date($user->ID, $date_string);

    if ((int) $menu_id <= 0) {
        if ($existing_order) {
            wp_delete_post($existing_order->ID, true);
        }

        return null;
    }

    $order_id = $existing_order ? $existing_order->ID : wp_insert_post(array(
        'post_type' => 'bento_order',
        'post_status' => 'publish',
        'post_title' => $user->display_name . ' - ' . $date_string
    ), true);

    if (is_wp_error($order_id)) {
        wp_die($order_id->get_error_message());
    }

    wp_update_post(array(
        'ID' => $order_id,
        'post_title' => $user->display_name . ' - ' . $date_string,
        'post_status' => 'publish'
    ));

    update_post_meta($order_id, 'employee_id', $user->ID);
    update_post_meta($order_id, 'menu_id', (int) $menu_id);
    update_post_meta($order_id, 'notes', $notes);
    update_post_meta($order_id, 'order_date', $date_string);
    update_post_meta($order_id, 'submit_time', current_time('H:i:s'));

    return $order_id;
}

/*
|--------------------------------------------------------------------------
| Submit Bento Order
|--------------------------------------------------------------------------
*/

function submit_bento_order()
{

    if (!is_user_logged_in()) {

        wp_redirect(home_url('/login'));
        exit;

    }

    check_admin_referer('submit_bento_order');

    $user = wp_get_current_user();

    $selected_month = sanitize_text_field($_POST['selected_month'] ?? current_time('Y-m'));
    $selected_date = sanitize_text_field($_POST['selected_date'] ?? current_time('Y-m-d'));

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selected_date)) {
        $selected_date = current_time('Y-m-d');
    }

    if (company_is_order_locked_for_date($selected_date)) {
        wp_redirect(home_url('/order?month=' . urlencode($selected_month) . '&date=' . urlencode($selected_date) . '&error=locked'));
        exit;
    }

    $menu_id = isset($_POST['bento_menu'])
        ? intval($_POST['bento_menu'])
        : 0;

    $notes = isset($_POST['notes'])
        ? sanitize_textarea_field($_POST['notes'])
        : '';

    company_upsert_order_for_date($user, $selected_date, $menu_id, $notes);

    wp_redirect(home_url('/order?month=' . urlencode($selected_month) . '&date=' . urlencode($selected_date) . '&success=1'));

    exit;

}

add_action(
    'admin_post_submit_bento_order',
    'submit_bento_order'
);

function export_bento_csv(){

    check_admin_referer('export_csv');

    if(!current_user_can('administrator')){
        wp_die('Unauthorized');
    }

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename=today-orders.csv');

    $output=fopen('php://output','w');

    fputcsv($output,array(
        'Employee',
        'Lunch',
        'Notes',
        'Time'
    ));

    $today=current_time('Y-m-d');

    $orders=get_posts(array(

        'post_type'=>'bento_order',

        'posts_per_page'=>-1,

        'meta_key'=>'order_date',

        'meta_value'=>$today

    ));

    foreach($orders as $order){

        $employee=get_userdata(
            get_post_meta($order->ID,'employee_id',true)
        );

        $menu=get_post(
            get_post_meta($order->ID,'menu_id',true)
        );

        fputcsv($output,array(

            $employee->display_name,

            $menu->post_title,

            get_post_meta($order->ID,'notes',true),

            get_post_meta($order->ID,'submit_time',true)

        ));

    }

    fclose($output);

    exit;

}

add_action(
    'admin_post_export_bento_csv',
    'export_bento_csv'
);

function export_monthly_report(){

    if(!current_user_can('administrator')){
        wp_die('Unauthorized');
    }

    check_admin_referer('monthly_report');

    $month=sanitize_text_field($_POST['month']);

    header('Content-Type:text/csv');
    header(
        'Content-Disposition: attachment; filename=monthly-report.csv'
    );

    $output=fopen('php://output','w');

    fputcsv($output,array(

        'Date',
        'Employee',
        'Lunch',
        'Notes'

    ));

    $orders=get_posts(array(

        'post_type'=>'bento_order',

        'posts_per_page'=>-1

    ));

    foreach($orders as $order){

        $date=get_post_meta(
            $order->ID,
            'order_date',
            true
        );

        if(strpos($date,$month)!==0){

            continue;

        }

        $employee=get_userdata(

            get_post_meta(
                $order->ID,
                'employee_id',
                true
            )

        );

        $menu=get_post(

            get_post_meta(
                $order->ID,
                'menu_id',
                true
            )

        );

        fputcsv($output,array(

            $date,

            $employee->display_name,

            $menu->post_title,

            get_post_meta(
                $order->ID,
                'notes',
                true
            )

        ));

    }

    fclose($output);

    exit;

}

add_action(
'admin_post_export_monthly_report',
'export_monthly_report'
);