<?php

function vc_enqueue_editor_styles() {
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor.css');
}

add_action('after_setup_theme', 'vc_enqueue_editor_styles');