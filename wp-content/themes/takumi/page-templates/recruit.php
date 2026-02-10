<?php
/**
 * Template Name: recruit
 * Description:
 *
 * Tip:
 *
 * @package WordPress
 * @subpackage takumi
 * @since takumi 1.0
 */

get_header();
wp_enqueue_style( 'recruit-css', get_template_directory_uri() . '/css/recruit.css');
wp_enqueue_script( 'recruit-js', get_template_directory_uri() . '/js/recruit.js');
$pageID = get_queried_object_id();
// Banner Chính
$banner_subtitle = tr_posts_field('banner_subtitle', $pageID);
$banner_title    = tr_posts_field('banner_title', $pageID);
$banner_des      = tr_posts_field('banner_des', $pageID);
$banner_img      = wp_get_attachment_url(tr_posts_field('banner_img', $pageID));


// =====================
// Lời nhắn
$message_title    = tr_posts_field('message_title', $pageID);
$message_subtitle = tr_posts_field('message_subtitle', $pageID);
$message_des      = tr_posts_field('message_des', $pageID);


// =====================
// Sáng kiến
$colab_title    = tr_posts_field('colab_title', $pageID);
$colab_subtitle = tr_posts_field('colab_subtitle', $pageID);
$colab_des      = tr_posts_field('colab_des', $pageID);


// =====================
// Môi trường
$envir_title    = tr_posts_field('envir_title', $pageID);
$envir_subtitle = tr_posts_field('envir_subtitle', $pageID);
$envir_des      = tr_posts_field('envir_des', $pageID);


// =====================
// Các vị trí tuyển dụng
$recruit_des = tr_posts_field('recruit_des', $pageID);

// ['title','button','code']
$recruit_items = tr_posts_field('recruit_items', $pageID);


// =====================
// Phỏng vấn
$interview_title    = tr_posts_field('interview_title', $pageID);
$interview_subtitle = tr_posts_field('interview_subtitle', $pageID);

// ['title','time','position','des', 'img']
$interview_items = tr_posts_field('interview_items', $pageID);


// =====================
// Mô tả công việc
$jobdes_title    = tr_posts_field('jobdes_title', $pageID);
$jobdes_subtitle = tr_posts_field('jobdes_subtitle', $pageID);

/*
[
 'title','code'
 'model_title',
 'model_subtitle',
 'model_des',
 'row'=>[
    ['title']
    ['des']
 ],
 'button',
 'link'
 'model_title'
 'model_subtitle'
 'model_des'
]
*/
$jobdes_items = tr_posts_field('jobdes_items', $pageID);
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
    <section class="recruit_message pa_section">
        <div class="kl_container">
            <div class="recruit_message_title txt_title txt_center"><?= wp_kses_post($message_title) ?></div>
            <div class="recruit_message_subtitle txt_subtitle txt_center"><?= wp_kses_post($message_subtitle) ?></div>
            <div class="recruit_message_des txt_center txt_16 txt_bold">
                <?= wp_kses_post($message_des) ?>
            </div>
        </div>
    </section>
    <section class="recruit_colab pa_section">
        <div class="kl_container">
            <div class="recruit_message_title txt_title txt_center"><?= wp_kses_post($colab_title) ?></div>
            <div class="recruit_message_subtitle txt_subtitle txt_center"><?= wp_kses_post($colab_subtitle) ?></div>
            <div class="recruit_colab_content">
               <div class="recruit_colab_content_des txt_15">
                <?= wp_kses_post($colab_des) ?>
               </div>
            </div>
        </div>
    </section>
     <section class="recruit_enviroment pa_section">
        <div class="kl_container">
            <div class="recruit_message_title txt_title txt_center"><?= wp_kses_post($envir_title) ?></div>
            <div class="recruit_message_subtitle txt_subtitle txt_center"><?= wp_kses_post($envir_subtitle) ?></div>
            <div class="recruit_enviroment_content">
               <div class="recruit_enviroment_content_des txt_15">
                <?= wp_kses_post($envir_des) ?>
               </div>
            </div>
        </div>
    </section>
    <section class="recruit_job pa_section">
        <div class="kl_container">
            <div class="recruit_job_title txt_15 txt_center"><?= wp_kses_post($recruit_des) ?></div>
            <div class="recruit_job_list">
                <?php if (!empty($recruit_items)) : ?>
                    <?php foreach ($recruit_items as $item): ?>
                    <div class="recruit_job_item">
                        <div class="recruit_job_item_inner">
                            <div class="recruit_job_item_info">
                                <div class="recruit_job_item_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_account.svg" alt="">
                                </div>
                                <div class="recruit_job_item_name txt_15 txt_bold"><?= $item['title'] ?></div>
                            </div>
                            <a href="#<?= $item['code'] ?>" class="recruit_job_item_button txt_bold"><?= $item['button'] ?></a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <section class="recruit_interview pa_section">
        <div class="kl_container">
            <div class="recruit_message_title txt_title txt_center"><?= wp_kses_post($interview_title) ?></div>
            <div class="recruit_message_subtitle txt_subtitle txt_center"><?= wp_kses_post($interview_subtitle) ?></div>
            <div class="recruit_interview_wrap swiper">
                <div class="recruit_interview_inner swiper-wrapper">
                    <?php $i = 0; ?>
                    <?php if (!empty($interview_items)) : ?>
                        <?php foreach ($interview_items as $item): ?>
                        <div class="recruit_interview_item swiper-slide">
                            <div class="recruit_interview_img img_full">
                                <img src="<?= esc_url(wp_get_attachment_url($item['img'])) ?>" alt="">
                            </div>
                            <div class="recruit_interview_info">
                                <div class="recruit_interview_info_des txt_16 txt_bold"><?= $item['title'] ?></div>
                                <div class="recruit_interview_info_inner">
                                    <div class="recruit_interview_info_time txt_14 txt_bold"><?= $item['time'] ?></div>
                                    <div class="recruit_interview_info_posi txt_18 txt_bold"><?= $item['position'] ?></div>
                                    <div class="recruit_interview_info_button txt_12" data-interview="item-<?php echo $i; ?>">more</div>
                                </div>
                            </div>
                        </div>
                        <?php $i++; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php $m = 0; ?>
            <?php if (!empty($interview_items)) : ?>
                <?php foreach ($interview_items as $item): ?>
                    <div class="recruit_interview_model" data-interview="item-<?php echo $m; ?>">
                        <div class="recruit_interview_model_overlay"></div>
                        <div class="kl_container recruit_interview_model_wrap">
                            <div class="recruit_interview_model_inner">
                                <div class="recruit_interview_model_title">
                                    <div class="recruit_interview_model_title_txt  txt_22 txt_bold"><?= $item['title'] ?></div>
                                    <div class="recruit_interview_model_title_inner">
                                        <div class="recruit_interview_info_time txt_14 txt_bold"><?= $item['time'] ?></div>
                                        <div class="recruit_interview_info_posi txt_18 txt_bold"><?= $item['position'] ?></div>
                                    </div>
                                </div>
                                <div class="recruit_interview_model_des"><?= $item['des'] ?></div>
                                <div class="recruit_interview_model_button color_white txt_center">閉じる</div>
                            </div>
                        </div>
                    </div>
                <?php $m++; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
    <section class="recruit_jobdes pa_section"> 
        <div class="recruit_jobdes_line img_full">
            <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/home_service_line1.svg" alt="">
            <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/aboutus_overview_line_mb.svg" alt="">
        </div>
        <div class="kl_container">
            <div class="recruit_jobdes_title txt_title txt_center"><?= wp_kses_post($jobdes_title) ?></div>
            <div class="recruit_jobdes_subtitle txt_subtitle txt_center"><?= wp_kses_post($jobdes_subtitle) ?></div>
            <?php $j = 0; ?>
            <?php if (!empty($jobdes_items)) : ?>
                <?php foreach ($jobdes_items as  $item): ?>
                <div class="recruit_jobdes_item" id="<?= $item['code'] ?>">
                    <?php if (!empty($item['model_title'])) : ?>
                        <?php $j++; ?>
                        <div class="recruit_jobdes_item_icon img_full" data-job="job-<?php echo $j; ?> ">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/recuirt_job_icon.svg" alt="">
                        </div>
                    <?php endif; ?>
                    <div class="recruit_jobdes_item_title">
                        <div class="recruit_jobdes_item_title_icon img_full">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/icon_account.svg" alt="">
                        </div>
                        <div class="recruit_jobdes_item_title_txt txt_18 txt_bold"><?= $item['title'] ?></div>
                    </div>
                    <div class="recruit_jobdes_item_inner">
                        <?php if (!empty($item['row'])) : ?>
                            <?php foreach ($item['row'] as $item1): ?>
                            <div class="recruit_jobdes_item_row">
                                <div class="recruit_jobdes_item_row_title txt_bold"><?= $item1['title'] ?></div>
                                <div class="recruit_jobdes_item_row_des"><?= $item1['des'] ?></div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <a href="<?= $item['link'] ?>" class="recruit_jobdes_item_button txt_16 color_white txt_wh_500">
                        <?= $item['button'] ?>
                    </a>
                    <?php if (!empty($item['model_title'])) : ?>
                        <div class="recruit_interview_model" data-job="job-<?php echo $j; ?> ">
                            <div class="recruit_interview_model_overlay"></div>
                            <div class="kl_container recruit_interview_model_wrap">
                                <div class="recruit_interview_model_inner">
                                    <div class="recruit_interview_model_title">
                                        <div class="recruit_interview_model_title_txt txt_title txt_center"><?= $item['model_title'] ?></div>
                                    <div class="recruit_interview_model_subtitle txt_subtitle txt_center"><?= $item['model_subtitle'] ?></div>
                                    </div>
                                    <div class="recruit_interview_model_des"><?= $item['model_des'] ?></div>
                                    <div class="recruit_interview_model_button color_white txt_center">閉じる</div>
                                </div>
                                
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>


<?php get_footer(); ?>
