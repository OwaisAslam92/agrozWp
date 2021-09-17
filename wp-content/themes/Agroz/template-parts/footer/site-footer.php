<?php
$optionFields = get_fields('option');
?>
<footer class="footer">
    <div class="footer-wrapper">
        <div class="footer-left">
            <div class="footer-logo" data-aos="fade-left" data-aos-duration="900">
                <img src="<?php echo $optionFields['footer_logo']; ?>" alt="footer-logo">
            </div>
        </div>
        <div class="footer-middle">
        <?php get_template_part( 'template-parts/footer/footer-menu' ); ?>
        </div>
        <div class="footer-right">
            <!-- <div class="grey-box" data-aos="fade-up" data-aos-duration="600"></div> -->
            <div class="footer-terms-wrap">
                <p class="join-text" data-aos="fade-up" data-aos-duration="600"><?php echo $optionFields['footer_text']; ?></p>
                <ul class="term-list">
                    <?php
                        foreach ($optionFields['footer_links'] as $footerLinks) {                            
                            $duration = 800;
                            ?>
                            <li class="terms-list-item" data-aos="fade-up" data-aos-duration="<?php echo $duration; ?>">
                                <div class="term-list-link">
                                    <a href="<?php echo get_the_permalink($footerLinks->ID); ?>" ><?php echo $footerLinks->post_title; ?></a>
                                </div>
                            </li>
                            <?php
                            $duration = $duration+200;
                        }
                    ?>
                
                </ul>
            </div>
        </div>
    </div>
</footer>