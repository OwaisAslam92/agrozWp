<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
  
  <section class="section where-to-buy">
            <div class="container">
                <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                    <h2><?php echo $pageFieldsData['sec_six_heading']; ?></h2>
                </div>
                <div class="testimonail-slider swiper-container">
                    <div class="swiper-wrapper"> <?php foreach ($pageFieldsData['sec_six_testimonials'] as $testimonials) {
                        ?>
                        <div class="swiper-slide">
                            <div class="testimonial">
                                <div class="testimonial-content">
                                    <div class="testimonial-icon">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/home/quote.svg" />
                                    </div>
                                    <p class="description">
                                        <?php echo $testimonials['sec_six_description']; ?>
                                    </p>
                                </div>
                                <h3 class="title"><?php echo $testimonials['sec_six_client_name']; ?></h3>
                            </div>
                        </div>
                        <?php
                    }?>
                        
                    </div>

                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>
            <div class="container">
                <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                    <h2><?php echo $pageFieldsData['sec_six_heading_two']; ?></h2>
                </div>
                <div class="where-to-buy">
                <?php foreach ($pageFieldsData['sec_six_stores'] as $stores) {
                   ?>
                   <div class="where-buy-card">
                            <div class="where-by-img" data-aos="fade-left" data-aos-duration="600">
                                <a href="<?php echo $stores['sec_six_store_link']; ?>" target="_blank">
                                    <img src="<?php echo $stores['sec_six_store_logo']; ?>" alt="">
                                </a>
                            </div>
                            <div class="where-buy-cta" data-aos="fade-up" data-aos-duration="800">
                                <a href="<?php echo $stores['sec_six_store_link']; ?>" class="button curve-btn" target="_blank">
                                    Visit Our Store
                                </a>
                            </div>
                    </div>
                   <?php
                }?>    
                </div>
                    
            </div>
        </section> 