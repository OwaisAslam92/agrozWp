<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
<section class="section disrputive-section">
    <div class="twocol-row">
        <div class="col-30">
            <div class="disrputive-wrap">
                <div class="sec-head discrputive-head" data-aos="fade-up" data-aos-duration="700" data-aos-delay="200">
                    <h2><?php echo $pageFieldsData['sec_four_heading']; ?></h2>
                </div>
                <div class="discrputive-body" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300">
                    <p>
                    <?php echo $pageFieldsData['sec_four_description']; ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-70">
            <div class="disrputive-cards-wrapper">
                <div class="vege-top-left">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/freshly-sec/cabbige-img.png" alt="">
                </div>
                <div class="vege-bottom-right">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/home/products/products-2.png" alt="">
                </div>
                <div class="disrputive-card-list">
                    <?php
                        foreach ($pageFieldsData['cards'] as $cards) {
                            ?>
                            <div class="disrputive-card" data-aos="fade-up" data-aos-duration="700" data-aos-delay="200">
                                <div class="disrputive-card-img" data-aos="zoom-in" data-aos-duration="800">
                                    <img src="<?php echo $cards['sec_four_card_image']; ?>" alt="">
                                </div>
                                <span class="greyline" data-aos="fade-up" data-aos-duration="900"></span>
                                <h4 class="disrputive-title" data-aos="fade-up" data-aos-duration="1000">
                                <?php echo $cards['sec_four_card_title']; ?>
                                </h4>
                            </div>
                            <?php
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>