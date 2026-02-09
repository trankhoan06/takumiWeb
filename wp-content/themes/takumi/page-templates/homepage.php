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

?>
    <section class="home_hero">
        <div class="home_hero_img img_full">
            <<img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/home_hero.jpg" alt="">
            <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/home_hero_mb.jpg" alt="">
        </div>
        <div class="home_hero_content">
            <div class="home_hero_content_img img_full">
                <!-- <img src="<?php echo get_template_directory_uri(); ?>/images/txt_hero.svg" alt=""> -->
                 <div class="home_hero_content_img_item_title txt_title_hero">IMAGINE A HAPPY FACE</div>
            </div>
            <div class="home_hero_content_img1 img_full">
                <img src="<?php echo get_template_directory_uri(); ?>/images/txt_subtitle_hero.svg" alt="">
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
                        <div class="home_about_content_img_item">
                            <div class="home_about_content_img_item_title txt_title_big">技術力</div>
                            <div class="home_about_content_img_item_des txt_18">TECHNIQUE</div>
                        </div>
                        <div class="home_about_content_img_item">
                            <div class="home_about_content_img_item_title txt_title_big">提案力</div>
                            <div class="home_about_content_img_item_des txt_18">PROPOSAL</div>
                        </div>
                        <div class="home_about_content_img_item">
                            <div class="home_about_content_img_item_title txt_title_big">想像力</div>
                            <div class="home_about_content_img_item_des txt_18">IMAGINATION</div>
                        </div>
                    </div>
                    <div class="home_about_content_title txt_center txt_title">～お客様の発展を支え、共に成長する～</div>
                    <div class="home_about_content_des txt_18 txt_center">
                        <p>私たちは、お客様のニーズを深く理解し</p>
                        <p>それ以上の結果を提供する鉄骨業界のプロ集団であり、</p>
                        <p>お客様にとって必要不可欠な存在になることを目指します。</p>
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
                        <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_img.jpg" alt="">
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
                    <div class="home_service_info_title txt_title">業務内容</div>
                    <div class="home_service_info_subtitle txt_subtitle">SERVICE</div>
                    <div class="home_service_info_des txt_15">鉄骨のプロフェッショナルが多岐にわたり対応します。</div>
                    <div class="home_service_info_list">
                        <div class="home_service_info_list_item">
                            <div class="home_service_info_list_item_img img_full">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_item.svg" alt="">
                            </div>
                            <div class="home_service_info_list_item_des txt_center">一般図作成</div>
                        </div>
                        <div class="home_service_info_list_item">
                            <div class="home_service_info_list_item_img img_full">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_item.svg" alt="">
                            </div>
                            <div class="home_service_info_list_item_des txt_center">単品詳細図<br>作成</div>
                        </div>
                        <div class="home_service_info_list_item">
                            <div class="home_service_info_list_item_img img_full">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_item.svg" alt="">
                            </div>
                            <div class="home_service_info_list_item_des txt_center">一般図作成</div>
                        </div>
                        <div class="home_service_info_list_item">
                            <div class="home_service_info_list_item_img img_full">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_item.svg" alt="">
                            </div>
                            <div class="home_service_info_list_item_des txt_center">一般図作成</div>
                        </div>
                        <div class="home_service_info_list_item">
                            <div class="home_service_info_list_item_img img_full">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_item.svg" alt="">
                            </div>
                            <div class="home_service_info_list_item_des txt_center">一般図作成</div>
                        </div>
                        <div class="home_service_info_list_item">
                            <div class="home_service_info_list_item_img img_full">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_item.svg" alt="">
                            </div>
                            <div class="home_service_info_list_item_des txt_center">一般図作成</div>
                        </div>
                        <div class="home_service_info_list_item">
                            <div class="home_service_info_list_item_img img_full">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_item.svg" alt="">
                            </div>
                            <div class="home_service_info_list_item_des txt_center">一般図作成</div>
                        </div>
                        <div class="home_service_info_list_item">
                            <div class="home_service_info_list_item_img img_full">
                                <img src="<?php echo get_template_directory_uri(); ?>/images/home_service_item.svg" alt="">
                            </div>
                            <div class="home_service_info_list_item_des txt_center">一般図作成</div>
                        </div>
                    </div>
                    <div class="home_service_info_link_wrap">
                        <a href="#" class="home_service_info_link">
                            <div class="home_service_info_link_txt txt_12">more</div>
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
                <div class="home_access_title txt_center txt_title">会社アクセス</div>
                <div class="home_access_subtitle txt_center txt_subtitle">ACCESS</div>
                <div class="home_access_line img_full">
                    <img class="middle" src="<?php echo get_template_directory_uri(); ?>/images/home_access_line.svg" alt="">
                    <img class="mobile" src="<?php echo get_template_directory_uri(); ?>/images/home_access_line_mb.svg" alt="">
                </div>
                <div class="home_access_list">
                    <div class="home_access_list_item">
                        <div class="home_access_list_item_info">
                            <div class="home_access_list_item_info_head">
                                <div class="home_access_list_item_info_head_en txt_center">COLABO TOKYO</div>
                                <div class="home_access_list_item_info_head_ja txt_center">東京本社</div>
                            </div>
                            <div class="home_access_list_item_info_tel txt_15">
                                〒105-0013
                                <br>
                                東京都港区浜松町1-7-3
                                <br>
                                TEL:03-6441-0220
                                <br>
                                FAX:03-6441-0224
                            </div>
                            <div class="home_access_list_item_info_des txt_15">
                                JR「浜松町」駅　北口より徒歩5分
                                <br>
                                都営地下鉄「大門」駅　B1出口より徒歩5分
                            </div>
                        </div>
                        <div class="home_access_list_item_map">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.983643001294!2d106.68496261511761!3d10.81256336148149!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317528e7eee36e73%3A0xf47b1d6f98ebc26a!2zMDYgTmd1eeG7hW4gVHJ1bmcgVHLhu7FjLCBQaMaw4budbmcgNSwgQsOsbmggVGjhuqFuaCwgVGjDoG5oIHBo4buRIEjhu5MgQ2jDrSBNaW5oLCDjg5njg4jjg4rjg6A!5e0!3m2!1sja!2sjp!4v1653441383682!5m2!1sja!2sjp" frameborder="0"></iframe>
                        </div>
                    </div>
                     <div class="home_access_list_item">
                        <div class="home_access_list_item_info">
                            <div class="home_access_list_item_info_head">
                                <div class="home_access_list_item_info_head_en txt_center">COLABO TOKYO</div>
                                <div class="home_access_list_item_info_head_ja txt_center">東京本社</div>
                            </div>
                            <div class="home_access_list_item_info_tel txt_15">
                                〒105-0013
                                <br>
                                東京都港区浜松町1-7-3
                                <br>
                                TEL:03-6441-0220
                                <br>
                                FAX:03-6441-0224
                            </div>
                        </div>
                        <div class="home_access_list_item_map">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.983643001294!2d106.68496261511761!3d10.81256336148149!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317528e7eee36e73%3A0xf47b1d6f98ebc26a!2zMDYgTmd1eeG7hW4gVHJ1bmcgVHLhu7FjLCBQaMaw4budbmcgNSwgQsOsbmggVGjhuqFuaCwgVGjDoG5oIHBo4buRIEjhu5MgQ2jDrSBNaW5oLCDjg5njg4jjg4rjg6A!5e0!3m2!1sja!2sjp!4v1653441383682!5m2!1sja!2sjp" frameborder="0"></iframe>
                        </div>
                    </div>
                     <div class="home_access_list_item">
                        <div class="home_access_list_item_info">
                            <div class="home_access_list_item_info_head">
                                <div class="home_access_list_item_info_head_en txt_center">COLABO TOKYO</div>
                                <div class="home_access_list_item_info_head_ja txt_center">東京本社</div>
                            </div>
                            <div class="home_access_list_item_info_tel txt_15">
                                〒105-0013
                                <br>
                                東京都港区浜松町1-7-3
                                <br>
                                TEL:03-6441-0220
                                <br>
                                FAX:03-6441-0224
                            </div>
                        </div>
                        <div class="home_access_list_item_map">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.983643001294!2d106.68496261511761!3d10.81256336148149!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317528e7eee36e73%3A0xf47b1d6f98ebc26a!2zMDYgTmd1eeG7hW4gVHJ1bmcgVHLhu7FjLCBQaMaw4budbmcgNSwgQsOsbmggVGjhuqFuaCwgVGjDoG5oIHBo4buRIEjhu5MgQ2jDrSBNaW5oLCDjg5njg4jjg4rjg6A!5e0!3m2!1sja!2sjp!4v1653441383682!5m2!1sja!2sjp" frameborder="0"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="home_company">
        <div class="home_company_inner">
            <div class="kl_container">
                <div class="home_company_list">
                    <a href="#" class="home_company_item">
                        <div class="home_company_item_img img_full">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/home_company.jpg" alt="">
                        </div>
                        <div class="home_company_item_content">
                            <div class="home_company_item_content_title txt_title txt_center color_white">採用情報</div>
                            <div class="home_company_item_content_subtitle txt_subtitle txt_center color_white">RECRUIT</div>
                            <div class="home_company_item_content_line"></div>
                            <div class="home_company_item_content_des txt_center color_white">
                                採用メッセージ/COLABOの取り組み/
                                <br>
                                はたらく環境/社員インタビュー/募集要項
                            </div>
                        </div>
                    </a>
                    <a href="#" class="home_company_item">
                        <div class="home_company_item_img img_full">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/home_recruit.jpg" alt="">
                        </div>
                        <div class="home_company_item_content">
                            <div class="home_company_item_content_title txt_title txt_center color_white">採用情報</div>
                            <div class="home_company_item_content_subtitle txt_subtitle txt_center color_white">RECRUIT</div>
                            <div class="home_company_item_content_line"></div>
                            <div class="home_company_item_content_des txt_center color_white">
                                採用メッセージ/COLABOの取り組み/
                                <br>
                                はたらく環境/社員インタビュー/募集要項
                            </div>
                        </div>
                    </a>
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
                    <div class="home_company_contact_title txt_center txt_title">お問い合わせ</div>
                    <div class="home_company_contact_subtitle txt_center txt_subtitle">CONTACT</div>
                    <div class="home_company_contact_des txt_center txt_15">鉄骨工事に関わることすべて、<br class="mobile">COLABOにお任せください。</div>
                    <div class="home_company_contact_list">
                        <div class="home_company_contact_list_item">
                            <div class="home_company_contact_list_item_title">
                                <div class="home_company_contact_list_item_title_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_tel.svg" alt="">
                                </div>
                                <div class="home_company_contact_list_item_title_txt txt_18 ">お電話でのお問い合わせ</div>
                            </div>
                            <div class="home_company_contact_list_item_line"></div>
                            <div class="home_company_contact_list_item_des">
                                <div class="home_company_contact_list_item_tel txt_uppercase txt_20">tel</div>
                                <div class="home_company_contact_list_item_txt txt_40">03-6441-0220</div>
                            </div>
                            <div class="home_company_contact_list_item_cap txt_center txt_15 txt_bold">（月～金　9:00～18:00　※土日祝日を除く)</div>
                        </div>
                        <div class="home_company_contact_list_item">
                            <div class="home_company_contact_list_item_title">
                                <div class="home_company_contact_list_item_title_icon img_full">
                                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_tel.svg" alt="">
                                </div>
                                <div class="home_company_contact_list_item_title_txt txt_18 ">お電話でのお問い合わせ</div>
                            </div>
                            <div class="home_company_contact_list_item_line"></div>
                            <a href="#" class="home_company_contact_list_item_button txt_16 color_white">お問い合わせフォームへ</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


<?php get_footer(); ?>
