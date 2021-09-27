<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
<section class="section interest-to-sell">
    <div class="container">
        <div class="interest-sell-wrapper">
            <div class="interest-heading">
                <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                    <h2>INTERESTED TO SELL AGROZ'S FRESH PRODUCE AT YOUR STORE/RESTAURANT?</h2>
                </div>
                <h4 class="interest-subheading" data-aos="fade-up" data-aos-duration="600">Contact us to learn more.</h4>
            </div>
            <div class="web-form interest-form" id="contactform">
                <div id="mail-status"></div>
                <?php
                            echo do_shortcode('[contact-form-7 id="278" title="Agritech Form"]');
                        ?>
            </div>
        </div>
    </div>
</section>