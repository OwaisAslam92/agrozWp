<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
<section class="section inner-banner-section">
    <div class="inner-banner-img" style="background-image:url('<?php echo $pageFieldsData['banner_image']; ?>');">
        <div class="banner-caption inner-caption">
            <div class="container">
                <h1 class="inner-ban-head" data-aos="zoom-out" data-aos-duration="900">
                <?php echo $pageFieldsData['banner_title']; ?>
                </h1>
                <h2 class="ban-headline" data-aos="zoom-out" data-aos-duration="900">
                <?php echo $pageFieldsData['banner_sub_title']; ?>
                </h2>
            </div>
        </div>
</section>