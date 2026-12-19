<?php

function velocity_enqueue_styles() {
    wp_enqueue_style(
        'velocity-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );
}

add_action( 'wp_enqueue_scripts', 'velocity_enqueue_styles' );

function velocity_add_editor_styles() {
    add_theme_support( 'editor-styles' );
    add_editor_style( 'style.css' );
}

add_action( 'after_setup_theme', 'velocity_add_editor_styles' );