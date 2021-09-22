<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
  

  <section class="section products-section">
            <div class="container">
                <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                    <h2><?php echo $pageFieldsData['sec_five_heading']; ?></h2>
                </div>
                <div class="product-wrapper">
                    <ul class="product-list">
                        <?php foreach ($pageFieldsData['sec_five_products'] as $products) {
                            ?>
                            <li class="products-item">
                            <a href="<?php echo $products['sec_five_product_link']; ?>" class="product-cta">
                                <div class="product-card">
                                    <div class="product-title" data-aos="fade-up" data-aos-duration="800">
                                        <p><?php echo $products['sec_five_product_title']; ?></p>
                                    </div>
                                    <div class="product-img" data-aos="fade-left" data-aos-duration="1000">
                                        <img src="<?php echo $products['sec_five_product_image']; ?>" alt="">
                                    </div>
                                </div>
                            </a>
                        </li>
                            <?php
                        }?>
                        
                    </ul>
                </div>
            </div>
        </section>