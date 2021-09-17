<?php
$optionFields = get_fields('option');
?>
<header id="header" class="header aos-init aos-animate" data-aos="fade-down" data-aos-duration="1000">
    <div class="header__wrapper">
        <div class="header__left">
            <div class="toogle-wrap">
                <div class="toggle-menu"><a href="javascript:"><span></span><span></span><span></span><span></span></a>
                </div>
            </div>
            <a href="/">
                <div class="brand-logo">
                    <img src="<?php echo $optionFields['site_logo']; ?>" alt="brand-logo" id="brand-logo">
                </div>
            </a>
        </div>
        <div class="header__right aos-init aos-animate" data-aos="fade-left" data-aos-duration="1000">
            <?php 
                foreach ($optionFields['cta_buttons'] as $ctaButtons) {
                    if($ctaButtons['cta_button_text']):
                ?>
                    <a href="<?php echo $ctaButtons['cta_button_link']; ?>" class="button curve-btn" target="<?php echo $ctaButtons['anchor_target']; ?>">
                    <?php echo $ctaButtons['cta_button_text']; ?>
                    </a>
                <?php 
                endif;    
            }
            ?>
        </div>
    </div>
    <?php get_template_part( 'template-parts/header/menu' ); ?>
</header>