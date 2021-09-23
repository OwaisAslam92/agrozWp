<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
  
  <section class="section newletter-section" style="background-image: url('../agrozWp/wp-content/themes/agroz/assets/images/home/newsletter/newsletter-img.png');">
            <div class="container">
                <div class="newsletter-caption" id="contactform">
                    <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                        <h2>JOIN US TO CREATE A POWERFUL
                            <span>IMPACT ON OUR GREEN EARTH</span>
                        </h2>
                    </div>
                    <div class="row">
                        <div id="mail-status"></div>
                        <?php
                            echo do_shortcode('[contact-form-7 id="200" title="Home page newsletter"]')
                        ?>
                    </div>                     
                </div>
            </div>
        </section>