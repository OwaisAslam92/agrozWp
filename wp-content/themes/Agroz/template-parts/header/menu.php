<?php
    $menu_name = 'primary';
    $locations = get_nav_menu_locations();
    $menu = wp_get_nav_menu_object( $locations[ $menu_name ] );
    $menuitems = wp_get_nav_menu_items( $menu->term_id, array( 'order' => 'DESC' ) );
?>
<nav class="navigation">
    <div class="navigation-wrapper">
        <ul class="nav-list">
            <?php 
                $menuHtml = '';
                foreach ($menuitems as $menu) {
                    $menuHtml.='<li class="nav-item"><a href="'.$menu->url.'" class="'.implode(' ',$menu->classes).'" '.$menu->attr_title.'>'.$menu->title.'</a></li>';
                }
                echo $menuHtml;
            ?>
        </ul>
    </div>
</nav>