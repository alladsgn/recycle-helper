<?php
/**
 * Recycle Helper — functions.php
 *
 * Этот файл нарочно короткий: вся логика разложена по inc/,
 * чтобы не получить один файл на 2000 строк через полгода.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Прямой доступ к файлу запрещён.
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

// acf-fields.php подключим отдельно, когда установите плагин Advanced Custom Fields —
// без него функции ACF (acf_add_local_field_group и т.д.) вызовут фатальную ошибку.
if ( function_exists( 'acf_add_local_field_group' ) ) {
	require_once RH_THEME_DIR . '/inc/acf-fields.php';
}
