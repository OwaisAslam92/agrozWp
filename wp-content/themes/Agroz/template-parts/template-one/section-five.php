<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
<section class="section where-to-buy pale-milky">
    <div class="container">
        <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
            <h2><?php echo $pageFieldsData['fg2_heading']; ?></h2>
        </div>
        <div class="where-to-buy-wrapper">
            <?php foreach ($pageFieldsData['fg2_stores'] as $stores) {
              ?>
              <div class="where-buy-card">
                  <div class="where-by-img" data-aos="fade-left" data-aos-duration="600">
                      <a href="<?php echo $stores['fg2_store_link']; ?>" target="_blank">
                          <img src="<?php echo $stores['fg2_store_logo']; ?>" alt="">
                      </a>
                  </div>
                  <div class="where-buy-cta" data-aos="fade-up" data-aos-duration="800">
                      <a href="<?php echo $stores['fg2_store_link']; ?>" class="button curve-btn" target="_blank">
                          Visit Our Store
                      </a>
                  </div>
              </div>
              <?php
            }?>
        </div>
    </div>
</section>