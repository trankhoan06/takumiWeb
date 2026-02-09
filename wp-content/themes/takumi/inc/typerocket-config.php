<?php
//$int = (int) filter_var($str, FILTER_SANITIZE_NUMBER_INT);
$editorSettings = [];

// Adding Matrix field to existing "page" post type 
add_action('edit_form_after_title', function($post) use($editorSettings) {
    echo '<div class="typerocket-container">';    
    if($post->post_type == 'page' && basename(get_page_template())=="homepage.php") {
        remove_post_type_support( 'page', 'editor' );

        $form = tr_form();
        echo beginBox("Banner Chính",true);
        echo $form->text('banner_title')->setLabel("Tiêu đề");
        echo $form->text('banner_des')->setLabel("Tiêu đề phụ");
        echo $form->image('bg_banner')->setLabel("Background banner");
        echo endBox();
        //subdivision

        echo beginBox("Giới thiệu",true);
        echo $form->repeater('about_items')->setLabel("Danh sách")->setFields([
                $form->text('title')->setLabel("Tiêu đề"),
                $form->text('des')->setLabel("Mô tả"),

        ]);
        echo $form->text('about_subtitle')->setLabel("Tiêu đề phụ");
        echo $form->editor('about_des')->setLabel("Mô tả");
        echo endBox();


        echo beginBox("Dịch vụ",true);
        echo $form->image('service_img')->setLabel("hình ảnh");
        echo $form->text('service_title')->setLabel("Tiêu đề");
        echo $form->text('service_subtitle')->setLabel("Tiêu đề phụ");
        echo $form->text('service_des')->setLabel("Mô tả");
        echo $form->repeater('service_items')->setLabel("Danh sách")->setFields([
                $form->image('img')->setLabel("icon"),
                $form->text('des')->setLabel("Mô tả"),

        ]);
        echo $form->text('service_text')->setLabel("text link");
        echo $form->text('service_link')->setLabel("link");
        echo endBox();


        echo beginBox("Bản đồ",true);
        echo $form->text('title')->setLabel("Tiêu đề");
        echo $form->text('subtitle')->setLabel("Tiêu đề phụ");
         echo $form->repeater('map_items')->setLabel("Danh sách")->setFields([
            $form->text('link')->setLabel("link bản đồ"),
             $form->text('name_ja')->setLabel("Tên tiếng nhật"),
             $form->text('name_en')->setLabel("Tên tiếng anh"),
             $form->editor('des')->setLabel("Mô tả"),

        ]);
        echo endBox();

         echo beginBox("tab",true);
        echo $form->repeater('tab_items')->setLabel("Danh sách")->setFields([
            $form->image('img')->setLabel("hình ảnh"),
             $form->text('link')->setLabel("link"),
             $form->text('title')->setLabel("Tiêu đề"),
             $form->text('subtitle')->setLabel("Tiêu đề phụ"),
             $form->editor('des')->setLabel("Mô tả"),

        ]);
        echo endBox();

         echo beginBox("Liên hệ",true);
            echo $form->text('contact_title')->setLabel("Tiêu đề");
            echo $form->text('contact_subtitle')->setLabel("Tiêu đề phụ");
            echo $form->text('contact_des')->setLabel("Mô tả");
            // echo $form->image('tel_icon')->setLabel("icon");
            echo $form->text('tel_title')->setLabel("Tiêu đề liên hệ");
            echo $form->text('tel_tel')->setLabel("tel");
            echo $form->text('tel_num')->setLabel("Số điện thoại");
            echo $form->text('tel_des')->setLabel("Mô tả thời gian làm việc");
            echo $form->text('request_title')->setLabel("Tiêu đề yêu cầu");
            echo $form->text('request_link')->setLabel("link");
            echo $form->text('request_txt')->setLabel("text link");

        echo endBox();

    }

    else if($post->post_type == 'page' && basename(get_page_template())=="company.php") {
        remove_post_type_support( 'page', 'editor' );


        $form = tr_form();
        echo beginBox("Banner Chính",true);
            echo $form->text('banner_subtitle')->setLabel("Tiêu đề phụ");
            echo $form->text('banner_title')->setLabel("Tiêu đề");
            echo $form->editor('banner_des')->setLabel("Mô tả");
            echo $form->image('banner_img')->setLabel("Hình ảnh");
        echo endBox();

        
        echo beginBox("Quản lý",true);
        echo $form->text('management_title')->setLabel("Tiêu đề");
            echo $form->text('management_subtitle')->setLabel("Tiêu đề phụ");
            echo $form->image('management_img')->setLabel("Hình ảnh");
        echo endBox();


        echo beginBox("Lời chào hỏi",true);
            echo $form->image('greet_img')->setLabel("Hình ảnh");
            echo $form->text('greet_title')->setLabel("Tiêu đề");
            echo $form->text('greet_subtitle')->setLabel("Tiêu đề phụ");
            echo $form->editor('greet_des')->setLabel("Mô tả");
            echo $form->text('greet_name')->setLabel("Tên");
        echo endBox();

        echo beginBox("Tổng quan",true);
            echo $form->text('view_title')->setLabel("Tiêu đề");
            echo $form->text('view_subtitle')->setLabel("Tiêu đề phụ");
            echo $form->repeater('view_items')->setLabel("Danh sách")->setFields([
                $form->text('title')->setLabel("Tiêu đề"),
                $form->editor('des')->setLabel("Mô tả"),

        ]); 
        echo endBox();

        echo beginBox("Lịch sử hình thành",true);
            echo $form->text('history_title')->setLabel("Tiêu đề");
            echo $form->text('history_subtitle')->setLabel("Tiêu đề phụ");
            echo $form->repeater('history_items')->setLabel("Danh sách")->setFields([
                $form->text('title')->setLabel("Tiêu đề"),
                $form->editor('des')->setLabel("Mô tả"),

        ]); 
        echo endBox();

         echo beginBox("Liên hệ",true);
            echo $form->text('contact_title')->setLabel("Tiêu đề");
            echo $form->text('contact_subtitle')->setLabel("Tiêu đề phụ");
            echo $form->text('contact_des')->setLabel("Mô tả");
            // echo $form->image('tel_icon')->setLabel("icon");
            echo $form->text('tel_title')->setLabel("Tiêu đề liên hệ");
            echo $form->text('tel_tel')->setLabel("tel");
            echo $form->text('tel_num')->setLabel("Số điện thoại");
            echo $form->text('tel_des')->setLabel("Mô tả thời gian làm việc");
            echo $form->text('request_title')->setLabel("Tiêu đề yêu cầu");
            echo $form->text('request_link')->setLabel("link");
            echo $form->text('request_txt')->setLabel("text link");

        echo endBox();


    }


    else if($post->post_type == 'page' && basename(get_page_template())=="contact.php") {
        remove_post_type_support( 'page', 'editor' );

        $form = tr_form();
        echo beginBox("Banner Chính",true);
            echo $form->text('banner_subtitle')->setLabel("Tiêu đề phụ");
            echo $form->text('banner_title')->setLabel("Tiêu đề");
            echo $form->editor('banner_des')->setLabel("Mô tả");
            echo $form->image('banner_img')->setLabel("Hình ảnh");
        echo endBox();


        echo beginBox("Liên hệ",true);
            // echo $form->image('tel_icon')->setLabel("icon");
            echo $form->text('tel_title')->setLabel("Tiêu đề liên hệ");
            echo $form->text('tel_tel')->setLabel("tel");
            echo $form->text('tel_num')->setLabel("Số điện thoại");
            echo $form->text('tel_des')->setLabel("Mô tả thời gian làm việc");

        echo endBox();

        echo beginBox("form",true);
            // echo $form->image('tel_icon')->setLabel("icon");
            echo $form->text('form_title')->setLabel("Tiêu đề");

        echo endBox();


    }


    else if($post->post_type == 'page'){
        $form = tr_form();
        echo beginBox("Banner Chính",true);
        echo $form->row(
            $form->image('banner_image')->setLabel("Banner"),
            $form->image('banner_image_mobile')->setLabel("Banner Mobile")
        );
        echo $form->row(
            $form->text('banner_title')->setLabel("Tiêu đề"),
            $form->textarea('banner_content')->setLabel("Nội dung")
        );
        echo endBox();
    }
    echo '</div>';
});

add_action('edit_form_after_editor', function($post) use($editorSettings) {
    echo '<div class="typerocket-container">';
    if($post->post_type == 'page' && basename(get_page_template())=="pdppolicy.php") {

    }
    echo '</div>';
});



/*
$floor = tr_post_type('floor','Tầng')->setSlug('tang')->setIcon('Book');
$args = $floor->getArguments();
$args = array_merge( $args, array(
  'supports'  =>  array('title','thumbnail'),
  'publicly_queryable'  => false
  )
);

$floor->setArguments( $args );
$floorDetails = tr_meta_box('floor_detail')->setLabel("Chi tiết");
$floorDetails->setCallback(function(){
    $form = tr_form();

    echo $form->row(
        $form->text('subdivision_title')->setLabel("Tiêu đề"),
        $form->image('subdivision_bg')->setLabel("Hình nền")
    );
    echo $form->repeater('prod_items')->setLabel("Sản phẩm")->setFields([
            $form->row(
                $form->text('title')->setLabel("Tên sản phẩm"),
                $form->search('prod')->setPostType('prod')->setLabel("Chọn Sản phẩm"),
                $form->text('position')->setLabel("Vị trí trên hình (Top,Left)")
            ),
            $form->textarea('coordinates')->setLabel("Tọa độ")
    ]);
    echo $form->repeater('legend')->setLabel("Ghi chú")->setFields([
        $form->row(
            $form->text('title')->setLabel("Tên sản phẩm"),
            $form->color('color')->setLabel("Mã màu")
        )
    ]);



});
$floor->apply($floorDetails);

$floorcate = tr_taxonomy('floorcate', 'Tháp');
$floorcate->setSlug('thap');
$floorcate->setHierarchical();

$floorcate->setMainForm(function() {
    $form = tr_form();
    echo $form->image('map')->setLabel("Hình vị trí");
});


$args = $floorcate->getArguments();
$args = array_merge( $args, array( 'show_admin_column' => true ) );
$floorcate->setArguments( $args );
$floor->apply($floorcate);



$prod = tr_post_type('prod','Sản phẩm')->setSlug('san-pham')->setIcon('Book');
$args = $prod->getArguments();
$args = array_merge( $args, array(
  'supports'  =>  array('title','thumbnail'),
  'publicly_queryable'  => false
  )
);

$prod->setArguments( $args );
$prodDetails = tr_meta_box('prod_detail')->setLabel("Chi tiết");
$prodDetails->setCallback(function(){
    $form = tr_form();
    echo $form->row(
        $form->text('bed')->setLabel("Phòng ngủ"),
        $form->text('bath')->setLabel("Phòng tắm"),
        $form->text('acreage_1')->setLabel("Diện tích tim tưởng"),
        $form->text('acreage_2')->setLabel("Diện tích thông thủy")

    );
    echo $form->row(
        $form->text('link_360')->setLabel("Link 360")
        //$form->image('map')->setLabel("Hình vị trí"),

    );

    echo $form->repeater('image_items')->setLabel("Hình ảnh mặt bằng")->setFields([
        $form->row(
            $form->text('title')->setLabel("Tiêu đề"),
            $form->image('image')->setLabel("Hình")
        )
    ]);

    echo $form->repeater('other_items')->setLabel("Hình ảnh Phối cảnh")->setFields([
        $form->row(
            $form->text('title')->setLabel("Tiêu đề"),
            $form->image('image')->setLabel("Hình")
        )
    ]);

});
$prod->apply($prodDetails);

*/



$register = tr_post_type('register','Liên hệ')->setSlug('dang-ky-slug')->setIcon('Book');  
$args = $register->getArguments();
$args = array_merge( $args, array( 
  'supports'  =>  array('title'),
  'publicly_queryable'  => false
  )
);

$register->setArguments( $args );
$registerDetails = tr_meta_box('register_detail')->setLabel("Chi tiết");
$registerDetails->setCallback(function(){
    $form = tr_form();
    echo $form->text('mobile')->setLabel("Số điện thoại");
    echo $form->text('email')->setLabel("Email");
    //echo $form->text('address')->setLabel("Địa chỉ");
    echo $form->text('interest')->setLabel("Quan tâm");
    echo $form->text('device')->setLabel("Thiết Bị");
    echo $form->text('source')->setLabel("Nguồn");
    echo $form->text('user_agent')->setLabel("User Agent");
    echo $form->textarea('content')->setLabel("Nội dung");

});
$register->apply($registerDetails);

$register->addColumn('mobile', true, 'Số điện thoại', function($value) {
    echo $value;
}, 'text');
$register->addColumn('email', true, 'Email', function($value) {
    echo $value;
}, 'text');
/*$register->addColumn('address', true, 'Địa chỉ', function($value) {
    echo $value;
}, 'text');
*/
$register->addColumn('interest', true, 'Sản phẩm quan tâm', function($value) {
    echo $value;
}, 'text');

$register->addColumn('content', true, 'Nội dung', function($value) {
    echo $value;
}, 'text');
$register->addColumn('device', true, 'Thiết bị', function($value) {
    echo $value;
}, 'text');
$register->addColumn('source', true, 'Nguồn', function($value) {
    echo $value;
}, 'text');


