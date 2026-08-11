<!DOCTYPE html>

<html <?php language_attributes(); ?>>

<head>

<meta charset="<?php bloginfo('charset'); ?>">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<header class="site-header">

    <h1>お弁当発注</h1>

    <nav>

        <a href="<?php echo home_url('/order'); ?>">お弁当注文</a>

        <?php if(current_user_can('administrator')): ?>

            <a href="<?php echo home_url('/admin-dashboard'); ?>">管理画面</a>

            <a href="<?php echo home_url('/monthly-report'); ?>">月間レポート</a>

        <?php endif; ?>

        <a href="<?php echo wp_logout_url(home_url('/login')); ?>">
            ログアウト
        </a>

    </nav>

</header>

<main class="container">