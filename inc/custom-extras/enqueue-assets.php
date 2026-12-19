<?php

// css
function velocity_enqueue_global_styles()
{
	$relative_path = '/assets/css/global.css';

	wp_enqueue_style(
		'velocity-global',
		get_stylesheet_directory_uri() . $relative_path,
		array(),
		filemtime(get_stylesheet_directory() . $relative_path)
	);
}
add_action('enqueue_block_assets', 'velocity_enqueue_global_styles');

// js
function velocity_enqueue_global_scripts()
{
	$global_path = '/assets/js/global.js';
	$header_path = '/assets/js/header.js';

	$script_args = array(
		'strategy'  => 'defer',
		'in_footer' => true,
	);

	wp_enqueue_script(
		'velocity-global',
		get_stylesheet_directory_uri() . $global_path,
		array(),
		filemtime(get_stylesheet_directory() . $global_path),
		$script_args
	);

	wp_enqueue_script(
		'velocity-header',
		get_stylesheet_directory_uri() . $header_path,
		array('velocity-global'),
		filemtime(get_stylesheet_directory() . $header_path),
		$script_args
	);
}
add_action('wp_enqueue_scripts', 'velocity_enqueue_global_scripts');
