<?php
    $menu_name = 'footer';
    $locations = get_nav_menu_locations();
    $menu = wp_get_nav_menu_object( $locations[ $menu_name ] );
    $menuitems = wp_get_nav_menu_items( $menu->term_id, array( 'order' => 'DESC' ) );
?>

<ul class="footer-links">
<?php           
                $menuHtml = ''; $duration = 600;
                foreach ($menuitems as $menu) {
                    $menuHtml .='<li class="footer-item" data-aos="fade-up" data-aos-duration="'.$duration.'" >
                                    <a href="'.$menu->url.'" class="'.implode(' ',$menu->classes).'" '.$menu->attr_title.'>'.$menu->title.'</a>
                                </li>';
                                $duration = $duration+200;
                   }
                echo $menuHtml;
            ?>
            </ul>