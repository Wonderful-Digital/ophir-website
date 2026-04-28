<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Ophir
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <!-- Google tag (gtag.js) -->
    <!-- <script async src="https://www.googletagmanager.com/gtag/js?id=G-6ES0J8Y1SB"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-6ES0J8Y1SB');
    </script> -->

    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TW7WG2R2');</script>
<!-- End Google Tag Manager -->

    <?php wp_head(); ?>
</head>
<?php
global $template;
$theme_color = get_field("theme_color");
$theme_color = $theme_color ?: 'dark';
if (is_single()) {
    $theme_color = 'light';
}

$page_template_slug = get_page_template_slug();

$clazz_is_home = "templates/template-flexible-without-footer.php" === $page_template_slug ? "is-home" : "";

$custom_3rd_script = get_field("custom_3rd_script","option");
?>

<body data-theme="<?php echo $theme_color ?>" class="<?= is_user_logged_in() ? 'is-logged-in' : ''?> <?= $clazz_is_home ?>">
<?php wp_body_open(); ?>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TW7WG2R2"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<?= $custom_3rd_script ?>
<header class="header header-no-bg position-fixed top-0 w-100" data-theme="<?php echo $theme_color ?>">
    <?php get_template_part("navigation") ?>
</header>

<?php get_template_part("template-parts/header-menu") ?>
<?php get_template_part("template-parts/header-forms") ?>
<?php get_template_part("template-parts/header-video") ?>

<div class="toppixel"></div>
<div id="container-wraper">
<main>
