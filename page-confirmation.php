<?php
/*
Template Name: Confirmation Page
*/

if(!is_user_logged_in()){

    wp_redirect(home_url('/login'));

    exit;

}

get_header();

?>

<div class="order-container">

<h2>

ご注文ありがとうございます。

</h2>

<p>

お弁当のご注文を受け付けました。

</p>

<p>

午前8時までは注文内容を変更できます。

</p>

<a href="<?php echo home_url('/order');?>">

注文ページへ戻る

</a>

</div>

<?php get_footer(); ?>