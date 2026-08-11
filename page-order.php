<?php
/*
Template Name: Order Page
*/

if (!is_user_logged_in()) {
    wp_redirect(home_url('/login'));
    exit;
}

get_header();

$current_user = wp_get_current_user();

$error_message = '';

$params = [];
parse_str($_SERVER['QUERY_STRING'], $params);

$error = $params['error'] ?? '';

switch ($error) {

    case 'locked':
        $error_message = '午前8時以降は注文を変更できません。';
        break;

    case 'duplicate':
        $error_message = '本日の注文はすでに返信されています。';
        break;

    case 'menu':
        $error_message = 'お弁当を選択してください。';
        break;

    default:
        $error_message = '';
}

$selected_month = isset($_GET['month']) ? sanitize_text_field($_GET['month']) : current_time('Y-m');
$selected_month = preg_match('/^\d{4}-\d{2}$/', $selected_month) ? $selected_month : current_time('Y-m');
$month_start = strtotime($selected_month . '-01');
$month_end = strtotime('last day of this month', $month_start);
$days_in_month = date('t', $month_start);
$month_label = date_i18n('Y年n月', $month_start);
$first_weekday = (int) date('w', $month_start);
$calendar_days = array();
$weekday_labels = array('日', '月', '火', '水', '木', '金', '土');

for ($i = 0; $i < $first_weekday; $i++) {
    $calendar_days[] = null;
}

for ($day = 1; $day <= $days_in_month; $day++) {
    $calendar_days[] = date('Y-m-d', strtotime($selected_month . '-' . str_pad($day, 2, '0', STR_PAD_LEFT)));
}

while (count($calendar_days) % 7 !== 0) {
    $calendar_days[] = null;
}

$month_orders = get_posts(array(
    'post_type' => 'bento_order',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'meta_query' => array(
        'relation' => 'AND',
        array(
            'key' => 'employee_id',
            'value' => $current_user->ID,
        ),
        array(
            'key' => 'order_date',
            'compare' => '>=',
            'value' => date('Y-m-d', $month_start),
        ),
        array(
            'key' => 'order_date',
            'compare' => '<=',
            'value' => date('Y-m-d', $month_end),
        ),
    ),
    'orderby' => 'meta_value',
    'meta_key' => 'order_date',
    'order' => 'ASC'
));

$month_history = array();
foreach ($month_orders as $order) {
    $order_date = get_post_meta($order->ID, 'order_date', true);
    $menu = get_post(get_post_meta($order->ID, 'menu_id', true));
    $month_history[$order_date] = array(
        'id' => $order->ID,
        'date' => $order_date,
        'menu_title' => $menu ? $menu->post_title : '未設定',
        'notes' => get_post_meta($order->ID, 'notes', true),
        'locked' => company_is_order_locked_for_date($order_date),
    );
}

$selected_date = isset($_GET['date']) ? sanitize_text_field($_GET['date']) : current_time('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selected_date)) {
    $selected_date = current_time('Y-m-d');
}
$selected_order = company_get_order_for_date($current_user->ID, $selected_date);
$selected_menu = $selected_order ? (int) get_post_meta($selected_order->ID, 'menu_id', true) : 0;
$selected_notes = $selected_order ? get_post_meta($selected_order->ID, 'notes', true) : '';
$order_locked = company_is_order_locked_for_date($selected_date);

?>



<div class="order-container">

    <h2>お弁当の注文</h2>

    <p>
        ようこそ、
        <strong><?php echo esc_html($current_user->display_name); ?></strong>
    </p>

    <hr>

    <?php if (isset($_GET['success'])) : ?>

    <div class="success-box">
        ご注文を保存しました。
    </div>

<?php endif; ?>

<?php if (!empty($error_message)) : ?>

    <div class="error-box">
        <?php echo esc_html($error_message); ?>
    </div>

<?php endif; ?>

    <div class="month-nav">
        <a href="<?php echo esc_url(add_query_arg(array('month' => date('Y-m', strtotime('-1 month', $month_start)), 'date' => ''), home_url('/order'))); ?>">前月</a>
        <strong><?php echo esc_html($month_label); ?></strong>
        <a href="<?php echo esc_url(add_query_arg(array('month' => date('Y-m', strtotime('+1 month', $month_start)), 'date' => ''), home_url('/order'))); ?>">次月</a>
    </div>

    <form method="POST" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">

        <?php wp_nonce_field('submit_bento_order'); ?>

        <input type="hidden" name="action" value="submit_bento_order">
        <input type="hidden" name="selected_month" value="<?php echo esc_attr($selected_month); ?>">
        <input type="hidden" name="selected_date" value="<?php echo esc_attr($selected_date); ?>">

            <hr>

        <h3><?php echo esc_html(date_i18n('Y年n月j日', strtotime($selected_date))); ?> の注文</h3>

        <?php if ($order_locked): ?>
            <div class="error-box">午前8時以降は変更できません。</div>
        <?php endif; ?>

        <?php
        $menus = get_posts(array(
            'post_type' => 'bento_menu',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC'
        ));

        if ($menus):
            foreach ($menus as $menu):
        ?>
            <label class="menu-card">
                <input
                    type="radio"
                    name="bento_menu"
                    value="<?php echo esc_attr($menu->ID); ?>"
                    <?php checked($selected_menu, $menu->ID); ?>
                    <?php disabled($order_locked); ?>
                >
                <span><?php echo esc_html($menu->post_title); ?></span>
            </label>
        <?php
            endforeach;
        else:
            echo '<p>現在注文可能なお弁当はありません。</p>';
        endif;
        ?>

        <br>

        <label>備考</label>
        <textarea name="notes" rows="4" <?php disabled($order_locked); ?>><?php echo esc_textarea($selected_notes); ?></textarea>
        <br>

        <?php if (!$order_locked): ?>
            <button type="submit">この日を保存</button>
        <?php else: ?>
            <button disabled>午前8時以降は変更できません</button>
        <?php endif; ?>

    </form>

    <hr>

    <h3>今月の日付一覧</h3>
    <table class="month-date-table">
        <thead>
            <tr>
                <th>日付</th>
                <th>注文内容</th>
            </tr>
        </thead>
        <tbody>
            <?php for ($day = 1; $day <= $days_in_month; $day++):
                $day_date = date('Y-m-d', strtotime($selected_month . '-' . str_pad($day, 2, '0', STR_PAD_LEFT)));
                $history_item = $month_history[$day_date] ?? null;
                $menu_title = '';
                if ($history_item && !empty($history_item['menu_title'])) {
                    $menu_title = $history_item['menu_title'];
                }
                $cell_class = '';
                $cell_style = '';
                $menu_title_lower = strtolower($menu_title);
                if (strpos($menu_title_lower, 'a') === 0 || strpos($menu_title_lower, 'a ??') !== false) {
                    $cell_class = 'order-red';
                    $cell_style = 'background-color: #ffe5e5;';
                } elseif (strpos($menu_title_lower, 's') === 0 || strpos($menu_title_lower, 's ??') !== false) {
                    $cell_class = 'order-blue';
                    $cell_style = 'background-color: #e5f0ff;';
                }
            ?>
                <tr>
                    <td class="date-cell <?php echo esc_attr($cell_class); ?>">
                        <a href="<?php echo esc_url(add_query_arg(array('month' => $selected_month, 'date' => $day_date), home_url('/order'))); ?>">
                            <strong><?php echo esc_html($day_date); ?></strong>
                        </a>
                    </td>
                    <td class="order-cell <?php echo esc_attr($cell_class); ?>" style="<?php echo esc_attr($cell_style); ?>">
                        <?php if ($history_item): ?>
                            <?php echo esc_html($history_item['menu_title']); ?>
                            <?php if (!empty($history_item['notes'])): ?>
                                （備考: <?php echo esc_html($history_item['notes']); ?>）
                            <?php endif; ?>
                        <?php else: ?>
                            未注文
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>

</div>

<?php get_footer(); ?>

