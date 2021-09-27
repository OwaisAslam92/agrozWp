<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
        <section class="section contact-us-section">
            <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                <h2><?php echo $pageFieldsData['fs_heading']; ?></h2>
            </div>
            <div class="container">
                <div class="contact-form-wrapper">
                    <div class="contact-form-container">
                        <div class="web-form contactus-form" id="contactform">
                            <div id="mail-status"></div>
                            <div class="row">
                               <?php
                               echo do_shortcode('[contact-form-7 id="295" title="Contact Us Form"]');
                               ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>