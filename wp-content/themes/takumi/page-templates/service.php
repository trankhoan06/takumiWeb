<?php
/**
 * Template Name: service
 * Description:
 *
 * Tip:
 *
 * @package WordPress
 * @subpackage takumi
 * @since takumi 1.0
 */

get_header();
wp_enqueue_style( 'service-css', get_template_directory_uri() . '/css/service.css');
wp_enqueue_script( 'service-js', get_template_directory_uri() . '/js/service.js');
$pageID = get_queried_object_id();
// Banner Chính
$banner_subtitle = tr_posts_field('banner_subtitle', $pageID);
$banner_title    = tr_posts_field('banner_title', $pageID);
$banner_des      = tr_posts_field('banner_des', $pageID);
$banner_img      = wp_get_attachment_url(tr_posts_field('banner_img', $pageID));


// =====================
// Các bước thực hiện
// ['img','title','des']
$step_items = tr_posts_field('step', $pageID);


// =====================
// Ví dụ
$example_title    = tr_posts_field('example_title', $pageID);
$example_subtitle = tr_posts_field('example_subtitle', $pageID);

/*
[
 'case',
 'num',
 'des',
 'example_des'
]
*/
$example_items = tr_posts_field('example_items', $pageID);


// =====================
// Kết quả  (⚠️ nên đổi key trong form thành result_*)
$result_title    = tr_posts_field('result_title', $pageID);
$result_subtitle = tr_posts_field('result_subtitle', $pageID);

/*
[
 'year',
 'title',
 'amount',
 'seemore',
 'close',
 'draw'=>[
    ['title','amount','des','total']
 ],
 'manufactory'=>[
    ['title','amount','des','total']
 ]
]
*/
$result_items = tr_posts_field('result_items', $pageID);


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
$request_link  = tr_posts_field('request_link', $pageID);
$request_txt   = tr_posts_field('request_txt', $pageID);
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
    <section class="service_hero pa_section">
        <div class="kl_container">
            <div class="service_hero_inner">
                <?php if (!empty($step_items)) : ?>
                    <?php foreach ($step_items as $item): ?>
                    <div class="service_hero_item">
                        <div class="service_hero_item_title">
                            <div class="service_hero_item_title_icon img_full">
                                <img src="<?= esc_url(wp_get_attachment_url($item['img'])) ?>" alt="">
                            </div>
                            <div class="service_hero_item_title_txt txt_18"><?= $item['title'] ?></div>
                        </div>
                        <div class="service_hero_item_des txt_15"><?= $item['des'] ?></div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <section class="service_example pa_section">
        <div class="kl_container">
            <div class="service_example_title txt_title txt_center"><?= wp_kses_post($example_title) ?></div>
            <div class="service_example_subtitle txt_subtitle txt_center"><?= wp_kses_post($example_subtitle) ?></div>
            <div class="service_example_inner">
                <div class="service_example_item_wrap">
                    <div class="service_example_item_title">
                        <div class="service_example_item_title_case txt_bold txt_11 txt_uppercase">case</div>
                        <div class="service_example_item_title_num txt_bold">01</div>
                    </div>
                    <div class="service_example_item">  
                        <div class="service_example_item_child">
                            <div class="service_example_item_child_title">
                                <div class="service_example_item_child_title_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_case.svg" alt="">
                                </div>
                                <div class="service_example_item_child_title_txt txt_18 txt_bold">ゼネコン</div>
                            </div>
                            <div class="service_example_item_child_inner">
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">打合せ</div>
                                </div>
                                <div class="service_example_item_child_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/arrow_case01_arrow_right.svg" alt="">
                                </div>
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">一般図作成</div>
                                </div>
                            </div>
                        </div>
                        <div class="service_example_item_triangle">
                            <div class="service_example_item_triangle_inner"></div>
                        </div>
                        <div class="service_example_item_child">
                            <div class="service_example_item_child_title">
                                <div class="service_example_item_child_title_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_case.svg" alt="">
                                </div>
                                <div class="service_example_item_child_title_txt txt_18 txt_bold">ゼネコン</div>
                            </div>
                            <div class="service_example_item_child_inner">
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">打合せ</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="service_example_item_bottom txt_center txt_16">ゼネコンより<strong>打合せ～一般図作成</strong>までを行い、FABより<strong>単品詳細図作成</strong>を行います。</div>
                </div>
                <div class="service_example_item_wrap">
                    <div class="service_example_item_title">
                        <div class="service_example_item_title_case txt_bold txt_11 txt_uppercase">case</div>
                        <div class="service_example_item_title_num txt_bold">02</div>
                    </div>
                    <div class="service_example_item">
                        <div class="service_example_item_child">
                            <div class="service_example_item_child_title">
                                <div class="service_example_item_child_title_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_case.svg" alt="">
                                </div>
                                <div class="service_example_item_child_title_txt txt_18 txt_bold">ゼネコン</div>
                            </div>
                            <div class="service_example_item_child_inner">
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">打合せ</div>
                                </div>
                                <div class="service_example_item_child_icon img_full">
                                    <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/arrow_case01_arrow_right.svg" alt="">
                                    <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/service_arrow_down.svg" alt="">
                                </div>
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">一般図作成</div>
                                </div>
                                <div class="service_example_item_child_icon img_full">
                                    <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/arrow_case01_arrow_right.svg" alt="">
                                    <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/service_arrow_down.svg" alt="">
                                </div>
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">一般図作成</div>
                                </div>
                                <div class="service_example_item_child_icon img_full">
                                    <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/arrow_case01_arrow_right.svg" alt="">
                                    <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/service_arrow_down.svg" alt="">
                                </div>
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">一般図作成</div>
                                </div>
                                <div class="service_example_item_child_icon img_full">
                                    <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/arrow_case01_arrow_right.svg" alt="">
                                    <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/service_arrow_down.svg" alt="">
                                </div>
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">一般図作成</div>
                                </div>
                                <div class="service_example_item_child_icon img_full">
                                    <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/arrow_case01_arrow_right.svg" alt="">
                                    <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/service_arrow_down.svg" alt="">
                                </div>
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">一般図作成</div>
                                </div>
                                <div class="service_example_item_child_icon img_full">
                                    <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/arrow_case01_arrow_right.svg" alt="">
                                    <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/service_arrow_down.svg" alt="">
                                </div>
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">一般図作成</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="service_example_item_bottom txt_center txt_16">ゼネコンより<strong>打合せ～一般図作成</strong>までを行い、FABより<strong>単品詳細図作成</strong>を行います。</div>
                </div>
                <div class="service_example_item_wrap">
                    <div class="service_example_item_title">
                        <div class="service_example_item_title_case txt_bold txt_11 txt_uppercase">case</div>
                        <div class="service_example_item_title_num txt_bold">03</div>
                    </div>
                    <div class="service_example_item">
                        <div class="service_example_item_child">
                            <div class="service_example_item_child_title">
                                <div class="service_example_item_child_title_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_case.svg" alt="">
                                </div>
                                <div class="service_example_item_child_title_txt txt_18 txt_bold">ゼネコン</div>
                            </div>
                            <div class="service_example_item_child_inner">
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">打合せ</div>
                                </div>
                            </div>
                        </div>
                        <div class="service_example_item_triangle">
                            <div class="service_example_item_triangle_inner"></div>
                        </div>
                        <div class="service_example_item_child">
                            <div class="service_example_item_child_title">
                                <div class="service_example_item_child_title_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_case.svg" alt="">
                                </div>
                                <div class="service_example_item_child_title_txt txt_18 txt_bold">ゼネコン</div>
                            </div>
                            <div class="service_example_item_child_inner">
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">打合せ</div>
                                </div>
                                <div class="service_example_item_child_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/arrow_case01_arrow_right.svg" alt="">
                                </div>
                                <div class="service_example_item_child_content">
                                    <div class="service_example_item_child_content_icon_wrap">
                                        <div class="service_example_item_child_content_icon img_full">
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/service_icon_case1.svg" alt="">
                                        </div>
                                    </div>
                                    <div class="service_example_item_child_content_txt txt_center txt_bold">一般図作成</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="service_example_item_bottom txt_center txt_16">ゼネコンより<strong>打合せ～一般図作成</strong>までを行い、FABより<strong>単品詳細図作成</strong>を行います。</div>
                </div>
            </div>
        </div>
    </section>
    <section class="service_result pa_section">
        <div class="kl_container">
            <div class="service_result_title txt_title txt_center"><?= wp_kses_post($result_title) ?></div>
            <div class="service_result_subtitle txt_subtitle txt_center"><?= wp_kses_post($result_subtitle) ?></div>
            <?php if (!empty($result_items)) : ?>
                <?php foreach ($result_items as $item): ?>
                <div class="service_result_item">
                    <div class="service_result_item_title txt_16 txt_bold">
                        <div class="service_result_item_deco"></div>
                        <span><?= $item['year'] ?></span>
                    </div>
                    <div class="service_result_item_des txt_16 txt_bold">
                        <div class="service_result_item_des_txt"><?= $item['title'] ?></div>
                        <div class="service_result_item_des_txt"><?= $item['amount'] ?></div>
                    </div>
                    <div class="service_result_item_content_wrap">
                        <div class="service_result_item_content">
                            <div class="service_result_item_content_inner">
                                <div class="service_result_item_content_title txt_16 txt_bold"><?= $item['draw_name'] ?></div>
                                <?php if (!empty($item['draw'])) : ?>
                                    <?php foreach ($item['draw'] as $item1): ?>
                                    <div class="service_result_item_content_item">
                                        <div class="service_result_item_content_item_left">
                                            <div class="service_result_item_content_item_left_ic img_full">
                                                <img src="<?= esc_url(wp_get_attachment_url($item1['icon'])) ?>" alt="">
                                            </div>
                                            <div class="service_result_item_content_item_left_title txt_15 txt_bold"><?= $item1['title'] ?></div>
                                        </div>
                                        <div class="service_result_item_content_item_right">
                                            <div class="service_result_item_content_item_right_txt txt_15"><?= $item1['amount'] ?></div>
                                            <div class="service_result_item_content_item_right_txt txt_15"><?= $item1['des'] ?></div>
                                            <div class="service_result_item_content_item_right_txt txt_15"><?= $item1['total'] ?></div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <div class="service_result_item_content_inner">
                                <div class="service_result_item_content_title txt_16 txt_bold"><?= $item['manu_name'] ?></div>
                                <?php if (!empty($item['manufactory'])) : ?>
                                    <?php foreach ($item['manufactory'] as $item1): ?>
                                    <div class="service_result_item_content_item">
                                        <div class="service_result_item_content_item_left">
                                            <div class="service_result_item_content_item_left_ic img_full">
                                                <img src="<?= esc_url(wp_get_attachment_url($item['icon'])) ?>" alt="">
                                            </div>
                                            <div class="service_result_item_content_item_left_title txt_15 txt_bold"><?= $item1['title'] ?></div>
                                        </div>
                                        <div class="service_result_item_content_item_right">
                                            <div class="service_result_item_content_item_right_txt txt_15"><?= $item1['amount'] ?></div>
                                            <div class="service_result_item_content_item_right_txt txt_15"><?= $item1['des'] ?></div>
                                            <div class="service_result_item_content_item_right_txt txt_15"><?= $item1['total'] ?></div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="service_result_item_btn_wrap">
                        <a href="#" class="service_result_item_btn">
                            <div class="result_arrow arrow_more"></div>
                            <div class="service_result_item_btn_txt">
                                <span>More</span>
                                <span>Close</span>
                            </div>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
    <section class="home_company">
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
