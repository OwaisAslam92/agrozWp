<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
<section class="section how-we-grow">
    <div class="twocol-row">
        <div class="col-50">
            <div class="grow-txt-box" data-aos="fade-left" data-aos-duration="700">
                <div class="sec-head" data-aos="fade-up" data-aos-duration="800">
                    <h2 class="grow-heading"><?php echo $pageFieldsData['sec_two_heading']; ?></h2>
                </div>
                <div class="grow-content" data-aos="fade-down" data-aos-duration="800" style="text-align:justify">
                <?php echo $pageFieldsData['sec_two_description']; ?>
                    </div>
                <div class="veg-top-right">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/products/products-1.png" alt="">
                </div>
                <div class="veg-bottom-left">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/products/products-3.png" alt="">
                </div>
            </div>
        </div>
        <div class="col-50">
            <div class="we-grow-img" data-aos="fade-right" data-aos-duration="700">
                <img src="<?php echo $pageFieldsData['sec_two_image']; ?>" alt="">
            </div>
        </div>
    </div>
</section>