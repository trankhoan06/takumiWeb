<?php
/**
 * Template Name: contact
 * Description:
 *
 * Tip:
 *
 * @package WordPress
 * @subpackage takumi
 * @since takumi 1.0
 */

get_header();
wp_enqueue_style( 'contact-css', get_template_directory_uri() . '/css/contact.css');
wp_enqueue_script( 'contact-js', get_template_directory_uri() . '/js/contact.js');

$pageID = get_queried_object_id();
// Banner Chính
$banner_subtitle = tr_posts_field('banner_subtitle', $pageID);
$banner_title    = tr_posts_field('banner_title', $pageID);
$banner_des      = tr_posts_field('banner_des', $pageID); // editor
$banner_img      = wp_get_attachment_url(tr_posts_field('banner_img', $pageID));


// =====================
// Liên hệ
$tel_title = tr_posts_field('tel_title', $pageID);
$tel_tel   = tr_posts_field('tel_tel', $pageID);
$tel_num   = tr_posts_field('tel_num', $pageID);
$tel_des   = tr_posts_field('tel_des', $pageID);


// =====================
// Form
$form_title = tr_posts_field('form_title', $pageID);
?>
    
<section class="page_title">
        <div class="kl_container">
            <div class="page_title_line"></div>
            <div class="page_title_subtitle txt_center txt_subtitle"><?= wp_kses_post($banner_subtitle) ?></div>
            <div class="page_title_title txt_title txt_center"><?= wp_kses_post($banner_title) ?></div>
            <div class="page_title_des txt_15 txt_center">
                <?= wp_kses_post($banner_des) ?>
            </div>
        </div>
        <div class="page_title_img img_full">
            <img src="<?php echo $banner_img ?>" alt="">
        </div>
    </section>
    <section class="contact_main pa_section">
        <div class="kl_container">
            <div class="contact_main_title">
                <div class="contact_main_title_icon img_full ">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_tel.svg" alt="">
                </div>
                <div class="contact_main_title_txt txt_18"><?= wp_kses_post($tel_title) ?></div>
            </div>
            <div class="contact_main_line"></div>
            <div class="contact_main_tel txt_bold">
                <div class="contact_main_tel_txt txt_uppercase txt_20"><?= wp_kses_post($tel_tel) ?></div>
                <div class="contact_main_tel_phone txt_40"><?= wp_kses_post($tel_num) ?></div>
            </div>
            <div class="contact_main_cap txt_15 txt_bold txt_center"><?= wp_kses_post($tel_des) ?></div>
        </div>
    </section>
    <section class="contact_form pa_section">
        <div class="kl_container">
            <div class="contact_main_title">
                <div class="contact_main_title_icon img_full ">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/icon_tv.svg" alt="">
                </div>
                <div class="contact_main_title_txt txt_18"><?= wp_kses_post($form_title) ?></div>
            </div>
            <div class="contact_form_inner">
                <div class="contact_form_item">
                    <div class="contact_form_type_label"> 
                        <div class="contact_form_type_label_txt">■お問い合わせ種類</div>
                        <div class="contact_form_type_label_sub">必須</div>
                    </div>
                    <div class="contact_form_type_item">
                        <input type="radio" name="inquiry_type" value="仕事のご依頼・お問い合わせ、見積のご依頼" id="form_type1">
                        <label for="form_type1">仕事のご依頼・お問い合わせ、見積のご依頼</label>
                    </div>
                     <div class="contact_form_type_item">
                         <input type="radio" name="inquiry_type" value="採用に関するお問い合わせ" id="form_type2">
                        <label for="form_type2">採用に関するお問い合わせ</label>
                    </div>
                     <div class="contact_form_type_item">
                        <input type="radio" name="inquiry_type" value="その他のお問い合わせ" id="form_type3">
                        <label for="form_type3">その他のお問い合わせ</label>
                    </div>
                </div>
                <div class="contact_form_item input_400">
                    <div class="contact_form_type_label"> 
                        <div class="contact_form_type_label_txt">■お名前</div>
                        <div class="contact_form_type_label_sub">必須</div>
                    </div>
                    <input type="text" name="name" required>
                </div>
                <div class="contact_form_item input_600">
                    <div class="contact_form_type_label"> 
                        <div class="contact_form_type_label_txt">■会社名</div>
                    </div>
                    <input type="text" name="company">
                </div>
                <div class="contact_form_item input_400">
                    <div class="contact_form_type_label"> 
                        <div class="contact_form_type_label_txt">■ご連絡先電話番号</div>
                    </div>
                    <input type="tel" name="phone" placeholder="例）03-6441-0220">
                </div>
                 <div class="contact_form_item input_600">
                    <div class="contact_form_type_label"> 
                        <div class="contact_form_type_label_txt">■メールアドレス</div>
                        <div class="contact_form_type_label_sub">必須</div>
                    </div>
                    <input type="email" name="email" placeholder="半角英数でご入力ください" required>
                </div>
                <div class="contact_form_item input_600">
                    <div class="contact_form_type_label"> 
                        <div class="contact_form_type_label_txt">■確認用メールアドレス</div>
                        <div class="contact_form_type_label_sub">必須</div>
                    </div>
                    <input type="email" name="email_confirm" placeholder="確認の為、上記と同じアドレスをご入力ください" required>
                </div>
                <div class="contact_form_item">
                    <div class="contact_form_type_label"> 
                        <div class="contact_form_type_label_txt">■お問い合わせ内容</div>
                        <div class="contact_form_type_label_sub">必須</div>
                    </div>
                     <textarea name="message" rows="10" required></textarea>
                </div>
                <div class="contact_form_policy">
                    <strong >プライバシーポリシー</strong>
                    <p>をご確認の上、「送信する」ボタンを押してください。</p>
                </div>
                <div class="contact_form_check txt_center">
                    <input type="checkbox" name="privacy_agree" id="check" required>
                    <label for="check">プライバシーポリシーに同意する</label>
                </div>
                <!-- active -->
                <div class="contact_form_submit txt_16 color_white">送信する</div>
            </div>
        </div>
    </section>
    <section class="contact_model">
        <div class="contact_model_overlay"></div>
        <div class="contact_model_wrap kl_container">
            <div class="contact_model_inner">
                 <div class="contact_model_title">
                    <div class="contact_model_title_txt txt_title txt_center">こんな方を求めています</div>
                </div>
                <div class="contact_model_des"></div>
                <div class="contact_model_button color_white txt_center">閉じる</div>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
