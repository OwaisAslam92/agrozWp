<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
<section class="section happiness-with-wealth">
            <div class="happiness-wrapper">
                <div class="happiness-header">
                    <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                        <h2 data-aos="fade-down" data-aos-duration="800" class="aos-init aos-animate"><?php echo $pageFieldsData['section_two_heading']; ?></h2>
                        <small class="headline aos-init aos-animate" data-aos="fade-down" data-aos-duration="800"><?php echo $pageFieldsData['section_two_sub_heading']; ?></small>
                    </div>
                </div>
                <div class="happness-body" data-aos="fade-left" data-aos-duration="800" style="background-color: #fff4d9;">
                    <div class="swiper-container js-happiness">
                        <div class="swiper-wrapper">
                            <?php foreach($pageFieldsData['section_two_slider'] as $slider): ?>
                            <div class="swiper-slide">
                                <div class="happiness-salad-card">
                                    <div class="salad-wrapper">
                                        <div class="salad-img" data-aos="fade-left" data-aos-duration="300">
                                            <img src="<?php echo $slider['section_two_slider_image']; ?>" alt="salad-img">
                                        </div>
                                        <div class="salad-cta" data-aos="fade-up" data-aos-duration="700">
                                            <a href="<?php echo $slider['section_two_slider_button_link']; ?>" class="button curve-btn">
                                            <?php echo $slider['section_two_slider_button_text']; ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                    <div class="veggie--icon v-icon1"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/happiness-with-wealth/icon1.png" /></div>
                    <div class="veggie--icon v-icon2"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/happiness-with-wealth/icon2.png" /></div>
                    <div class="veggie--icon v-icon3"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/happiness-with-wealth/icon3.png" /></div>
                    <div class="veggie--icon v-icon4"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/happiness-with-wealth/icon4.png" /></div>
                    <div class="veggie--icon v-icon5"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/happiness-with-wealth/icon5.png" /></div>
                    <div class="veggie--icon v-icon6"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/happiness-with-wealth/icon6.png" /></div>
                    <div class="veggie--icon v-icon7"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/happiness-with-wealth/icon7.png" /></div>
                    <div class="veggie--icon v-icon8"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/happiness-with-wealth/icon8.png" /></div>
                    <div class="veggie--icon v-icon9"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/happiness-with-wealth/icon2.png" /></div>
                </div>
            </div>
        </section>