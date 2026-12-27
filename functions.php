<?php
/**
 * Recycle Helper — functions.php
 *
 * This file is short on purpose: all logic is split into inc/,
 * so no single file grows to thousands of lines.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'RH_THEME_DIR', get_template_directory() );
define( 'RH_THEME_URI', get_template_directory_uri() );

require_once RH_THEME_DIR . '/inc/setup.php';
require_once RH_THEME_DIR . '/inc/i18n.php';
require_once RH_THEME_DIR . '/inc/region.php';
require_once RH_THEME_DIR . '/inc/jurisdiction.php';
require_once RH_THEME_DIR . '/inc/consent.php';
require_once RH_THEME_DIR . '/inc/cpt-material.php';
require_once RH_THEME_DIR . '/inc/cpt-search-result.php';
require_once RH_THEME_DIR . '/inc/cpt-local-rule-set.php';
require_once RH_THEME_DIR . '/inc/cpt-point.php';
require_once RH_THEME_DIR . '/inc/action-options.php';
require_once RH_THEME_DIR . '/inc/cpt-item.php';
require_once RH_THEME_DIR . '/inc/points-import.php';
require_once RH_THEME_DIR . '/inc/rest-search.php';
require_once RH_THEME_DIR . '/inc/ai-result-cache.php';
require_once RH_THEME_DIR . '/inc/rest-points.php';

// acf-fields.php is loaded only when the Advanced Custom Fields plugin is active:
// without it, ACF functions (acf_add_local_field_group and others) would cause a fatal error.
if ( function_exists( 'acf_add_local_field_group' ) ) {
	require_once RH_THEME_DIR . '/inc/acf-fields.php';
}
