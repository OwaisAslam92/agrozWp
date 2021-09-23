<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
<section class="section about-circle-sec">
    <div class="banner-ribbon">
        <div class="container">
            <div class="ribbon-wrapper">
                <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                    <h2><?php echo $pageFieldsData['sec_one_heading']; ?></h2>
                </div>

            </div>
        </div>
    </div>
    </div>
    <div class="container">
        <div class="about-circle-wrapper" data-aos="zoom-in" data-aos-duration="900">
            <div class="circle-dots-img" data-aos="zoom-out" data-aos-duration="900">
                <img src="<?php echo $pageFieldsData['sec_one_image']; ?>" alt="">
            </div>
        </div>
    </div>
</section>