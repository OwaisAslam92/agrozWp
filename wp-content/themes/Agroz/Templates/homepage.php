<?php

/**
* Template Name: Homepage
*/
get_header();
?>
<main>
<?php 
    get_template_part('template-parts/homepage/main-banner'); 
    get_template_part('template-parts/homepage/section-one'); 
    get_template_part('template-parts/homepage/section-two'); 
    get_template_part('template-parts/homepage/section-three'); 
    get_template_part('template-parts/homepage/section-four'); 
?>
</main>
<?php
get_footer();