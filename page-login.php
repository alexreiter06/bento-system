<?php
/*
Template Name: Login Page
*/

if (is_user_logged_in()) {
    wp_redirect(home_url('/order'));
    exit;
}

get_header();
?>

<div class="login-container">

    <h2>お弁当発注</h2>

    <p>ログインしてください</p>

    <?php

    wp_login_form(array(
        'redirect' => home_url('/order'),
        'label_username' => 'ユーザー名',
        'label_password' => 'パスワード',
        'label_log_in'   => 'ログイン',
        'remember'       => true
    ));

    ?>

</div>

<?php get_footer(); ?>