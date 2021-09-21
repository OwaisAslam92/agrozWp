<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>
<section class="section farm-refined">
    <div class="sec-head lineHead">
        <small class="headline aos-init aos-animate" data-aos="fade-up" data-aos-duration="500"><?php echo $pageFieldsData['sec_one_heading']; ?> </small>
        <h2 data-aos="fade-up" data-aos-duration="1500" class="aos-init aos-animate"><?php echo $pageFieldsData['sec_one_sub_heading']; ?></i></h2>
    </div>
    <div class="container">
        <div class="farm-refined-wrapper">
            <div class="farm-refine-list">
                <?php
                $sectionOneHtml = '';
                $classes = '';
                    foreach ($pageFieldsData['sec_one_widget'] as $index => $sectionOneWidget) {
                        if($index == 0){
                            $classes = 'aos-init aos-animate';
                        }
                        $sectionOneHtml .= '<div class="farm-refine-item">
                                                <div class="farm-refined-img '.$classes.'" data-aos="fade-left" data-aos-duration="1000">
                                                    <img src="'.$sectionOneWidget['sec_one_image'].'" alt="">
                                                </div>
                                                <h3 class="farm-refined-head aos-init" data-aos="fade-up" data-aos-duration="1200">
                                                '.$sectionOneWidget['sec_one_image_heading'].'
                                                    <span>'.$sectionOneWidget['sec_one_image_description'].'</span>
                                                </h3>
                                            </div>';
                    }
                    echo $sectionOneHtml;
                ?>
            </div>
        </div>
    </div>
</section>