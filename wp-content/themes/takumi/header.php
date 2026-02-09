<?php

/**
 * The Header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="main">
 */

?><!DOCTYPE html>
<!--[if IE 7]>
<html class="ie ie7" <?php language_attributes(); ?>>
<![endif]-->
<!--[if IE 8]>
<html class="ie ie8" <?php language_attributes(); ?>>
<![endif]-->
<!--[if !(IE 7) | !(IE 8)  ]><!-->
<html <?php language_attributes(); ?> xmlns:fb="http://ogp.me/ns/fb#">
<!--<![endif]-->
<head>
<meta charset="UTF-8" />
<meta http-equiv="content-type" content="text/html;charset=UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="format-detection" content="telephone=no">
<title><?php  wp_title(''); ?></title>
<link rel="profile" href="http://gmpg.org/xfn/11" />
<link href="<?= get_template_directory_uri(); ?>/plugin/font-awesome/css/all.min.css" rel="stylesheet" >
<link rel="stylesheet" href="<?= get_template_directory_uri(); ?>/css/style.css?v=<?= SITE_VERSION ?>">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
<?php
  $currentLang = get_locale();
  $currentLang= explode("_",$currentLang)[0];
	wp_enqueue_script('jquery-cus', "https://code.jquery.com/jquery-3.7.1.min.js", [], null, true);
  wp_enqueue_style( 'swiper', get_template_directory_uri() . '/plugin/swiper/swiper-bundle.min.css');
  wp_enqueue_script('swiper', get_template_directory_uri() . '/plugin/swiper/swiper-bundle.min.js',array(),SITE_VERSION,true);
  wp_enqueue_script('gsap', get_template_directory_uri() . '/js/gsap.min.js',array(),SITE_VERSION,true);
  wp_enqueue_script('scrolltrigger', get_template_directory_uri() . '/js/ScrollTrigger.min.js',array(),SITE_VERSION,true);
  wp_enqueue_script('lenis', get_template_directory_uri() . '/js/lenis.min.js',array(),SITE_VERSION,true);
  wp_enqueue_script('animation', get_template_directory_uri() . '/js/animation.js',array(),SITE_VERSION,true);
  wp_enqueue_script('global', get_template_directory_uri() . '/js/global.js');
  wp_enqueue_script('splitType', get_template_directory_uri() . '/js/split-type.js',array(),null,true);
	wp_head();

  $currentLang = get_locale();
  $currentLang= explode("_",$currentLang)[0];
  $homeUrl = home_url();
  $isFrontPage = is_front_page();

  $languages=[
    ["url"=>"#","slug"=>"vi"],
    ["url"=>"#","slug"=>"en"],
  ];
  if(function_exists("pll_the_languages")){
    $languages =   pll_the_languages( array(
           'show_flags' => 0,
           'hide_current'=>0,
           'raw'=>1
      ));  
  }
  
 ?>

<?= tr_options_field('tr_theme_options.script_header');?>


</head>

<?php 
  global $disableFullpage;
  global $pageClass;
?>
<body class="<?= $isFrontPage ?"home-page":"" ?> <?= !empty($disableFullpage)?"disable-fullpage":"" ?> <?= $pageClass ?>">
  <?= tr_options_field('tr_theme_options.script_body');?>

  <!-- Header -->
    <header class="header">
        <a  href="/" class="header_logo img_full">
            <img src="<?php echo get_template_directory_uri(); ?>/images/header_logo.png" alt="">
        </a>
        <div class="header_menu">
            <div class="header_menu_icon mobile">
                <span></span>
            </div>
            <div class="header_menu_inner">
                <a href="/service.html" class="header_menu_item">
                    <div class="header_menu_item_ja txt_center">業務内容</div>
                    <div class="header_menu_item_en txt_center txt_subtitle">SERVICE</div>
                </a>
                <a href="/aboutus.html" class="header_menu_item">
                    <div class="header_menu_item_ja txt_center">会社案内</div>
                    <div class="header_menu_item_en txt_subtitle txt_center">COMPANY</div>
                </a>
                <a href="/recruit.html" class="header_menu_item">
                    <div class="header_menu_item_ja txt_center">採用情報</div>
                    <div class="header_menu_item_en txt_subtitle txt_center">RECRUIT</div>
                </a>
                <a href="https://www.facebook.com/profile.php?id=100064093104535" class="header_menu_item">
                    <div class="header_menu_item_ja txt_center">公式</div>
                    <div class="header_menu_item_en txt_subtitle txt_center">FaceBook</div>
                </a>
                <a href="/contact.html" class="header_menu_item">
                    <div class="header_menu_item_ja txt_center">お問い合わせ</div>
                    <div class="header_menu_item_en txt_subtitle txt_center">CONTACT</div>
                </a>
            </div>

        </div>
        <div class="header_menu_mb mobile">
            <a href="#" class="header_menu_mb_fb">
                <div class="header_menu_item_ja">公式</div>
                <div class="header_menu_item_en txt_subtitle">FaceBook</div>
            </a>
            <div class="header_menu_mb_menu">
                <div class="header_menu_mb_menu_inner">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </header>
  <div  class="fp-custom ">