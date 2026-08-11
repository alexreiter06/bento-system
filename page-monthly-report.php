<?php
/*
Template Name: Monthly Report
*/

if (!is_user_logged_in()) {
    wp_redirect(home_url('/login'));
    exit;
}

if (!current_user_can('administrator')) {
    wp_die('You do not have permission to access this page.');
}

get_header();

$selected_month = isset($_GET['month'])
    ? sanitize_text_field($_GET['month'])
    : date('Y-m');

$orders = get_posts(array(
    'post_type' => 'bento_order',
    'posts_per_page' => -1,
    'orderby' => 'date',
    'order' => 'ASC'
));

$monthly_orders = array();

foreach ($orders as $order) {

    $order_date = get_post_meta($order->ID, 'order_date', true);

    if (strpos($order_date, $selected_month) === 0) {
        $monthly_orders[] = $order;
    }
}
?>

<div class="dashboard-container">

<h2>月間注文レポート</h2>

<form method="GET">

<label>対象月</label>

<input
type="month"
name="month"
value="<?php echo esc_attr($selected_month); ?>">

<button type="submit">

表示

</button>

</form>

<form
method="POST"
action="<?php echo admin_url('admin-post.php');?>">

<?php wp_nonce_field('monthly_report'); ?>

<input
type="hidden"
name="action"
value="export_monthly_report">

<input
type="hidden"
name="month"
value="<?php echo esc_attr($selected_month); ?>">

<button>

月間CSVをダウンロード

</button>

</form>

<hr>

<?php

$totals = array();

foreach($monthly_orders as $order){

    $menu = get_post_meta(
        $order->ID,
        'menu_id',
        true
    );

    if(!isset($totals[$menu])){

        $totals[$menu]=0;

    }

    $totals[$menu]++;

}

?>

<h3>月間集計</h3>

<table class="order-table">

<tr>

<th>お弁当</th>

<th>Orders</th>

</tr>

<?php

foreach($totals as $menu=>$count){

?>

<tr>

<td>

<?php echo esc_html(get_the_title($menu)); ?>

</td>

<td>

<?php echo $count; ?>

</td>

</tr>

<?php

}

?>

</table>

<h3>注文一覧</h3>

<table class="order-table">

<tr>

<th>日付</th>
<th>社員名</th>
<th>お弁当</th>
<th>備考</th>

</tr>

<?php

foreach($monthly_orders as $order){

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

?>

<tr>

<td>

<?php

echo esc_html(

get_post_meta(
$order->ID,
'order_date',
true
)

);

?>

</td>

<td>

<?php echo esc_html($employee->display_name); ?>

</td>

<td>

<?php echo esc_html($menu->post_title); ?>

</td>

<td>

<?php

echo esc_html(

get_post_meta(
$order->ID,
'notes',
true
)

);

?>

</td>

</tr>

<?php

}

?>

</table>

<?php get_footer(); ?>

<br>
