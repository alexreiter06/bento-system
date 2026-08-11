<?php
/*
Template Name: Admin Dashboard
*/

if (!is_user_logged_in()) {
    wp_redirect(home_url('/login'));
    exit;
}

if (!current_user_can('administrator')) {
    wp_die('You do not have permission to access this page.');
}

get_header();

$today = current_time('Y-m-d');

$orders = get_posts(array(
    'post_type' => 'bento_order',
    'posts_per_page' => -1,
    'meta_key' => 'order_date',
    'meta_value' => $today,
    'orderby' => 'title',
    'order' => 'ASC'
));
?>

<div class="dashboard-container">

<h2>本日の注文一覧</h2>

<?php if(empty($orders)): ?>

<p>本日の注文はありません。</p>

<?php else: ?>
<?php

$totals = array();

foreach($orders as $order){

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

<h3>本日の集計</h3>

<ul>

<?php

foreach($totals as $menu=>$count){

    echo "<li>";

    echo get_the_title($menu);

    echo " : ";

    echo $count;

    echo "</li>";

}

?>

</ul>

<form
method="POST"
action="<?php echo admin_url('admin-post.php');?>">

<input
type="hidden"
name="action"
value="export_bento_csv">

<?php wp_nonce_field('export_csv'); ?>

<button>

CSVをダウンロード

</button>

</form>

<table class="order-table">

<thead>

<tr>
    <th>社員名</th>
    <th>お弁当</th>
    <th>備考</th>
    <th>注文時間</th>
</tr>

</thead>

<tbody>

<?php foreach($orders as $order):

    $employee_id = get_post_meta($order->ID,'employee_id',true);
    $menu_id = get_post_meta($order->ID,'menu_id',true);

    $notes = get_post_meta($order->ID,'notes',true);

    $time = get_post_meta($order->ID,'submit_time',true);

    $employee = get_userdata($employee_id);

    $menu = get_post($menu_id);

?>

<tr>

<td><?php echo esc_html($employee->display_name); ?></td>

<td><?php echo esc_html($menu->post_title); ?></td>

<td><?php echo esc_html($notes); ?></td>

<td><?php echo esc_html($time); ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<?php endif; ?>

</div>

<?php get_footer(); ?>