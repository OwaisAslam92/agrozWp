<?php
global $post;
$pageFieldsData = get_fields($post->ID);
// print_r($pageFieldsData);
?>

<section class="section banner-sec hero-section">
            <div class="banner-img">
                <img src="<?php echo $pageFieldsData['banner_image']; ?>" alt="">
            </div>
            <div class="banner-caption">
                      
                <?php 
                    $bannerHtml ='<h1 data-aos="zoom-out" data-aos-duration="900">
                    <span class="banner-headline" data-aos="fade-up" data-aos-duration="1000">';
                    if(!empty($pageFieldsData['headline'])):
                        $bannerHtml .=  $pageFieldsData['headline'];
                    endif;
                    $bannerHtml .='</span>';
                    if(!empty($pageFieldsData['heading'])): 
                        $bannerHtml .= $pageFieldsData['heading']; 
                    endif;
                    if(!empty($pageFieldsData['foreline'])):
                        $bannerHtml .='<span class="banner-foreline" data-aos="fade-up" data-aos-duration="1500">'.$pageFieldsData['foreline'].'</span>';
                    endif;
                    $bannerHtml .='</h1>';
                    echo $bannerHtml;
                ?>
            </div>
            <?php
            if(!empty($pageFieldsData['sponsors'])):
                $sponsorHtml = '<ul class="banner-sponser-list" data-aos="fade-up" data-aos-duration="1800">';
                foreach($pageFieldsData['sponsors'] as $sponsors):
                    if($sponsors['logo']):
                        $sponsorHtml .= '<li class="banner-sponser-item">
                                            <div class="'.$sponsors['logo_class'].'">
                                                <img src="'.$sponsors['logo'].'" width="'.$sponsors['logo_width'].'" height="'.$sponsors['logo_height'].'" alt="">
                                            </div>
                                        </li>';
                    endif;
                endforeach;
                
                
                $sponsorHtml .= '</ul>';
            echo $sponsorHtml;
            endif;
            ?>
            <div class="wave">
            </div>
        </section>