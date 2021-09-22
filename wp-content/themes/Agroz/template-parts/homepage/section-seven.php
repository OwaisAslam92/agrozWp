<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
  
  <section class="section heath-happiness-sec">
            <div class="container pr-0">
                <div class="twocol-row">
                    <div class="col-40">
                        <div class="health-wrapper">
                            <div class="sec-head" data-aos="fade-up" data-aos-duration="500">
                                <?php echo $pageFieldsData['sec_seven_text']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-60">
                        <div class="smile-map-image" data-aos="fade-left" data-aos-duration="800">
                            <img src="<?php echo $pageFieldsData['sec_seven_image']; ?>" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>