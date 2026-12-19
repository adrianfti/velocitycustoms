<?php

$custom_extras_folder = get_template_directory() . '/inc/custom-extras/';

foreach (glob($custom_extras_folder . '*.php') ?: array() as $file) {
	require_once $file;
}


