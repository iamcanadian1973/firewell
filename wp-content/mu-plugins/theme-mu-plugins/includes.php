<?php

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Required Libraries
 */
require_once WPMU_PLUGIN_DIR . '/cpt-core/CPT_Core.php';
require_once WPMU_PLUGIN_DIR . '/taxonomy-core/Taxonomy_Core.php';

/**
 * Required Functions
 */
foreach(glob( WPMU_PLUGIN_DIR . '/theme-functions/*.php') as $file) {
	include_once $file;
}