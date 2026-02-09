<?php
/**
 * Template Name: company
 * Description:
 *
 * Tip:
 *
 * @package WordPress
 * @subpackage takumi
 * @since takumi 1.0
 */

get_header();
wp_enqueue_style( 'company-css', get_template_directory_uri() . '/css/company.css');
wp_enqueue_script( 'company-js', get_template_directory_uri() . '/js/company.js');
$pageID = get_queried_object_id();

// Banner Chính
$banner_subtitle = tr_posts_field('banner_subtitle', $pageID);
$banner_title    = tr_posts_field('banner_title', $pageID);
$banner_des      = tr_posts_field('banner_des', $pageID);
$banner_img      = wp_get_attachment_url(tr_posts_field('banner_img', $pageID));


// =====================
// Quản lý
$management_title    = tr_posts_field('management_title', $pageID);
$management_subtitle = tr_posts_field('management_subtitle', $pageID);
$management_img      = wp_get_attachment_url(tr_posts_field('management_img', $pageID));


// =====================
// Lời chào hỏi
$greet_img      = wp_get_attachment_url(tr_posts_field('greet_img', $pageID));
$greet_title    = tr_posts_field('greet_title', $pageID);
$greet_subtitle = tr_posts_field('greet_subtitle', $pageID);
$greet_des      = tr_posts_field('greet_des', $pageID);
$greet_name      = tr_posts_field('greet_name', $pageID);


// =====================
// Tổng quan
$view_title    = tr_posts_field('view_title', $pageID);
$view_subtitle = tr_posts_field('view_subtitle', $pageID);

// ['title','des']
$view_items = tr_posts_field('view_items', $pageID);


// =====================
// Lịch sử hình thành
$history_title    = tr_posts_field('history_title', $pageID);
$history_subtitle = tr_posts_field('history_subtitle', $pageID);

// ['title','des']
$history_items = tr_posts_field('history_items', $pageID);


// =====================
// Liên hệ
$contact_title    = tr_posts_field('contact_title', $pageID);
$contact_subtitle = tr_posts_field('contact_subtitle', $pageID);
$contact_des      = tr_posts_field('contact_des', $pageID);

$tel_title = tr_posts_field('tel_title', $pageID);
$tel_tel   = tr_posts_field('tel_tel', $pageID);
$tel_num   = tr_posts_field('tel_num', $pageID);
$tel_des   = tr_posts_field('tel_des', $pageID);

$request_title = tr_posts_field('request_title', $pageID);
$request_txt   = tr_posts_field('request_txt', $pageID);
$request_link  = tr_posts_field('request_link', $pageID);
?>
    
    <section class="page_title">
        <div class="kl_container">
            <div class="page_title_line"></div>
            <div class="page_title_subtitle txt_center txt_subtitle"><?= wp_kses_post($banner_subtitle) ?></div>
            <div class="page_title_title txt_title txt_center"><?= wp_kses_post($banner_title) ?></div>
            <div class="page_title_des txt_15 txt_center"><?= wp_kses_post($banner_des) ?>
            </div>
        </div>
        <div class="page_title_img img_full">
            <img src="<?php echo $banner_img ?>" alt="">
        </div>
    </section>
    <section class="aboutus_manager pa_section">
        <div class="kl_container">
            <div class="aboutus_manager_line img_full">
                <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/home_access_line.svg" alt="">
                <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/home_access_line_mb.svg" alt="">
            </div>
            <div class="aboutus_manager_title txt_center txt_title"><?= wp_kses_post($management_title) ?></div>
            <div class="aboutus_manager_subtitle txt_subtitle txt_center"><?= wp_kses_post($management_subtitle) ?></div>
            <div class="aboutus_manager_inner">
                <div class="aboutus_manager_content img_full">
                    <img src="<?php echo $management_img ?>" alt="">
                </div>
            </div>
        </div>
    </section>
    <section class="aboutus_greeting pa_section">
        <div class="kl_container">
            <div class="aboutus_greeting_title txt_center txt_title"><?= wp_kses_post($greet_title) ?></div>
            <div class="aboutus_greeting_subtitle txt_center txt_subtitle"><?= wp_kses_post($greet_subtitle) ?></div>
            <div class="aboutus_greeting_inner">
                <div class="aboutus_greeting_img ">
                    <div class="aboutus_greeting_img_bg img_full">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_bg.jpg" alt="">
                    </div>
                    <div class="aboutus_greeting_img_inner img_full">
                        <img src="<?php echo $greet_img ?>" alt="">
                    </div>

                </div>
                <div class="aboutus_greeting_info">
                    <div class="aboutus_greeting_info_des txt_15">
                       <?= wp_kses_post($greet_des) ?>
                    </div>
                    <div class="aboutus_greeting_info_name txt_18 txt_bold"><?= wp_kses_post($greet_name) ?>
                </div>
            </div>
        </div>
    </section>
    <section class="aboutus_overview pa_section">
        <div class="kl_container">
            <div class="aboutus_overview_line img_full">
                <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/home_service_line1.svg" alt="">
                <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/aboutus_overview_line_mb.svg" alt="">
            </div>
            <div class="aboutus_overview_title txt_center txt_title"><?= wp_kses_post($view_title) ?></div>
            <div class="aboutus_overview_subtitle txt_center txt_subtitle"><?= wp_kses_post($view_subtitle) ?></div>
            <div class="aboutus_overview_inner">
                <?php if (!empty($view_items)) : ?>
                    <?php foreach ($view_items as $item): ?>
                    <div class="aboutus_overview_item">
                        <div class="aboutus_overview_item_title"><?= $item['title'] ?></div>
                        <div class="aboutus_overview_item_des"><?= $item['des'] ?></div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <section class="aboutus_history pa_section">
        <div class="kl_container">
            <div class="aboutus_history_title txt_title txt_center"><?= wp_kses_post($history_title) ?></div>
            <div class="aboutus_overview_subtitle txt_subtitle txt_center"><?= wp_kses_post($history_subtitle) ?></div>
            <div class="aboutus_overview_inner">
                <?php if (!empty($history_items)) : ?>
                    <?php foreach ($history_items as $item): ?>
                    <div class="aboutus_overview_item">
                        <div class="aboutus_overview_item_title"><?= $item['title'] ?></div>
                        <div class="aboutus_overview_item_des"><?= $item['des'] ?></div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <section class="home_company">
        <div class="home_company_inner">
            <div class="kl_container">
                <div class="home_company_list">
                    <?php if (!empty($tab_items)) : ?>
                        <?php foreach ($tab_items as $item): ?>
                        <a href="<?= $item['link'] ?>" class="home_company_item">
                            <div class="home_company_item_img img_full">
                                <img src="<?= esc_url(wp_get_attachment_url($item['img'])) ?>" alt="">
                            </div>
                            <div class="home_company_item_content">
                                <div class="home_company_item_content_title txt_title txt_center color_white"><?= $item['title'] ?></div>
                                <div class="home_company_item_content_subtitle txt_subtitle txt_center color_white"><?= $item['subtitle'] ?></div>
                                <div class="home_company_item_content_line"></div>
                                <div class="home_company_item_content_des txt_center color_white">
                                    <?= $item['des'] ?>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="home_company_contact">
            <div class="kl_container">
                <div class="home_company_contact_inner">
                    <div class="home_company_contact_icon img_full">
                        <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/home_service_line1.svg" alt="">
                        <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/home_company_line_mb.svg" alt="">
                    </div>
                    <div class="home_company_contact_title txt_center txt_title"><?= wp_kses_post($contact_title) ?></div>
                    <div class="home_company_contact_subtitle txt_center txt_subtitle"><?= wp_kses_post($contact_subtitle) ?></div>
                    <div class="home_company_contact_des txt_center txt_15"><?= wp_kses_post($contact_des) ?></div>
                    <div class="home_company_contact_list">
                        <div class="home_company_contact_list_item">
                            <div class="home_company_contact_list_item_title">
                                <div class="home_company_contact_list_item_title_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_tel.svg" alt="">
                                </div>
                                <div class="home_company_contact_list_item_title_txt txt_18 "><?= wp_kses_post($tel_title) ?></div>
                            </div>
                            <div class="home_company_contact_list_item_line"></div>
                            <div class="home_company_contact_list_item_des">
                                <div class="home_company_contact_list_item_tel txt_uppercase txt_20"><?= wp_kses_post($tel_tel) ?></div>
                                <div class="home_company_contact_list_item_txt txt_40"><?= wp_kses_post($tel_num) ?></div>
                            </div>
                            <div class="home_company_contact_list_item_cap txt_center txt_15 txt_bold"><?= wp_kses_post($tel_des) ?></div>
                        </div>
                        <div class="home_company_contact_list_item">
                            <div class="home_company_contact_list_item_title">
                                <div class="home_company_contact_list_item_title_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_tel.svg" alt="">
                                </div>
                                <div class="home_company_contact_list_item_title_txt txt_18 "><?= wp_kses_post($request_title) ?></div>
                            </div>
                            <div class="home_company_contact_list_item_line"></div>
                            <a href="<?= wp_kses_post($request_link) ?>" class="home_company_contact_list_item_button txt_16 color_white"><?= wp_kses_post($request_txt) ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
