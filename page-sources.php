<?php
/**
 * Virtual page: /sources/.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sources_lang = rh_normalize_map_language( get_query_var( 'lang' ) );
$texts        = rh_get_sources_page_texts( $sources_lang );
$vasa_date    = trim( (string) get_option( 'rh_points_last_import_date', '' ) );
$vasa_date    = $vasa_date ? gmdate( 'Y-m-d', strtotime( $vasa_date ) ) : $texts['no_import_date'];
$textile_date = trim( (string) get_option( 'rh_vilnius_gis_textile_last_import_date', '' ) );
$textile_date = $textile_date ? gmdate( 'Y-m-d', strtotime( $textile_date ) ) : '';
$dekui_date   = trim( (string) get_option( 'rh_vilnius_gis_dekui_data_retrieved_date', '' ) );
$dekui_date   = $dekui_date ? gmdate( 'Y-m-d', strtotime( $dekui_date ) ) : '';
$bulky_date   = trim( (string) get_option( 'rh_vilnius_gis_bulky_last_import_date', '' ) );
$bulky_date   = $bulky_date ? gmdate( 'Y-m-d', strtotime( $bulky_date ) ) : '';
$atvr_dates = array_filter(
	array(
		trim( (string) get_option( 'rh_atvr_vaatc_green_last_import_date', '' ) ),
		trim( (string) get_option( 'rh_atvr_vaatc_electronics_last_import_date', '' ) ),
		trim( (string) get_option( 'rh_atvr_vaatc_batteries_last_import_date', '' ) ),
	)
);
$atvr_green_date = $atvr_dates ? gmdate( 'Y-m-d', max( array_map( 'strtotime', $atvr_dates ) ) ) : '';

$vasa_url        = 'https://data.gov.lt/datasets/3897/';
$vilnius_gis_url = 'https://gis.vplanas.lt/arcgis/rest/services/Interaktyvus_zemelapis2/Miesto_tvarkymas_VMSA/MapServer/122';
$dekui_url       = 'https://gis.vplanas.lt/arcgis/rest/services/Interaktyvus_zemelapis2/Miesto_tvarkymas_VMSA/MapServer/88';
$dekui_current_url = 'https://www.stoteledekui.lt/stoteliu-zemelapis/';
$bulky_url       = 'https://gis.vplanas.lt/arcgis/rest/services/Interaktyvus_zemelapis2/Miesto_tvarkymas_VMSA/MapServer/74';
$atvr_green_url  = 'https://data.gov.lt/datasets/3840/';
$license_url     = 'https://creativecommons.org/licenses/by/4.0/';

get_header();
?>

<nav class="rh-breadcrumbs" aria-label="<?php echo esc_attr( $texts['breadcrumbs_label'] ); ?>">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php echo esc_html( $texts['home'] ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php echo esc_html( $texts['title'] ); ?></span>
</nav>

<header class="rh-page__hero">
	<h1><?php echo esc_html( $texts['title'] ); ?></h1>
	<p><?php echo esc_html( $texts['subtitle'] ); ?></p>
</header>

<main class="rh-sources-page">
	<section>
		<h2><?php echo esc_html( $texts['map_heading'] ); ?></h2>
		<p><?php echo esc_html( $texts['map_intro'] ); ?></p>
	</section>

	<section>
		<h2><?php echo esc_html( $texts['datasets_heading'] ); ?></h2>
		<ul>
			<li>
				<a href="<?php echo esc_url( $vasa_url ); ?>" rel="nofollow noopener noreferrer" target="_blank"><?php echo esc_html( $texts['vasa_title'] ); ?></a>
				<p><?php echo esc_html( $texts['vasa_description'] ); ?></p>
			</li>
			<li>
				<a href="<?php echo esc_url( $vilnius_gis_url ); ?>" rel="nofollow noopener noreferrer" target="_blank"><?php echo esc_html( $texts['vilnius_gis_title'] ); ?></a>
				<p><?php echo esc_html( $texts['vilnius_gis_description'] ); ?></p>
			</li>
			<li>
				<a href="<?php echo esc_url( $dekui_url ); ?>" rel="nofollow noopener noreferrer" target="_blank"><?php echo esc_html( $texts['dekui_title'] ); ?></a>
				<br>
				<a href="<?php echo esc_url( $dekui_current_url ); ?>" rel="nofollow noopener noreferrer" target="_blank"><?php echo esc_html( $texts['dekui_station_map'] ); ?></a>
				<p><?php echo esc_html( $texts['dekui_description'] ); ?></p>
			</li>
			<li>
				<a href="<?php echo esc_url( $bulky_url ); ?>" rel="nofollow noopener noreferrer" target="_blank"><?php echo esc_html( $texts['bulky_title'] ); ?></a>
				<p><?php echo esc_html( $texts['bulky_description'] ); ?></p>
			</li>
			<li>
				<a href="<?php echo esc_url( $atvr_green_url ); ?>" rel="nofollow noopener noreferrer" target="_blank"><?php echo esc_html( $texts['atvr_green_title'] ); ?></a>
				<p><?php echo esc_html( $texts['atvr_green_description'] ); ?></p>
			</li>
		</ul>
	</section>

	<section>
		<h2><?php echo esc_html( $texts['license_heading'] ); ?></h2>
		<p>
			<?php echo esc_html( $texts['license_intro_before'] ); ?>
			<a href="<?php echo esc_url( $license_url ); ?>" rel="nofollow noopener noreferrer" target="_blank">Creative Commons Attribution 4.0 International (CC BY 4.0)</a><?php echo esc_html( ltrim( $texts['license_intro_after'] ) ); ?>
		</p>
		<p><?php echo esc_html( $texts['license_scope'] ); ?></p>
		<p><?php echo esc_html( $texts['endorsement_disclaimer'] ); ?></p>
	</section>

	<section>
		<h2><?php echo esc_html( $texts['adaptation_heading'] ); ?></h2>
		<p><?php echo esc_html( $texts['adaptation_intro'] ); ?></p>
		<p><?php echo esc_html( $texts['adaptation_vasa'] ); ?></p>
		<p><?php echo esc_html( $texts['adaptation_textile'] ); ?></p>
		<p><?php echo esc_html( $texts['adaptation_dekui'] ); ?></p>
		<p><?php echo esc_html( $texts['adaptation_bulky'] ); ?></p>
		<p><?php echo esc_html( $texts['adaptation_green'] ); ?></p>
		<p><?php echo esc_html( $texts['adaptation_categories'] ); ?></p>
	</section>

	<section>
		<h2><?php echo esc_html( $texts['updates_heading'] ); ?></h2>
		<p><?php echo esc_html( sprintf( $texts['vasa_update'], $vasa_date ) ); ?></p>
		<p>
			<?php
			echo esc_html(
				$textile_date
					? sprintf( $texts['textile_update'], $textile_date )
					: $texts['textile_update_pending']
			);
			?>
		</p>
		<p>
			<?php
			echo esc_html(
				$dekui_date
					? sprintf( $texts['dekui_update'], $dekui_date )
					: $texts['dekui_update_pending']
			);
			?>
		</p>
		<p>
			<?php
			echo esc_html(
				$bulky_date
					? sprintf( $texts['bulky_update'], $bulky_date )
					: $texts['bulky_update_pending']
			);
			?>
		</p>
		<p>
			<?php
			echo esc_html(
				$atvr_green_date
					? sprintf( $texts['atvr_green_update'], $atvr_green_date )
					: $texts['atvr_green_update_pending']
			);
			?>
		</p>
	</section>
</main>

<?php
get_footer();
