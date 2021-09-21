<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
  

  <section class="section freshly-produced">
            <div class="container">
                <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                    <?php echo $pageFieldsData['sec_four_heading']; ?>
                </div>
            </div>
            <div class="sea-wrapper">
                <div class="sea-left-box">
                    <div class="sea-title" data-aos="fade-down" data-aos-duration="900">
                    <h3><?php echo $pageFieldsData['sec_four_building_one_heading']; ?></h3>
                    </div>
                    <div class="sea-img vertical farm" data-aos="fade-up" data-aos-duration="1000">
                        <img src="<?php echo $pageFieldsData['sec_four_building_one_image']; ?>" alt="other-farm">
                    </div>
                </div>
                <div class="sea-right-box">
                    <div class="sea-inner-box">
                        <div class="sea-title" data-aos="fade-down" data-aos-duration="900">
                        <?php echo $pageFieldsData['sec_four_building_two_heading']; ?>
                        </div>
                        <div class="sea-body">
                            <div class="verse-block" data-aos="fade-up" data-aos-duration="1100">
                                <h2>VS</h2>
                            </div>
                            <div class="sea-img-wrapper">
                                <div class="sea-img vertical farm" data-aos="fade-up" data-aos-duration="1000">
                                    <img src="<?php echo $pageFieldsData['sec_four_building_two_image']; ?>" alt="">
                                    <div class="badge-img" data-aos="zoom-out" data-aos-duration="1200">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/home/freshly-sec/fresh-badge.svg" alt="fresh-badge">
                                    </div>
                                </div>
                            </div>
                            <div class="sea-feature-wraper">
                                <div class="sea-feature" data-aos="zoom-out" data-aos-duration="900">
                                    <img src="<?php echo $pageFieldsData['sec_four_features_image']; ?>" alt="">
                                </div>
                            </div>

                        </div>


                    </div>
                </div>
            </div>
            <div class="cabbige-img">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/freshly-sec/cabbige-img.png" alt="">
            </div>
        </section>