<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
  
  
  <section class="section flavour-full-section">
            <div class="container">
                <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                    <h2><?php echo $pageFieldsData['sec_three_heading']; ?></h2>
                </div>
                <div class="flavour-full-wrap">
                    <div class="flavour-full-list">
                        <div class="flavour-full-item">
                            <div class="flavour-full-card" data-aos="fade-left" data-aos-duration="800">
                                <div class="flaour-full-img" data-aos="fade-up" data-aos-duration="700">
                                    <img class="magnify-image" data-magnify-src="<?php echo $pageFieldsData['sec_three_widget'][0]['sec_three_widget_image']; ?>" src="<?php echo $pageFieldsData['sec_three_widget'][0]['sec_three_widget_image']; ?>" alt="">
                                </div>
                                <div class="flaour-title-wrap">
                                    <div class="flavour-icon" data-aos="fade-left" data-aos-duration="800">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/zoom-in.svg" alt="">
                                    </div>
                                    <h4 class="flabour-title" data-aos="fade-up" data-aos-duration="900">
                                    <?php echo $pageFieldsData['sec_three_widget'][0]['sec_three_widget_title']; ?>
                                        <small><?php echo $pageFieldsData['sec_three_widget'][0]['sec_three_widget_description']; ?></small>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="flavour-full-item">
                            <div class="flavour-full-card" data-aos="zoom-out" data-aos-duration="900">
                                <div class="flaour-full-img">
                                    <a href="javascript:playSound('crunch-sound');"> <img src="<?php echo $pageFieldsData['sec_three_widget'][1]['sec_three_widget_image']; ?>" alt=""></a>
                                    <div class="audio-circle">
                                        <a href="javascript:playSound('crunch-sound');"> <img src="<?php echo $pageFieldsData['sec_three_widget'][1]['sec_three_widget_image']; ?>" alt=""></a>
                                    </div>
                                </div>
                                <div class="flaour-title-wrap">
                                    <div class="flavour-icon" data-aos="fade-left" data-aos-duration="800">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/hearing.svg" alt="">
                                    </div>
                                    <h4 class="flabour-title" data-aos="fade-up" data-aos-duration="900">
                                    <?php echo $pageFieldsData['sec_three_widget'][1]['sec_three_widget_title']; ?>
                                        <small><?php echo $pageFieldsData['sec_three_widget'][1]['sec_three_widget_description']; ?></small>
                                    </h4>
                                    <audio id="crunch-sound" src="<?php echo get_template_directory_uri(); ?>/assets/audio/crunchy sound_lettuce.mp3" preload="auto"></audio>
                                </div>
                            </div>
                        </div>
                        <div class="flavour-full-item">
                            <div class="flavour-full-card" data-aos="fade-right" data-aos-duration="800">
                                <div class="flaour-full-img taste-img" data-aos="fade-up" data-aos-duration="700">
                                    <img src="<?php echo $pageFieldsData['sec_three_widget'][2]['sec_three_widget_image']; ?>" alt="">
                                </div>
                                <div class="flaour-title-wrap">
                                    <div class="flavour-icon" data-aos="fade-left" data-aos-duration="800">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/tongue.svg" alt="">
                                    </div>
                                    <h4 class="flabour-title" data-aos="fade-up" data-aos-duration="900">
                                    <?php echo $pageFieldsData['sec_three_widget'][2]['sec_three_widget_title']; ?>
                                        <small><?php echo $pageFieldsData['sec_three_widget'][2]['sec_three_widget_description']; ?></small>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flavour-cta" data-aos="fade-down" data-aos-duration="900">
                        <a href="javascript:" class="button curve-btn">
                            Taste the green
                        </a>
                    </div>
                </div>
            </div>
        </section>