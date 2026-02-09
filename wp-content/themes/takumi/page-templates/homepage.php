<?php
/**
 * Template Name: HomePage
 * Description:
 *
 * Tip:
 *
 * @package WordPress
 * @subpackage takumi
 * @since takumi 1.0
 */

get_header();
wp_enqueue_style( 'home-css', get_template_directory_uri() . '/css/home.css');
wp_enqueue_script( 'home-js', get_template_directory_uri() . '/js/home.js');
$pageID = get_queried_object_id();
// Banner Chính
$banner_title = tr_posts_field('banner_title', $pageID);
$banner_des   = tr_posts_field('banner_des', $pageID);
$bg_banner    = wp_get_attachment_url(tr_posts_field('bg_banner', $pageID));


// =====================
// Giới thiệu
// ['title','des']
$about_items = tr_posts_field('about_items', $pageID);

$about_subtitle = tr_posts_field('about_subtitle', $pageID);
$about_des      = tr_posts_field('about_des', $pageID);


// =====================
// Dịch vụ
$service_img      = wp_get_attachment_url(tr_posts_field('service_img', $pageID));
$service_title    = tr_posts_field('service_title', $pageID);
$service_subtitle = tr_posts_field('service_subtitle', $pageID);
$service_des      = tr_posts_field('service_des', $pageID);

// ['img','des']
$service_items = tr_posts_field('service_items', $pageID);

$service_text = tr_posts_field('service_text', $pageID);
$service_link = tr_posts_field('service_link', $pageID);


// =====================
// Bản đồ
$map_title    = tr_posts_field('title', $pageID);
$map_subtitle = tr_posts_field('subtitle', $pageID);

// ['link','name_ja','name_en','des']
$map_items = tr_posts_field('map_items', $pageID);


// =====================
// Tab
// ['img','link','title','subtitle','des']
$tab_items = tr_posts_field('tab_items', $pageID);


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
    <section class="home_hero">
        <div class="home_hero_img img_full">
            <img src="<?php echo $bg_banner ?>" alt="">
        </div>
        <div class="home_hero_content">
            <div class="home_hero_content_img img_full">
                <!-- <img src="<?php echo get_template_directory_uri(); ?>/images/txt_hero.svg" alt=""> -->
                 <div class="home_hero_content_img_item_title txt_title_hero"><?= wp_kses_post($banner_title) ?></div>
            </div>
            <div class="home_hero_content_img1 txt_20 txt_bold">
                <?= wp_kses_post($banner_des) ?>
            </div>
            <div class="home_hero_content_scroll img_full">
                <img src="<?php echo get_template_directory_uri(); ?>/images/icon_scroll_home_hero.svg" alt="">
            </div>
        </div>
    </section>
    <section class="home_about">
        <div class="home_about_inner">
            <div class="kl_container">
                <div class="home_about_content">
                    <div class="home_about_content_img img_full">
                    <?php if (!empty($about_items)) : ?>
                        <?php foreach ($about_items as $item): ?>
                        <div class="home_about_content_img_item">
                            <div class="home_about_content_img_item_title txt_title_big"><?= $item['title'] ?></div>
                            <div class="home_about_content_img_item_des txt_18"><?= $item['des'] ?></div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </div>
                    <div class="home_about_content_title txt_center txt_title"><?= wp_kses_post($about_subtitle) ?></div>
                    <div class="home_about_content_des txt_18 txt_center">
                       <?= wp_kses_post($about_des) ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="home_post">
        <div class="kl_container">
            <div class="home_post_inner">
                <div class="home_post_item">
                    <div class="home_post_item_inner">
                        <div class="home_post_item_title txt_title txt_center ">お知らせ</div>
                        <div class="home_post_item_subtitle txt_subtitle txt_center">info</div>
                        <div class="home_post_item_card">
                            <a href="#" class="home_post_item_card_item">
                                <div class="home_post_item_card_item_time">
                                    <div class="home_post_item_card_item_time_date txt_15">2024/12/10</div>
                                    <div class="home_post_item_card_item_time_cate color_white txt_13">お知らせ</div>
                                </div>
                                <div class="home_post_item_card_item_content txt_bold txt_15">年末年始のお知らせ</div>
                            </a>
                            <a href="#" class="home_post_item_card_item">
                                <div class="home_post_item_card_item_time">
                                    <div class="home_post_item_card_item_time_date txt_15">2024/12/10</div>
                                    <div class="home_post_item_card_item_time_cate color_white txt_13">お知らせ</div>
                                </div>
                                <div class="home_post_item_card_item_content txt_bold txt_15">年末年始のお知らせ</div>
                            </a>
                            <a href="#" class="home_post_item_card_item">
                                <div class="home_post_item_card_item_time">
                                    <div class="home_post_item_card_item_time_date txt_15">2024/12/10</div>
                                    <div class="home_post_item_card_item_time_cate color_white txt_13">お知らせ</div>
                                </div>
                                <div class="home_post_item_card_item_content txt_bold txt_15">年末年始のお知らせ</div>
                            </a>
                            <a href="#" class="home_post_item_card_item">
                                <div class="home_post_item_card_item_time">
                                    <div class="home_post_item_card_item_time_date txt_15">2024/12/10</div>
                                    <div class="home_post_item_card_item_time_cate color_white txt_13">お知らせ</div>
                                </div>
                                <div class="home_post_item_card_item_content txt_bold txt_15">年末年始のお知らせ</div>
                            </a>
                        </div>
                    </div>
                    <a href="#" class="home_post_item_button txt_center txt_bold">お知らせ一覧へ</a>
                </div>
                <div class="home_post_item">
                    <div class="home_post_item_inner">
                        <div class="home_post_item_title txt_title txt_center ">ブログ</div>
                        <div class="home_post_item_subtitle txt_subtitle txt_center">blog</div>
                        <div class="home_post_item_card">
                            <a href="#" class="home_post_item_card_item">
                                <div class="home_post_item_card_item_time">
                                    <div class="home_post_item_card_item_time_date txt_15">2024/11/27</div>
                                    <div class="home_post_item_card_item_time_cate color_white txt_13">日記</div>
                                </div>
                                <div class="home_post_item_card_item_content txt_bold txt_15">2024年度　3か国合同研修</div>
                            </a>
                            <a href="#" class="home_post_item_card_item">
                                <div class="home_post_item_card_item_time">
                                    <div class="home_post_item_card_item_time_date txt_15">2024/11/27</div>
                                    <div class="home_post_item_card_item_time_cate color_white txt_13">日記</div>
                                </div>
                                <div class="home_post_item_card_item_content txt_bold txt_15">2024年度　3か国合同研修</div>
                            </a>
                            <a href="#" class="home_post_item_card_item">
                                <div class="home_post_item_card_item_time">
                                    <div class="home_post_item_card_item_time_date txt_15">2024/11/27</div>
                                    <div class="home_post_item_card_item_time_cate color_white txt_13">日記</div>
                                </div>
                                <div class="home_post_item_card_item_content txt_bold txt_15">2024年度　3か国合同研修</div>
                            </a>
                        </div>
                    </div>
                    <a href="#" class="home_post_item_button txt_center txt_bold">ブログ一覧へ</a>
                </div>
            </div>
        </div>
    </section>
    <section class="home_service">
        <div class="kl_container">
            <div class="home_service_inner">
                <div class="home_service_img_wrap">
                    <div class="home_service_img img_full">
                        <img src="<?php echo $service_img ?>" alt="">
                    </div>
                    <div class="home_service_bg img_full">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_bg.jpg" alt="">
                    </div>
                    <div class="home_service_line img_full">
                        <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/home_service_line1.svg" alt="">
                        <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/home_service_line1_mb.svg" alt="">
                    </div>
                </div>
                <div class="home_service_info">
                    <div class="home_service_info_title txt_title"><?= wp_kses_post($service_title) ?></div>
                    <div class="home_service_info_subtitle txt_subtitle"><?= wp_kses_post($service_subtitle) ?></div>
                    <div class="home_service_info_des txt_15"><?= wp_kses_post($service_des) ?></div>
                    <div class="home_service_info_list">
                    <?php if (!empty($service_items)) : ?>
                        <?php foreach ($service_items as $item): ?>
                        <div class="home_service_info_list_item">
                            <div class="home_service_info_list_item_img img_full">
                                <img src="<?= esc_url(wp_get_attachment_url($item['img'])) ?>" alt="">
                            </div>
                            <div class="home_service_info_list_item_des txt_center"><?= $item['des'] ?></div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </div>
                    <div class="home_service_info_link_wrap">
                        <a href="<?= wp_kses_post($service_link) ?>" class="home_service_info_link">
                            <div class="home_service_info_link_txt txt_12"><?= wp_kses_post($service_text) ?></div>
                            <div class="home_service_info_link_icon img_full">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_line2.svg" alt="">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="home_access">
        <div class="kl_container">
            <div class="home_access_inner">
                <div class="home_access_title txt_center txt_title"><?= wp_kses_post($map_title) ?></div>
                <div class="home_access_subtitle txt_center txt_subtitle"><?= wp_kses_post($map_subtitle) ?></div>
                <div class="home_access_line img_full">
                    <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/home_access_line.svg" alt="">
                    <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/home_access_line_mb.svg" alt="">
                </div>
                <div class="home_access_list">
                    <?php if (!empty($map_items)) : ?>
                        <?php foreach ($map_items as $item): ?>
                        <div class="home_access_list_item">
                            <div class="home_access_list_item_info">
                                <div class="home_access_list_item_info_head">
                                    <div class="home_access_list_item_info_head_en txt_center"><?= $item['name_en'] ?></div>
                                    <div class="home_access_list_item_info_head_ja txt_center"><?= $item['name_ja'] ?></div>
                                </div>
                                <div class="home_access_list_item_info_tel txt_15">
                                    <?= $item['des'] ?>
                                </div>
                            </div>
                            <div class="home_access_list_item_map">
                                <iframe src="<?= $item['link'] ?>" frameborder="0"></iframe>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                </div>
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
