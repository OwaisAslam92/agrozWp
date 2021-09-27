<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
<section class="section inner-banner-section">
            <div class="contact-banner-img">
                <img src="<?php echo $pageFieldsData['banner_image']; ?>" alt="">
            </div>
        </section>