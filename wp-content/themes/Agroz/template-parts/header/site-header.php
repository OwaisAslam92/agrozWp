<header id="header" class="header aos-init aos-animate" data-aos="fade-down" data-aos-duration="1000">
    <div class="header__wrapper">
        <div class="header__left">
            <div class="toogle-wrap">
                <div class="toggle-menu"><a href="javascript:"><span></span><span></span><span></span><span></span></a>
                </div>
            </div>
            <a href="/">
                <div class="brand-logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/logo/brand-logo.svg" alt="brand-logo" id="brand-logo">
                </div>
            </a>
        </div>
        <div class="header__right aos-init aos-animate" data-aos="fade-left" data-aos-duration="1000">
            <a href="" class="button curve-btn">
                Visit Our Farm
            </a>
        </div>
    </div>
    <?php get_template_part( 'template-parts/header/menu' ); ?>
</header>