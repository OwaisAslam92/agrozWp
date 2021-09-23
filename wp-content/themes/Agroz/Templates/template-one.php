<?php

/**
* Template Name: Template One
*/
get_header();
?>
<main>
<?php 
    get_template_part('template-parts/template-one/main-banner'); 
    get_template_part('template-parts/template-one/section-one'); 
    get_template_part('template-parts/template-one/section-two'); 
    get_template_part('template-parts/template-one/section-three'); 
    get_template_part('template-parts/template-one/section-four'); 
    get_template_part('template-parts/template-one/section-five'); 
    get_template_part('template-parts/template-one/section-six'); 
?>
</main>
<?php
get_footer();