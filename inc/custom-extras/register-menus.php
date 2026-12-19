<?php

function velocity_register_menus()
{
    register_nav_menus(
        array(
            'primary' => __('Primary Menu', 'velocity'),
        )
    );
}
add_action('after_setup_theme', 'velocity_register_menus');
