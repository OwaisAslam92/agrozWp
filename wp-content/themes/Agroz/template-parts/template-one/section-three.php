<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
<section class="section agroz-difference">
    <div class="container">
        <div class="sec-head" data-aos="fade-up" data-aos-duration="400">
            <h2><?php echo $pageFieldsData['sec_three_heading']; ?></h2>
        </div>
        <div class="agroz-diff-wrapper">
            <div class="agroz-diff-list">
                <?php foreach ($pageFieldsData['sec_three_widgets'] as $widget) {
                   ?>
                   <div class="agroz-diff-card" data-aos="zoom-in" data-aos-duration="500" data-aos-delay="100">
                    <div class="rounded-progresss-bar">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/about/progress-.svg" alt="">
                    </div>
                    <div class="progress-body">
                        <div class="progress-title">
                            <h3><?php echo $widget['sec_three_widget_heading']; ?>
                            </h3>
                        </div>
                        <div class="progress-discrip">
                        <p><?php echo $widget['sec_three_widget_description']; ?></p>
                        </div>
                    </div>
                </div>
                   <?php
                }?>
                
            </div>
        </div>
    </div>
</section>