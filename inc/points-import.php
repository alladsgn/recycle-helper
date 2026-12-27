<?php
/**
 * Conservative PHP-only import of collection point drafts.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rh_points_import_sources() {
	return array(
		'vasa' => array(
			'label' => 'VASA',
			'url'   => 'https://data.gov.lt/datasets/3897/versions/1122/dynamic-resource/IsvezimoTvarkarastis/csv/download/',
		),
		'atvr' => array(
			'label' => 'ATVR / GPAIS',
			'url'   => 'https://data.gov.lt/datasets/3840/versions/54/dynamic-resource/PatvirtintaAtlieka/csv/download/',
		),
	);
}

function rh_points_import_menu() {
	add_submenu_page(
		'edit.php?post_type=rh_point',
		__( 'Import points', 'recycle-helper' ),
		__( 'Import points', 'recycle-helper' ),
		'edit_posts',
		'rh-points-import',
		'rh_points_import_page'
	);
}
add_action( 'admin_menu', 'rh_points_import_menu' );

function rh_points_import_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$sources = rh_points_import_sources();
	$result  = get_transient( 'rh_points_import_result_' . get_current_user_id() );
	$job     = rh_get_vasa_import_job();
	$textile_preflight = rh_read_vilnius_gis_textile_source();
	$dekui_preflight   = rh_read_vilnius_gis_dekui_source();
	$bulky_preflight   = rh_read_vilnius_gis_bulky_source();
	$green_preflight   = rh_read_atvr_vaatc_green_snapshot();
	$electronics_preflight = rh_read_atvr_vaatc_electronics_snapshot();
	$lamps_preflight = rh_read_atvr_vaatc_lamps_snapshot();
	$batteries_preflight = rh_read_atvr_vaatc_batteries_snapshot();
	$hazardous_preflight = rh_read_atvr_vaatc_hazardous_snapshot();
	$tires_preflight = rh_read_atvr_vaatc_tires_snapshot();
	$construction_preflight = rh_read_atvr_vaatc_construction_snapshot();
	$cooking_oil_preflight = rh_read_atvr_vaatc_cooking_oil_snapshot();
	$paper_preflight = rh_read_atvr_vaatc_paper_snapshot();
	delete_transient( 'rh_points_import_result_' . get_current_user_id() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Import collection points', 'recycle-helper' ); ?></h1>
		<p><?php esc_html_e( 'VASA is imported in separate batches. Vilnius GIS textile is imported from a local GeoJSON file and published right away, because it is an official layer with exact addresses and coordinates.', 'recycle-helper' ); ?></p>
		<p><?php esc_html_e( 'CSV sources are downloaded in full. If VASA or ATVR return 404 again, first check the current dataset version numbers on data.gov.lt.', 'recycle-helper' ); ?></p>

		<?php if ( is_array( $result ) ) : ?>
			<div class="notice notice-<?php echo empty( $result['errors'] ) ? 'success' : 'warning'; ?> is-dismissible">
				<p><?php echo esc_html( $result['message'] ); ?></p>
				<?php if ( ! empty( $result['errors'] ) ) : ?>
					<ul>
						<?php foreach ( $result['errors'] as $error ) : ?>
							<li><?php echo esc_html( $error ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="rh_import_points">
			<?php wp_nonce_field( 'rh_import_points' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Source', 'recycle-helper' ); ?></th>
					<td>
						<select name="source">
							<option value="all"><?php esc_html_e( 'VASA + ATVR', 'recycle-helper' ); ?></option>
							<?php foreach ( $sources as $key => $source ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $source['label'] ); ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Site batch size', 'recycle-helper' ); ?></th>
					<td><input type="number" name="limit" min="25" max="250" value="100"></td>
				</tr>
			</table>
			<?php submit_button( __( 'Create drafts for checking', 'recycle-helper' ) ); ?>
		</form>
		<div id="rh-vasa-import" class="card" style="max-width: 760px;">
			<h2>VASA batch import</h2>
			<p>
				<button type="button" class="button button-primary" data-rh-vasa-action="start"><?php esc_html_e( 'Start import', 'recycle-helper' ); ?></button>
				<button type="button" class="button" data-rh-vasa-action="run"><?php esc_html_e( 'Continue', 'recycle-helper' ); ?></button>
				<button type="button" class="button" data-rh-vasa-action="cancel"><?php esc_html_e( 'Cancel', 'recycle-helper' ); ?></button>
				<button type="button" class="button" data-rh-vasa-action="delete"><?php esc_html_e( 'Delete finished job', 'recycle-helper' ); ?></button>
			</p>
			<pre id="rh-vasa-import-status" style="white-space: pre-wrap;"><?php echo esc_html( rh_format_vasa_import_job_status( $job ) ); ?></pre>
		</div>
		<script>
		(function () {
			var batchInput = document.querySelector('input[name="limit"]');
			var box = document.getElementById('rh-vasa-import');
			if (!box) return;
			var status = document.getElementById('rh-vasa-import-status');
			var nonce = <?php echo wp_json_encode( wp_create_nonce( 'rh_vasa_import_job' ) ); ?>;
			var buttons = Array.prototype.slice.call(box.querySelectorAll('button'));
			function setDisabled(disabled) {
				buttons.forEach(function (button) { button.disabled = disabled; });
			}
			function request(action) {
				var body = new window.FormData();
				body.append('action', 'rh_vasa_import_job');
				body.append('job_action', action);
				body.append('nonce', nonce);
				body.append('batch_size', batchInput ? batchInput.value : '100');
				setDisabled(true);
				status.textContent = 'Working...';
				window.fetch(ajaxurl, { method: 'POST', credentials: 'same-origin', body: body })
					.then(function (response) { return response.json(); })
					.then(function (json) {
						if (!json || !json.success) {
							status.textContent = json && json.data && json.data.message ? json.data.message : 'Request failed.';
							return;
						}
						status.textContent = json.data.status_text || '';
					})
					.catch(function (error) {
						status.textContent = error.message || String(error);
					})
					.finally(function () {
						setDisabled(false);
					});
			}
			box.addEventListener('click', function (event) {
				var button = event.target.closest('[data-rh-vasa-action]');
				if (button) request(button.getAttribute('data-rh-vasa-action'));
			});
		}());
		</script>
		<div class="card" style="max-width: 760px;">
			<h2>Vilnius GIS — текстильные контейнеры</h2>
			<?php if ( is_wp_error( $textile_preflight ) ) : ?>
				<p><?php echo esc_html( $textile_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Локальный файл: %s', ! empty( $textile_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Features: %d', (int) $textile_preflight['features'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Физических точек после группировки: %d', (int) $textile_preflight['groups'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $textile_preflight['file_mtime_label'] ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_vilnius_gis_textile">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_vilnius_gis_textile' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_vilnius_gis_textile">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_vilnius_gis_textile' ); ?>
				<?php submit_button( 'Импортировать / обновить текстиль', 'primary', 'submit', false ); ?>
			</form>
		</div>
		<div class="card" style="max-width: 760px;">
			<h2>Vilnius GIS — Dėk-ui</h2>
			<?php if ( is_wp_error( $dekui_preflight ) ) : ?>
				<p><?php echo esc_html( $dekui_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Локальный файл: %s', ! empty( $dekui_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Features: %d', (int) $dekui_preflight['features'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid geometry: %d', (int) $dekui_preflight['valid_geometry'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Физических точек: %d', (int) $dekui_preflight['points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $dekui_preflight['file_mtime_label'] ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_vilnius_gis_dekui">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_vilnius_gis_dekui' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_vilnius_gis_dekui">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_vilnius_gis_dekui' ); ?>
				<?php submit_button( 'Импортировать / обновить Dėk-ui', 'primary', 'submit', false ); ?>
			</form>
		</div>
		<div class="card" style="max-width: 760px;">
			<h2>Vilnius GIS — Didelių gabaritų</h2>
			<?php if ( is_wp_error( $bulky_preflight ) ) : ?>
				<p><?php echo esc_html( $bulky_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<?php $bulky_plan = rh_dry_run_vilnius_gis_bulky_point_plan( $bulky_preflight['points_data'] ); ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Локальный файл: %s', ! empty( $bulky_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Features: %d', (int) $bulky_preflight['features'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid polygons: %d', (int) $bulky_preflight['valid_polygons'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Invalid polygons: %d', (int) $bulky_preflight['invalid_polygons'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid representative points: %d', (int) $bulky_preflight['valid_representative_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Existing source records: %d', (int) $bulky_plan['existing_source_records'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Cross-layer physical matches: %d', (int) $bulky_plan['physical_matches'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'New physical points: %d', (int) $bulky_plan['new_physical_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Missing from current source: %d', count( array_diff_key( rh_get_vilnius_gis_layer_existing_ref_keys( rh_vilnius_gis_bulky_layer_id() ), array_fill_keys( array_map( 'rh_point_source_ref_key_from_ref', array_column( $bulky_preflight['points_data'], 'source_ref' ) ), true ) ) ) ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Errors: %d', count( $bulky_preflight['errors'] ) ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $bulky_preflight['file_mtime_label'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Последний успешный импорт: %s', get_option( 'rh_vilnius_gis_bulky_last_import_date', '—' ) ?: '—' ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_vilnius_gis_bulky">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_vilnius_gis_bulky' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_vilnius_gis_bulky">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_vilnius_gis_bulky' ); ?>
				<?php submit_button( 'Импортировать / обновить Didelių gabaritų', 'primary', 'submit', false ); ?>
			</form>
		</div>
		<div class="card" style="max-width: 760px;">
			<h2>ATVR / VAATC — зелёные отходы</h2>
			<?php if ( is_wp_error( $green_preflight ) ) : ?>
				<p><?php echo esc_html( $green_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Snapshot: %s', ! empty( $green_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Records: %d', (int) $green_preflight['records'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid: %d', (int) $green_preflight['valid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Invalid: %d', (int) $green_preflight['invalid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $green_preflight['file_mtime_label'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Последний успешный импорт: %s', get_option( 'rh_atvr_vaatc_green_last_import_date', '—' ) ?: '—' ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_green">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_green' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_green">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_green' ); ?>
				<?php submit_button( 'Import / update GREEN', 'primary', 'submit', false ); ?>
			</form>
		</div>
		<div class="card" style="max-width: 760px;">
			<h2>ATVR / VAATC — электроника</h2>
			<?php if ( is_wp_error( $electronics_preflight ) ) : ?>
				<p><?php echo esc_html( $electronics_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Snapshot: %s', ! empty( $electronics_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Records: %d', (int) $electronics_preflight['records'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Whitelisted PUBLIC DGAS: %d', (int) $electronics_preflight['whitelisted_public_dgas'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid: %d', (int) $electronics_preflight['valid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Invalid: %d', (int) $electronics_preflight['invalid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Matched existing points: %d', (int) $electronics_preflight['matched_existing_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'New physical points: %d', (int) $electronics_preflight['new_physical_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Skipped not-whitelisted: %d', (int) $electronics_preflight['skipped_not_whitelisted'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $electronics_preflight['file_mtime_label'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Последний успешный импорт: %s', get_option( 'rh_atvr_vaatc_electronics_last_import_date', '—' ) ?: '—' ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_electronics">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_electronics' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_electronics">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_electronics' ); ?>
				<?php submit_button( 'Import / update ELECTRONICS', 'primary', 'submit', false ); ?>
			</form>
		</div>
		<div class="card" style="max-width: 760px;">
			<h2>ATVR / VAATC — лампы</h2>
			<?php if ( is_wp_error( $lamps_preflight ) ) : ?>
				<p><?php echo esc_html( $lamps_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Source CSV: %s', ! empty( $lamps_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Records: %d', (int) $lamps_preflight['records'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Whitelisted PUBLIC DGAS: %d', (int) $lamps_preflight['whitelisted_public_dgas'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid: %d', (int) $lamps_preflight['valid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Invalid: %d', (int) $lamps_preflight['invalid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Matched existing points: %d', (int) $lamps_preflight['matched_existing_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'New physical points: %d', (int) $lamps_preflight['new_physical_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Skipped not-whitelisted: %d', (int) $lamps_preflight['skipped_not_whitelisted'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $lamps_preflight['file_mtime_label'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Последний успешный импорт: %s', get_option( 'rh_atvr_vaatc_lamps_last_import_date', '—' ) ?: '—' ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_lamps">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_lamps' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_lamps">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_lamps' ); ?>
				<?php submit_button( 'Import / update LAMPS', 'primary', 'submit', false ); ?>
			</form>
		</div>
		<div class="card" style="max-width: 760px;">
			<h2>ATVR / VAATC — батарейки и аккумуляторы</h2>
			<?php if ( is_wp_error( $batteries_preflight ) ) : ?>
				<p><?php echo esc_html( $batteries_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Snapshot: %s', ! empty( $batteries_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Records: %d', (int) $batteries_preflight['records'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Whitelisted PUBLIC DGAS: %d', (int) $batteries_preflight['whitelisted_public_dgas'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid: %d', (int) $batteries_preflight['valid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Invalid: %d', (int) $batteries_preflight['invalid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Matched existing points: %d', (int) $batteries_preflight['matched_existing_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'New physical points: %d', (int) $batteries_preflight['new_physical_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Skipped not-whitelisted: %d', (int) $batteries_preflight['skipped_not_whitelisted'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $batteries_preflight['file_mtime_label'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Последний успешный импорт: %s', get_option( 'rh_atvr_vaatc_batteries_last_import_date', '—' ) ?: '—' ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_batteries">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_batteries' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_batteries">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_batteries' ); ?>
				<?php submit_button( 'Import / update BATTERIES', 'primary', 'submit', false ); ?>
			</form>
		</div>
		<div class="card" style="max-width: 760px;">
			<h2>ATVR / VAATC — опасные отходы</h2>
			<?php if ( is_wp_error( $hazardous_preflight ) ) : ?>
				<p><?php echo esc_html( $hazardous_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Snapshot: %s', ! empty( $hazardous_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Records: %d', (int) $hazardous_preflight['records'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Whitelisted PUBLIC DGAS: %d', (int) $hazardous_preflight['whitelisted_public_dgas'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid: %d', (int) $hazardous_preflight['valid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Invalid: %d', (int) $hazardous_preflight['invalid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Matched existing points: %d', (int) $hazardous_preflight['matched_existing_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'New physical points: %d', (int) $hazardous_preflight['new_physical_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Skipped not-whitelisted: %d', (int) $hazardous_preflight['skipped_not_whitelisted'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Errors: %d', count( $hazardous_preflight['errors'] ) ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $hazardous_preflight['file_mtime_label'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Последний успешный импорт: %s', get_option( 'rh_atvr_vaatc_hazardous_last_import_date', '—' ) ?: '—' ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_hazardous">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_hazardous' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_hazardous">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_hazardous' ); ?>
				<?php submit_button( 'Import / update HAZARDOUS', 'primary', 'submit', false ); ?>
			</form>
		</div>
		<div class="card" style="max-width: 760px;">
			<h2>ATVR / VAATC — шины</h2>
			<?php if ( is_wp_error( $tires_preflight ) ) : ?>
				<p><?php echo esc_html( $tires_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Snapshot: %s', ! empty( $tires_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Records: %d', (int) $tires_preflight['records'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Whitelisted PUBLIC DGAS: %d', (int) $tires_preflight['whitelisted_public_dgas'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid: %d', (int) $tires_preflight['valid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Invalid: %d', (int) $tires_preflight['invalid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Matched existing points: %d', (int) $tires_preflight['matched_existing_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'New physical points: %d', (int) $tires_preflight['new_physical_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Skipped not-whitelisted: %d', (int) $tires_preflight['skipped_not_whitelisted'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Errors: %d', count( $tires_preflight['errors'] ) ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $tires_preflight['file_mtime_label'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Последний успешный импорт: %s', get_option( 'rh_atvr_vaatc_tires_last_import_date', '—' ) ?: '—' ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_tires">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_tires' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_tires">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_tires' ); ?>
				<?php submit_button( 'Import / update TIRES', 'primary', 'submit', false ); ?>
			</form>
		</div>
		<div class="card" style="max-width: 760px;">
			<h2>ATVR / VAATC — строительные отходы</h2>
			<?php if ( is_wp_error( $construction_preflight ) ) : ?>
				<p><?php echo esc_html( $construction_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Snapshot: %s', ! empty( $construction_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Records: %d', (int) $construction_preflight['records'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Whitelisted PUBLIC DGAS: %d', (int) $construction_preflight['whitelisted_public_dgas'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid: %d', (int) $construction_preflight['valid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Invalid: %d', (int) $construction_preflight['invalid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Matched existing points: %d', (int) $construction_preflight['matched_existing_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'New physical points: %d', (int) $construction_preflight['new_physical_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Skipped not-whitelisted: %d', (int) $construction_preflight['skipped_not_whitelisted'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Errors: %d', count( $construction_preflight['errors'] ) ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $construction_preflight['file_mtime_label'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Последний успешный импорт: %s', get_option( 'rh_atvr_vaatc_construction_last_import_date', '—' ) ?: '—' ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_construction">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_construction' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_construction">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_construction' ); ?>
				<?php submit_button( 'Import / update CONSTRUCTION', 'primary', 'submit', false ); ?>
			</form>
		</div>
		<div class="card" style="max-width: 760px;">
			<h2>ATVR / VAATC — пищевое масло</h2>
			<?php if ( is_wp_error( $cooking_oil_preflight ) ) : ?>
				<p><?php echo esc_html( $cooking_oil_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Snapshot: %s', ! empty( $cooking_oil_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Records: %d', (int) $cooking_oil_preflight['records'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Whitelisted PUBLIC DGAS: %d', (int) $cooking_oil_preflight['whitelisted_public_dgas'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid: %d', (int) $cooking_oil_preflight['valid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Invalid: %d', (int) $cooking_oil_preflight['invalid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Matched existing points: %d', (int) $cooking_oil_preflight['matched_existing_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'New physical points: %d', (int) $cooking_oil_preflight['new_physical_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Skipped not-whitelisted: %d', (int) $cooking_oil_preflight['skipped_not_whitelisted'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Errors: %d', count( $cooking_oil_preflight['errors'] ) ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $cooking_oil_preflight['file_mtime_label'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Последний успешный импорт: %s', get_option( 'rh_atvr_vaatc_cooking_oil_last_import_date', '—' ) ?: '—' ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_cooking_oil">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_cooking_oil' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_cooking_oil">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_cooking_oil' ); ?>
				<?php submit_button( 'Import / update COOKING_OIL', 'primary', 'submit', false ); ?>
			</form>
		</div>
		<div class="card" style="max-width: 760px;">
			<h2>ATVR / VAATC — бумага и картон</h2>
			<?php if ( is_wp_error( $paper_preflight ) ) : ?>
				<p><?php echo esc_html( $paper_preflight->get_error_message() ); ?></p>
			<?php else : ?>
				<ul>
					<li><?php echo esc_html( sprintf( 'Source CSV: %s', ! empty( $paper_preflight['file_exists'] ) ? 'найден' : 'не найден' ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Records: %d', (int) $paper_preflight['records'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Whitelisted PUBLIC DGAS: %d', (int) $paper_preflight['whitelisted_public_dgas'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Valid: %d', (int) $paper_preflight['valid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Invalid: %d', (int) $paper_preflight['invalid'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Matched existing points: %d', (int) $paper_preflight['matched_existing_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'New physical points: %d', (int) $paper_preflight['new_physical_points'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Skipped not-whitelisted: %d', (int) $paper_preflight['skipped_not_whitelisted'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Errors: %d', count( $paper_preflight['errors'] ) ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Дата изменения файла: %s', $paper_preflight['file_mtime_label'] ) ); ?></li>
					<li><?php echo esc_html( sprintf( 'Последний успешный импорт: %s', get_option( 'rh_atvr_vaatc_paper_last_import_date', '—' ) ?: '—' ) ); ?></li>
				</ul>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block; margin-right: 8px;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_paper">
				<input type="hidden" name="mode" value="dry_run">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_paper' ); ?>
				<?php submit_button( 'Dry-run', 'secondary', 'submit', false ); ?>
			</form>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
				<input type="hidden" name="action" value="rh_import_atvr_vaatc_paper">
				<input type="hidden" name="mode" value="import">
				<?php wp_nonce_field( 'rh_import_atvr_vaatc_paper' ); ?>
				<?php submit_button( 'Import / update PAPER', 'primary', 'submit', false ); ?>
			</form>
		</div>
	</div>
	<?php
}

function rh_handle_points_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_points' );

	$requested_source = sanitize_key( $_POST['source'] ?? 'all' );
	$limit            = max( 1, min( 5000, (int) ( $_POST['limit'] ?? 1000 ) ) );
	$sources          = rh_points_import_sources();
	$source_keys      = 'all' === $requested_source ? array_keys( $sources ) : array( $requested_source );
	$summary          = array(
		'created' => 0,
		'updated' => 0,
		'skipped' => 0,
		'published_skipped' => 0,
		'errors'  => array(),
	);

	foreach ( $source_keys as $source_key ) {
		if ( empty( $sources[ $source_key ] ) ) {
			$summary['errors'][] = sprintf( 'Неизвестный источник: %s.', $source_key );
			continue;
		}

		$result = rh_import_points_from_source( $source_key, $sources[ $source_key ]['url'], $limit );

		foreach ( array( 'created', 'updated', 'skipped', 'published_skipped' ) as $counter ) {
			$summary[ $counter ] += (int) ( $result[ $counter ] ?? 0 );
		}

		if ( ! empty( $result['errors'] ) ) {
			$summary['errors'] = array_merge( $summary['errors'], $result['errors'] );
		}
	}

	if ( $summary['created'] || $summary['updated'] ) {
		update_option( 'rh_points_last_import_date', current_time( 'Y-m-d' ) );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => sprintf(
				'Импорт завершён: создано черновиков %1$d, обновлено %2$d, пропущено %3$d.',
				$summary['created'],
				$summary['updated'],
				$summary['skipped']
			),
			'errors'  => array_slice( $summary['errors'], 0, 20 ),
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_points', 'rh_handle_points_import' );

function rh_handle_vilnius_gis_textile_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_vilnius_gis_textile' );

	$mode   = sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$dry_run = 'import' !== $mode;
	$result = rh_import_vilnius_gis_textile_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$errors  = array( $message );
	} else {
		$message = sprintf(
			'Vilnius GIS textile: features %1$d, физических точек %2$d, создано %3$d, обновлено %4$d, пропущено %5$d, ошибок %6$d.',
			(int) $result['features'],
			(int) $result['groups'],
			(int) $result['created'],
			(int) $result['updated'],
			(int) $result['skipped'],
			count( $result['errors'] )
		);
		$errors = array_slice( $result['errors'], 0, 20 );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => $message,
			'errors'  => $errors,
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_vilnius_gis_textile', 'rh_handle_vilnius_gis_textile_import' );

function rh_handle_vilnius_gis_dekui_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_vilnius_gis_dekui' );

	$mode    = sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$dry_run = 'import' !== $mode;
	$result  = rh_import_vilnius_gis_dekui_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$errors  = array( $message );
	} else {
		$message = sprintf(
			'Vilnius GIS Dėk-ui: features %1$d, валидных точек %2$d, создано %3$d, обновлено %4$d, пропущено %5$d, исчезло из текущего файла %6$d, ошибок %7$d.',
			(int) $result['features'],
			(int) $result['points'],
			(int) $result['created'],
			(int) $result['updated'],
			(int) $result['skipped'],
			(int) $result['missing_from_current_source'],
			count( $result['errors'] )
		);
		$errors = array_slice( array_merge( $result['errors'], $result['warnings'] ), 0, 20 );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => $message,
			'errors'  => $errors,
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_vilnius_gis_dekui', 'rh_handle_vilnius_gis_dekui_import' );

function rh_handle_vilnius_gis_bulky_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_vilnius_gis_bulky' );

	$mode    = sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$dry_run = 'import' !== $mode;
	$result  = rh_import_vilnius_gis_bulky_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$errors  = array( $message );
	} else {
		$message = sprintf(
			'Vilnius GIS Didelių gabaritų: features %1$d, валидных Polygon %2$d, representative points %3$d, cross-layer matches %4$d, новых физических точек %5$d, создано %6$d, дополнено %7$d, обновлено %8$d, исчезло из текущего файла %9$d, ошибок %10$d.',
			(int) $result['features'],
			(int) $result['valid_polygons'],
			(int) $result['valid_representative_points'],
			(int) $result['physical_matches'],
			(int) $result['new_physical_points'],
			(int) $result['created'],
			(int) $result['merged'],
			(int) $result['updated'],
			(int) $result['missing_from_current_source'],
			count( $result['errors'] )
		);
		$errors = array_slice( array_merge( $result['errors'], $result['warnings'] ), 0, 20 );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => $message,
			'errors'  => $errors,
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_vilnius_gis_bulky', 'rh_handle_vilnius_gis_bulky_import' );

function rh_handle_atvr_vaatc_green_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_atvr_vaatc_green' );

	$mode    = sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$dry_run = 'import' !== $mode;
	$result  = rh_import_atvr_vaatc_green_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$errors  = array( $message );
	} else {
		$message = sprintf(
			'ATVR / VAATC green: records %1$d, valid %2$d, created %3$d, merged %4$d, updated %5$d, missing from current source %6$d, errors %7$d.',
			(int) $result['records'],
			(int) $result['valid'],
			(int) $result['created'],
			(int) $result['merged'],
			(int) $result['updated'],
			(int) $result['missing_from_current_source'],
			count( $result['errors'] )
		);
		$errors = array_slice( array_merge( $result['errors'], $result['warnings'] ), 0, 20 );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => $message,
			'errors'  => $errors,
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_atvr_vaatc_green', 'rh_handle_atvr_vaatc_green_import' );

function rh_handle_atvr_vaatc_electronics_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_atvr_vaatc_electronics' );

	$mode    = sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$dry_run = 'import' !== $mode;
	$result  = rh_import_atvr_vaatc_electronics_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$errors  = array( $message );
	} else {
		$mode_label = $dry_run ? 'dry-run' : 'import';
		$message = sprintf(
			'ATVR / VAATC electronics %1$s: records %2$d, whitelisted PUBLIC DGAS %3$d, valid %4$d, matched existing %5$d, new physical points %6$d, enriched existing %7$d, new assignments %8$d, unchanged assignments %9$d, skipped not-whitelisted %10$d, source refs created %11$d, updated %12$d, unchanged %13$d, errors %14$d.',
			$mode_label,
			(int) $result['records'],
			(int) $result['whitelisted_public_dgas'],
			(int) $result['valid'],
			(int) $result['matched_existing_points'],
			(int) $result['new_physical_points'],
			(int) $result['enriched_existing'],
			(int) $result['new_assignments'],
			(int) $result['unchanged_assignments'],
			(int) $result['skipped_not_whitelisted'],
			(int) $result['source_refs_created'],
			(int) $result['source_refs_updated'],
			(int) $result['source_refs_unchanged'],
			count( $result['errors'] )
		);
		$errors = array_slice( array_merge( $result['errors'], $result['warnings'] ), 0, 20 );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => $message,
			'errors'  => $errors,
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_atvr_vaatc_electronics', 'rh_handle_atvr_vaatc_electronics_import' );

function rh_handle_atvr_vaatc_lamps_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_atvr_vaatc_lamps' );

	$mode    = sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$dry_run = 'import' !== $mode;
	$result  = rh_import_atvr_vaatc_lamps_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$errors  = array( $message );
	} else {
		$mode_label = $dry_run ? 'dry-run' : 'import';
		$message = sprintf(
			'ATVR / VAATC lamps %1$s: records %2$d, whitelisted PUBLIC DGAS %3$d, valid %4$d, matched existing %5$d, new physical points %6$d, enriched existing %7$d, new assignments %8$d, unchanged assignments %9$d, skipped not-whitelisted %10$d, source refs created %11$d, updated %12$d, unchanged %13$d, errors %14$d.',
			$mode_label,
			(int) $result['records'],
			(int) $result['whitelisted_public_dgas'],
			(int) $result['valid'],
			(int) $result['matched_existing_points'],
			(int) $result['new_physical_points'],
			(int) $result['enriched_existing'],
			(int) $result['new_assignments'],
			(int) $result['unchanged_assignments'],
			(int) $result['skipped_not_whitelisted'],
			(int) $result['source_refs_created'],
			(int) $result['source_refs_updated'],
			(int) $result['source_refs_unchanged'],
			count( $result['errors'] )
		);
		$errors = array_slice( array_merge( $result['errors'], $result['warnings'] ), 0, 20 );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => $message,
			'errors'  => $errors,
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_atvr_vaatc_lamps', 'rh_handle_atvr_vaatc_lamps_import' );

function rh_handle_atvr_vaatc_batteries_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_atvr_vaatc_batteries' );

	$mode    = sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$dry_run = 'import' !== $mode;
	$result  = rh_import_atvr_vaatc_batteries_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$errors  = array( $message );
	} else {
		$mode_label = $dry_run ? 'dry-run' : 'import';
		$message = sprintf(
			'ATVR / VAATC batteries %1$s: records %2$d, whitelisted PUBLIC DGAS %3$d, valid %4$d, matched existing %5$d, new physical points %6$d, enriched existing %7$d, new assignments %8$d, unchanged assignments %9$d, skipped not-whitelisted %10$d, source refs created %11$d, updated %12$d, unchanged %13$d, errors %14$d.',
			$mode_label,
			(int) $result['records'],
			(int) $result['whitelisted_public_dgas'],
			(int) $result['valid'],
			(int) $result['matched_existing_points'],
			(int) $result['new_physical_points'],
			(int) $result['enriched_existing'],
			(int) $result['new_assignments'],
			(int) $result['unchanged_assignments'],
			(int) $result['skipped_not_whitelisted'],
			(int) $result['source_refs_created'],
			(int) $result['source_refs_updated'],
			(int) $result['source_refs_unchanged'],
			count( $result['errors'] )
		);
		$errors = array_slice( array_merge( $result['errors'], $result['warnings'] ), 0, 20 );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => $message,
			'errors'  => $errors,
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_atvr_vaatc_batteries', 'rh_handle_atvr_vaatc_batteries_import' );

function rh_handle_atvr_vaatc_hazardous_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_atvr_vaatc_hazardous' );

	$mode    = sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$dry_run = 'import' !== $mode;
	$result  = rh_import_atvr_vaatc_hazardous_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$errors  = array( $message );
	} else {
		$mode_label = $dry_run ? 'dry-run' : 'import';
		$message = sprintf(
			'ATVR / VAATC hazardous %1$s: records %2$d, whitelisted PUBLIC DGAS %3$d, valid %4$d, matched existing %5$d, new physical points %6$d, enriched existing %7$d, new assignments %8$d, unchanged assignments %9$d, skipped not-whitelisted %10$d, source refs created %11$d, updated %12$d, unchanged %13$d, errors %14$d.',
			$mode_label,
			(int) $result['records'],
			(int) $result['whitelisted_public_dgas'],
			(int) $result['valid'],
			(int) $result['matched_existing_points'],
			(int) $result['new_physical_points'],
			(int) $result['enriched_existing'],
			(int) $result['new_assignments'],
			(int) $result['unchanged_assignments'],
			(int) $result['skipped_not_whitelisted'],
			(int) $result['source_refs_created'],
			(int) $result['source_refs_updated'],
			(int) $result['source_refs_unchanged'],
			count( $result['errors'] )
		);
		$errors = array_slice( array_merge( $result['errors'], $result['warnings'] ), 0, 20 );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => $message,
			'errors'  => $errors,
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_atvr_vaatc_hazardous', 'rh_handle_atvr_vaatc_hazardous_import' );

function rh_handle_atvr_vaatc_tires_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_atvr_vaatc_tires' );

	$mode    = sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$dry_run = 'import' !== $mode;
	$result  = rh_import_atvr_vaatc_tires_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$errors  = array( $message );
	} else {
		$mode_label = $dry_run ? 'dry-run' : 'import';
		$message = sprintf(
			'ATVR / VAATC tires %1$s: records %2$d, whitelisted PUBLIC DGAS %3$d, valid %4$d, matched existing %5$d, new physical points %6$d, enriched existing %7$d, new assignments %8$d, unchanged assignments %9$d, skipped not-whitelisted %10$d, source refs created %11$d, updated %12$d, unchanged %13$d, errors %14$d.',
			$mode_label,
			(int) $result['records'],
			(int) $result['whitelisted_public_dgas'],
			(int) $result['valid'],
			(int) $result['matched_existing_points'],
			(int) $result['new_physical_points'],
			(int) $result['enriched_existing'],
			(int) $result['new_assignments'],
			(int) $result['unchanged_assignments'],
			(int) $result['skipped_not_whitelisted'],
			(int) $result['source_refs_created'],
			(int) $result['source_refs_updated'],
			(int) $result['source_refs_unchanged'],
			count( $result['errors'] )
		);
		$errors = array_slice( array_merge( $result['errors'], $result['warnings'] ), 0, 20 );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => $message,
			'errors'  => $errors,
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_atvr_vaatc_tires', 'rh_handle_atvr_vaatc_tires_import' );

function rh_handle_atvr_vaatc_construction_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_atvr_vaatc_construction' );

	$mode    = sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$dry_run = 'import' !== $mode;
	$result  = rh_import_atvr_vaatc_construction_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$errors  = array( $message );
	} else {
		$mode_label = $dry_run ? 'dry-run' : 'import';
		$message = sprintf(
			'ATVR / VAATC construction %1$s: records %2$d, whitelisted PUBLIC DGAS %3$d, valid %4$d, matched existing %5$d, new physical points %6$d, enriched existing %7$d, new assignments %8$d, unchanged assignments %9$d, skipped not-whitelisted %10$d, source refs created %11$d, updated %12$d, unchanged %13$d, errors %14$d.',
			$mode_label,
			(int) $result['records'],
			(int) $result['whitelisted_public_dgas'],
			(int) $result['valid'],
			(int) $result['matched_existing_points'],
			(int) $result['new_physical_points'],
			(int) $result['enriched_existing'],
			(int) $result['new_assignments'],
			(int) $result['unchanged_assignments'],
			(int) $result['skipped_not_whitelisted'],
			(int) $result['source_refs_created'],
			(int) $result['source_refs_updated'],
			(int) $result['source_refs_unchanged'],
			count( $result['errors'] )
		);
		$errors = array_slice( array_merge( $result['errors'], $result['warnings'] ), 0, 20 );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => $message,
			'errors'  => $errors,
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_atvr_vaatc_construction', 'rh_handle_atvr_vaatc_construction_import' );

function rh_handle_atvr_vaatc_cooking_oil_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_atvr_vaatc_cooking_oil' );

	$mode    = sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$dry_run = 'import' !== $mode;
	$result  = rh_import_atvr_vaatc_cooking_oil_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$errors  = array( $message );
	} else {
		$mode_label = $dry_run ? 'dry-run' : 'import';
		$message = sprintf(
			'ATVR / VAATC cooking oil %1$s: records %2$d, whitelisted PUBLIC DGAS %3$d, valid %4$d, matched existing %5$d, new physical points %6$d, enriched existing %7$d, new assignments %8$d, unchanged assignments %9$d, skipped not-whitelisted %10$d, source refs created %11$d, updated %12$d, unchanged %13$d, errors %14$d.',
			$mode_label,
			(int) $result['records'],
			(int) $result['whitelisted_public_dgas'],
			(int) $result['valid'],
			(int) $result['matched_existing_points'],
			(int) $result['new_physical_points'],
			(int) $result['enriched_existing'],
			(int) $result['new_assignments'],
			(int) $result['unchanged_assignments'],
			(int) $result['skipped_not_whitelisted'],
			(int) $result['source_refs_created'],
			(int) $result['source_refs_updated'],
			(int) $result['source_refs_unchanged'],
			count( $result['errors'] )
		);
		$errors = array_slice( array_merge( $result['errors'], $result['warnings'] ), 0, 20 );
	}

	set_transient(
		'rh_points_import_result_' . get_current_user_id(),
		array(
			'message' => $message,
			'errors'  => $errors,
		),
		60
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_atvr_vaatc_cooking_oil', 'rh_handle_atvr_vaatc_cooking_oil_import' );

function rh_handle_atvr_vaatc_paper_import() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'recycle-helper' ) );
	}

	check_admin_referer( 'rh_import_atvr_vaatc_paper' );

	$dry_run = 'import' !== sanitize_key( $_POST['mode'] ?? 'dry_run' );
	$result  = rh_import_atvr_vaatc_paper_points( $dry_run );

	if ( is_wp_error( $result ) ) {
		$message = $result->get_error_message();
		$result  = array(
			'message' => $message,
			'errors'  => array( $message ),
		);
	} else {
		$result['message'] = sprintf(
			'%s PAPER: records=%d, valid=%d, matched=%d, new=%d, enriched=%d, unchanged=%d, source refs created/updated/unchanged=%d/%d/%d.',
			$dry_run ? 'Dry-run' : 'Import',
			(int) $result['records'],
			(int) $result['valid'],
			(int) $result['matched_existing_points'],
			(int) $result['new_physical_points'],
			(int) $result['enriched_existing'],
			(int) $result['unchanged_assignments'],
			(int) $result['source_refs_created'],
			(int) $result['source_refs_updated'],
			(int) $result['source_refs_unchanged']
		);
	}

	set_transient( 'rh_points_import_result_' . get_current_user_id(), $result, 60 );
	wp_safe_redirect( admin_url( 'edit.php?post_type=rh_point&page=rh-points-import' ) );
	exit;
}
add_action( 'admin_post_rh_import_atvr_vaatc_paper', 'rh_handle_atvr_vaatc_paper_import' );

function rh_vilnius_gis_textile_layer_id() {
	return '122';
}

function rh_vilnius_gis_textile_source_url() {
	return 'https://gis.vplanas.lt/arcgis/rest/services/Interaktyvus_zemelapis2/Miesto_tvarkymas_VMSA/MapServer/122';
}

function rh_vilnius_gis_textile_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/textile-containers.geojson';
}

function rh_normalize_vilnius_gis_textile_address_key( $address ) {
	$address = trim( preg_replace( '/\s+/u', ' ', (string) $address ) );

	if ( function_exists( 'mb_strtolower' ) ) {
		$address = mb_strtolower( $address, 'UTF-8' );
	} else {
		$address = strtolower( $address );
	}

	return $address;
}

function rh_vilnius_gis_textile_group_key( $address_key, $lat, $lng ) {
	return implode(
		'|',
		array(
			$address_key,
			number_format( (float) $lng, 7, '.', '' ),
			number_format( (float) $lat, 7, '.', '' ),
		)
	);
}

function rh_is_vilnius_wgs84( $lat, $lng ) {
	return is_numeric( $lat ) && is_numeric( $lng ) && $lat > 54.4 && $lat < 55.1 && $lng > 24.8 && $lng < 25.7;
}

function rh_normalize_vilnius_gis_facility_address( $address ) {
	$address = trim( preg_replace( '/\s+/u', ' ', (string) $address ) );

	if ( function_exists( 'mb_strtolower' ) ) {
		return mb_strtolower( $address, 'UTF-8' );
	}

	return strtolower( $address );
}

function rh_vilnius_gis_source_ref_key( $layer, $object_id ) {
	return 'vilnius_gis:' . trim( (string) $layer ) . ':' . trim( (string) $object_id );
}

function rh_source_ref_key( $ref ) {
	if ( ! is_array( $ref ) ) {
		return '';
	}

	$source = sanitize_key( $ref['source'] ?? '' );

	if ( 'vilnius_gis' === $source ) {
		return rh_vilnius_gis_source_ref_key( $ref['layer'] ?? '', $ref['object_id'] ?? '' );
	}

	if ( 'vaatc' === $source ) {
		$dataset   = sanitize_key( $ref['dataset'] ?? '' );
		$object_id = sanitize_title( (string) ( $ref['object_id'] ?? '' ) );

		if ( '' === $dataset || '' === $object_id ) {
			return '';
		}

		return 'vaatc:' . $dataset . ':' . $object_id;
	}

	if ( 'atvr' === $source ) {
		$facility_id = trim( (string) ( $ref['facility_id'] ?? $ref['object_id'] ?? '' ) );

		if ( '' === $facility_id ) {
			return '';
		}

		return 'atvr:' . $facility_id;
	}

	return '';
}

function rh_get_point_source_refs( $post_id ) {
	$raw  = get_post_meta( (int) $post_id, 'point_source_refs', true );
	$refs = json_decode( (string) $raw, true );
	$refs = is_array( $refs ) ? $refs : array();
	$known_keys = array();

	foreach ( $refs as $ref ) {
		$key = rh_point_source_ref_key_from_ref( $ref );

		if ( '' !== $key ) {
			$known_keys[ $key ] = true;
		}
	}

	$legacy_layer = trim( (string) get_post_meta( (int) $post_id, 'point_vilnius_gis_layer', true ) );
	$legacy_object_id = trim( (string) get_post_meta( (int) $post_id, 'point_vilnius_gis_object_id', true ) );

	if ( '' !== $legacy_layer && '' !== $legacy_object_id ) {
		$legacy_key = rh_vilnius_gis_source_ref_key( $legacy_layer, $legacy_object_id );

		if ( empty( $known_keys[ $legacy_key ] ) ) {
			$refs[] = array(
				'source' => 'vilnius_gis',
				'layer' => $legacy_layer,
				'dataset' => '88' === $legacy_layer ? 'dek_ui' : ( '74' === $legacy_layer ? 'bulky' : 'legacy' ),
				'object_id' => $legacy_object_id,
				'number' => trim( (string) get_post_meta( (int) $post_id, 'point_vilnius_gis_number', true ) ),
				'address' => trim( (string) get_post_meta( (int) $post_id, 'point_address', true ) ),
			);
		}
	}

	return $refs;
}

function rh_point_source_ref_key_from_ref( $ref ) {
	return rh_source_ref_key( $ref );
}

function rh_get_point_source_ref_keys( $post_id ) {
	$keys = array();

	foreach ( rh_get_point_source_refs( $post_id ) as $ref ) {
		$key = rh_point_source_ref_key_from_ref( $ref );

		if ( '' !== $key ) {
			$keys[ $key ] = true;
		}
	}

	$legacy_layer = trim( (string) get_post_meta( (int) $post_id, 'point_vilnius_gis_layer', true ) );
	$legacy_object_id = trim( (string) get_post_meta( (int) $post_id, 'point_vilnius_gis_object_id', true ) );

	if ( '' !== $legacy_layer && '' !== $legacy_object_id ) {
		$keys[ rh_vilnius_gis_source_ref_key( $legacy_layer, $legacy_object_id ) ] = true;
	}

	foreach ( rh_parse_point_lines( get_post_meta( (int) $post_id, 'point_source_ref_keys', true ) ) as $key ) {
		if ( '' !== $key ) {
			$keys[ $key ] = true;
		}
	}

	return array_keys( $keys );
}

function rh_point_has_vilnius_gis_layer( $post_id, $layer ) {
	foreach ( rh_get_point_source_ref_keys( $post_id ) as $key ) {
		if ( 0 === strpos( $key, 'vilnius_gis:' . trim( (string) $layer ) . ':' ) ) {
			return true;
		}
	}

	return false;
}

function rh_save_point_source_refs( $post_id, $refs ) {
	$normalized = array();
	$keys       = array();

	foreach ( $refs as $ref ) {
		if ( ! is_array( $ref ) ) {
			continue;
		}

		$key = rh_point_source_ref_key_from_ref( $ref );

		if ( '' === $key ) {
			continue;
		}

		$normalized[ $key ] = $ref;
		$keys[ $key ]       = true;
	}

	ksort( $normalized, SORT_NATURAL );
	ksort( $keys, SORT_NATURAL );

	update_post_meta( (int) $post_id, 'point_source_refs', wp_json_encode( array_values( $normalized ), JSON_UNESCAPED_UNICODE ) );
	update_post_meta( (int) $post_id, 'point_source_ref_keys', implode( "\n", array_keys( $keys ) ) );
}

function rh_add_or_update_point_source_ref( $post_id, $ref ) {
	$refs = rh_get_point_source_refs( $post_id );
	$key  = rh_point_source_ref_key_from_ref( $ref );

	if ( '' === $key ) {
		return 'skipped';
	}

	$updated = false;
	$found   = false;

	foreach ( $refs as $index => $existing_ref ) {
		if ( $key !== rh_point_source_ref_key_from_ref( $existing_ref ) ) {
			continue;
		}

		$found = true;

		$merged_ref = array_merge( $existing_ref, $ref );

		if ( isset( $existing_ref['services'], $ref['services'] ) && is_array( $existing_ref['services'] ) && is_array( $ref['services'] ) ) {
			$merged_ref['services'] = array_merge( $existing_ref['services'], $ref['services'] );
		}

		if ( $existing_ref !== $merged_ref ) {
			$refs[ $index ] = $merged_ref;
			$updated       = true;
		}
	}

	if ( ! $found ) {
		$refs[] = $ref;
		$updated = true;
	}

	if ( $updated ) {
		rh_save_point_source_refs( $post_id, $refs );
	}

	return $found ? ( $updated ? 'updated' : 'unchanged' ) : 'created';
}

function rh_merge_point_material_lines( $existing, $incoming ) {
	$materials = array();

	foreach ( array_merge( rh_parse_point_lines( $existing ), rh_parse_point_lines( $incoming ) ) as $material ) {
		$material = trim( (string) $material );

		if ( '' !== $material ) {
			$materials[ $material ] = true;
		}
	}

	return implode( "\n", array_keys( $materials ) );
}

function rh_find_vilnius_gis_point_by_source_ref( $layer, $object_id ) {
	$ref_key = rh_vilnius_gis_source_ref_key( $layer, $object_id );
	$matches = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => 10,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => 'vilnius_gis' ),
				array( 'key' => 'point_source_ref_keys', 'value' => $ref_key, 'compare' => 'LIKE' ),
			),
		)
	);

	if ( empty( $matches ) ) {
		$matches = get_posts(
			array(
				'post_type'      => 'rh_point',
				'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
				'posts_per_page' => 10,
				'fields'         => 'ids',
				'meta_query'     => array(
					array( 'key' => 'point_source', 'value' => 'vilnius_gis' ),
					array( 'key' => 'point_vilnius_gis_layer', 'value' => (string) $layer ),
					array( 'key' => 'point_vilnius_gis_object_id', 'value' => (string) $object_id ),
				),
			)
		);
	}

	$matches = array_values( array_unique( array_map( 'intval', $matches ) ) );

	if ( count( $matches ) > 1 ) {
		return new WP_Error( 'rh_vilnius_gis_source_ref_conflict', sprintf( 'Vilnius GIS source reference conflict for %s: matching posts %s.', $ref_key, implode( ', ', $matches ) ) );
	}

	return $matches ? (int) $matches[0] : 0;
}

function rh_find_point_by_source_ref( $ref ) {
	$ref_key = rh_point_source_ref_key_from_ref( $ref );

	if ( '' === $ref_key ) {
		return 0;
	}

	if ( 'vilnius_gis' === sanitize_key( $ref['source'] ?? '' ) ) {
		return rh_find_vilnius_gis_point_by_source_ref( $ref['layer'] ?? '', $ref['object_id'] ?? '' );
	}

	$matches = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => 10,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source_ref_keys', 'value' => $ref_key, 'compare' => 'LIKE' ),
			),
		)
	);
	$matches = array_values( array_unique( array_map( 'intval', $matches ) ) );

	if ( count( $matches ) > 1 ) {
		return new WP_Error( 'rh_source_ref_conflict', sprintf( 'Source reference conflict for %s: matching posts %s.', $ref_key, implode( ', ', $matches ) ) );
	}

	return $matches ? (int) $matches[0] : 0;
}

function rh_find_compatible_vilnius_gis_physical_point( $address, $lat, $lng, $compatible_layers = array( '74', '88' ) ) {
	$address_key = rh_normalize_vilnius_gis_facility_address( $address );

	if ( '' === $address_key ) {
		return 0;
	}

	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => 'vilnius_gis' ),
				array( 'key' => 'point_type', 'value' => 'site' ),
			),
		)
	);
	$best = null;

	foreach ( $ids as $post_id ) {
		$post_id = (int) $post_id;
		$post_address_key = rh_normalize_vilnius_gis_facility_address( get_post_meta( $post_id, 'point_address', true ) );

		if ( $address_key !== $post_address_key ) {
			continue;
		}

		$has_compatible_layer = false;

		foreach ( $compatible_layers as $layer ) {
			if ( rh_point_has_vilnius_gis_layer( $post_id, $layer ) ) {
				$has_compatible_layer = true;
				break;
			}
		}

		if ( ! $has_compatible_layer ) {
			continue;
		}

		$post_lat = get_post_meta( $post_id, 'point_lat', true );
		$post_lng = get_post_meta( $post_id, 'point_lng', true );

		if ( ! is_numeric( $post_lat ) || ! is_numeric( $post_lng ) ) {
			continue;
		}

		$distance = rh_distance_meters_between_coords( $lat, $lng, $post_lat, $post_lng );

		if ( $distance > 20 ) {
			continue;
		}

		if ( null === $best || $distance < $best['distance'] ) {
			$best = array(
				'post_id'  => $post_id,
				'distance' => $distance,
			);
		}
	}

	return $best ? (int) $best['post_id'] : 0;
}

function rh_find_compatible_facility_point( $address, $lat, $lng ) {
	$address_key = rh_normalize_vilnius_gis_facility_address( $address );

	if ( '' === $address_key ) {
		return 0;
	}

	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_type', 'value' => 'site' ),
				array( 'key' => 'point_source', 'value' => array( 'vilnius_gis', 'vaatc' ), 'compare' => 'IN' ),
			),
		)
	);
	$best = null;

	foreach ( $ids as $post_id ) {
		$post_id = (int) $post_id;
		$post_address_key = rh_normalize_vilnius_gis_facility_address( get_post_meta( $post_id, 'point_address', true ) );

		if ( $address_key !== $post_address_key ) {
			continue;
		}

		$post_lat = get_post_meta( $post_id, 'point_lat', true );
		$post_lng = get_post_meta( $post_id, 'point_lng', true );

		if ( ! is_numeric( $post_lat ) || ! is_numeric( $post_lng ) ) {
			continue;
		}

		$distance = rh_distance_meters_between_coords( $lat, $lng, $post_lat, $post_lng );

		if ( $distance > 20 ) {
			continue;
		}

		if ( null === $best || $distance < $best['distance'] ) {
			$best = array(
				'post_id'  => $post_id,
				'distance' => $distance,
			);
		}
	}

	return $best ? (int) $best['post_id'] : 0;
}

function rh_upsert_vilnius_gis_facility_point( $point ) {
	$source_ref = $point['source_ref'] ?? array();
	$source = sanitize_key( $point['source'] ?? ( $source_ref['source'] ?? 'vilnius_gis' ) );
	$existing_id = rh_find_point_by_source_ref( $source_ref );

	if ( is_wp_error( $existing_id ) ) {
		return $existing_id;
	}

	$matched_physical = false;

	if ( ! $existing_id ) {
		$existing_id = 'vilnius_gis' === $source
			? rh_find_compatible_vilnius_gis_physical_point( $point['address'], $point['lat'], $point['lng'] )
			: rh_find_compatible_facility_point( $point['address'], $point['lat'], $point['lng'] );
		$matched_physical = (bool) $existing_id;
	}

	if ( $existing_id ) {
		$existing_import_id = get_post_meta( $existing_id, 'point_import_id', true );

		if ( '' !== trim( (string) $existing_import_id ) ) {
			$point['import_id'] = trim( (string) $existing_import_id );
		}
	}

	$postarr = array(
		'post_type'   => 'rh_point',
		'post_status' => 'publish',
		'post_title'  => $point['title'],
	);

	if ( $existing_id ) {
		$postarr['ID'] = (int) $existing_id;
	}

	$post_id = wp_insert_post( $postarr, true );

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	$has_dekui = $existing_id && rh_point_has_vilnius_gis_layer( $existing_id, rh_vilnius_gis_dekui_layer_id() );
	$update_coordinates = ! $existing_id || rh_vilnius_gis_dekui_layer_id() === (string) ( $source_ref['layer'] ?? '' ) || ! $has_dekui;
	$existing_source_url = $existing_id ? trim( (string) get_post_meta( $existing_id, 'point_source_url', true ) ) : '';
	$existing_provider = $existing_id ? trim( (string) get_post_meta( $existing_id, 'point_provider', true ) ) : '';

	$meta = array(
		'point_address'       => $point['address'],
		'point_type'          => 'site',
		'point_materials'     => rh_merge_point_material_lines( $existing_id ? get_post_meta( $existing_id, 'point_materials', true ) : '', $point['materials'] ),
		'point_provider'      => $existing_provider ? $existing_provider : $point['provider'],
		'point_source'        => $existing_id ? ( get_post_meta( $existing_id, 'point_source', true ) ?: $source ) : $source,
		'point_source_url'    => $existing_source_url ? $existing_source_url : $point['source_url'],
		'point_import_id'     => $point['import_id'],
		'point_import_reason' => $point['reason'],
		'point_imported_at'   => current_time( 'mysql' ),
		'point_region_key'    => 'vilnius',
		'point_needs_address_review' => '0',
	);

	if ( $update_coordinates ) {
		$meta['point_lat'] = $point['lat'];
		$meta['point_lng'] = $point['lng'];
	}

	if ( 'vilnius_gis' === $source && ( ! $existing_id || (string) ( $source_ref['layer'] ?? '' ) === get_post_meta( $post_id, 'point_vilnius_gis_layer', true ) || '' === get_post_meta( $post_id, 'point_vilnius_gis_layer', true ) ) ) {
		$meta['point_vilnius_gis_layer'] = (string) ( $source_ref['layer'] ?? '' );
		$meta['point_vilnius_gis_object_id'] = (string) ( $source_ref['object_id'] ?? '' );
		$meta['point_vilnius_gis_number'] = (string) ( $source_ref['number'] ?? '' );
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	if ( ! empty( $point['private_meta'] ) && is_array( $point['private_meta'] ) ) {
		foreach ( $point['private_meta'] as $key => $value ) {
			update_post_meta( $post_id, $key, $value );
		}
	}

	$membership_result = rh_add_or_update_point_source_ref( $post_id, $source_ref );
	delete_post_meta( $post_id, 'point_verified_at' );

	if ( ! $existing_id ) {
		return 'created';
	}

	return $matched_physical && 'created' === $membership_result ? 'merged' : 'updated';
}

function rh_get_vilnius_gis_layer_existing_ref_keys( $layer ) {
	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => 'vilnius_gis' ),
			),
		)
	);
	$keys = array();

	foreach ( $ids as $post_id ) {
		foreach ( rh_get_point_source_ref_keys( (int) $post_id ) as $key ) {
			if ( 0 === strpos( $key, 'vilnius_gis:' . trim( (string) $layer ) . ':' ) ) {
				$keys[ $key ] = true;
			}
		}
	}

	return $keys;
}

function rh_count_vilnius_gis_layer_memberships( $layer ) {
	return count( rh_get_vilnius_gis_layer_existing_ref_keys( $layer ) );
}

function rh_read_vilnius_gis_textile_source( $file_path = '' ) {
	$file_path = $file_path ? $file_path : rh_vilnius_gis_textile_file_path();

	if ( '' === $file_path || ! file_exists( $file_path ) ) {
		return new WP_Error( 'rh_textile_missing_file', 'Файл wp-content/uploads/imports/textile-containers.geojson не найден.' );
	}

	$raw = file_get_contents( $file_path );

	if ( false === $raw || '' === trim( $raw ) ) {
		return new WP_Error( 'rh_textile_empty_file', 'GeoJSON-файл текстильных контейнеров пустой или не читается.' );
	}

	$data = json_decode( $raw, true );

	if ( ! is_array( $data ) || 'FeatureCollection' !== ( $data['type'] ?? '' ) || ! isset( $data['features'] ) || ! is_array( $data['features'] ) ) {
		return new WP_Error( 'rh_textile_bad_geojson', 'GeoJSON текстильных контейнеров не похож на FeatureCollection.' );
	}

	$features = $data['features'];
	$required_props = array( 'OBJECTID', 'NUMERIS', 'TIPAS', 'ADRESAS' );
	$groups = array();
	$stats = array(
		'file_exists' => true,
		'file_path' => $file_path,
		'file_mtime' => filemtime( $file_path ),
		'file_mtime_label' => date_i18n( get_option( 'date_format' ) . ' H:i', filemtime( $file_path ) ),
		'features' => count( $features ),
		'groups' => 0,
		'invalid_geometry' => 0,
		'missing_address' => 0,
		'missing_container_number' => 0,
		'tipas' => array(),
		'errors' => array(),
		'warnings' => array(),
		'groups_data' => array(),
	);

	foreach ( $features as $index => $feature ) {
		if ( ! is_array( $feature ) ) {
			$stats['errors'][] = sprintf( 'Feature #%d is not an object.', $index + 1 );
			continue;
		}

		$properties = isset( $feature['properties'] ) && is_array( $feature['properties'] ) ? $feature['properties'] : array();

		foreach ( $required_props as $prop_key ) {
			if ( ! array_key_exists( $prop_key, $properties ) ) {
				return new WP_Error( 'rh_textile_missing_property', sprintf( 'GeoJSON-файл не содержит обязательное поле %s.', $prop_key ) );
			}
		}

		$geometry = isset( $feature['geometry'] ) && is_array( $feature['geometry'] ) ? $feature['geometry'] : array();
		$coords   = $geometry['coordinates'] ?? array();

		if ( 'Point' !== ( $geometry['type'] ?? '' ) || ! is_array( $coords ) || count( $coords ) < 2 ) {
			$stats['invalid_geometry']++;
			$stats['errors'][] = sprintf( 'Feature #%d: geometry is not Point.', $index + 1 );
			continue;
		}

		$lng = (float) $coords[0];
		$lat = (float) $coords[1];

		if ( ! rh_is_vilnius_wgs84( $lat, $lng ) ) {
			$stats['invalid_geometry']++;
			$stats['errors'][] = sprintf( 'Feature #%d: coordinates are outside expected Vilnius WGS84 bounds.', $index + 1 );
			continue;
		}

		$address = trim( preg_replace( '/\s+/u', ' ', (string) $properties['ADRESAS'] ) );
		$number  = trim( (string) $properties['NUMERIS'] );
		$tipas   = trim( (string) $properties['TIPAS'] );
		$object_id = trim( (string) $properties['OBJECTID'] );

		$stats['tipas'][ $tipas ] = ( $stats['tipas'][ $tipas ] ?? 0 ) + 1;

		if ( '' === $address ) {
			$stats['missing_address']++;
			$stats['errors'][] = sprintf( 'Feature #%d: ADRESAS is empty.', $index + 1 );
			continue;
		}

		if ( '' === $number ) {
			$stats['missing_container_number']++;
		}

		if ( '11' !== $tipas ) {
			$stats['warnings'][] = sprintf( 'Feature #%d: unexpected TIPAS=%s.', $index + 1, $tipas );
		}

		$address_key = rh_normalize_vilnius_gis_textile_address_key( $address );
		$group_key   = rh_vilnius_gis_textile_group_key( $address_key, $lat, $lng );

		if ( ! isset( $groups[ $group_key ] ) ) {
			$groups[ $group_key ] = array(
				'address' => $address,
				'address_key' => $address_key,
				'lat' => $lat,
				'lng' => $lng,
				'object_ids' => array(),
				'container_numbers' => array(),
				'rows' => 0,
			);
		}

		$groups[ $group_key ]['rows']++;

		if ( '' !== $object_id ) {
			$groups[ $group_key ]['object_ids'][ $object_id ] = true;
		}

		if ( '' !== $number ) {
			$groups[ $group_key ]['container_numbers'][ $number ] = true;
		}
	}

	foreach ( $groups as $group_key => $group ) {
		$object_ids = array_keys( $group['object_ids'] );
		$numbers    = array_keys( $group['container_numbers'] );
		sort( $object_ids, SORT_NATURAL );
		sort( $numbers, SORT_NATURAL );

		$import_hash = substr(
			hash(
				'sha256',
				implode(
					'|',
					array(
						'vilnius_gis',
						rh_vilnius_gis_textile_layer_id(),
						$group['address_key'],
						number_format( (float) $group['lng'], 6, '.', '' ),
						number_format( (float) $group['lat'], 6, '.', '' ),
					)
				)
			),
			0,
			20
		);

		$stats['groups_data'][ $group_key ] = array(
			'import_id' => 'vilnius_gis_textile:' . $import_hash,
			'title' => $group['address'],
			'address' => $group['address'],
			'address_key' => $group['address_key'],
			'lat' => (string) $group['lat'],
			'lng' => (string) $group['lng'],
			'type' => 'container',
			'materials' => 'TEXTILE',
			'provider' => 'Vilnius GIS',
			'reason' => 'Vilnius GIS layer 122: official textile collection container coordinates and address.',
			'private_meta' => array(
				'point_vilnius_gis_layer' => rh_vilnius_gis_textile_layer_id(),
				'point_vilnius_gis_address_key' => $group['address_key'],
				'point_vilnius_gis_object_ids' => implode( "\n", $object_ids ),
				'point_vilnius_gis_container_numbers' => implode( "\n", $numbers ),
			),
			'row_count' => (int) $group['rows'],
		);
	}

	$stats['groups'] = count( $stats['groups_data'] );

	if ( $stats['features'] > 0 && empty( $stats['groups_data'] ) ) {
		return new WP_Error( 'rh_textile_no_valid_groups', 'GeoJSON прочитан, но ни одной валидной физической textile-точки не найдено.' );
	}

	return $stats;
}

function rh_vilnius_gis_textile_existing_statuses() {
	return array( 'publish', 'draft', 'pending', 'private', 'future' );
}

function rh_find_existing_vilnius_gis_textile_point( $point ) {
	$exact = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => 'vilnius_gis' ),
				array( 'key' => 'point_import_id', 'value' => $point['import_id'] ),
			),
		)
	);

	if ( ! empty( $exact ) ) {
		return (int) $exact[0];
	}

	$matches = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => 3,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => 'vilnius_gis' ),
				array( 'key' => 'point_vilnius_gis_layer', 'value' => rh_vilnius_gis_textile_layer_id() ),
				array( 'key' => 'point_vilnius_gis_address_key', 'value' => $point['address_key'] ),
			),
		)
	);

	if ( count( $matches ) > 1 ) {
		return new WP_Error( 'rh_textile_duplicate_conflict', sprintf( 'Vilnius GIS textile conflict for %s: matching posts %s.', $point['address'], implode( ', ', array_map( 'intval', $matches ) ) ) );
	}

	return ! empty( $matches ) ? (int) $matches[0] : 0;
}

function rh_upsert_vilnius_gis_textile_point( $point ) {
	$existing_id = rh_find_existing_vilnius_gis_textile_point( $point );

	if ( is_wp_error( $existing_id ) ) {
		return $existing_id;
	}

	if ( $existing_id ) {
		$existing_import_id = get_post_meta( $existing_id, 'point_import_id', true );

		if ( '' !== trim( (string) $existing_import_id ) ) {
			$point['import_id'] = trim( (string) $existing_import_id );
		}
	}

	$postarr = array(
		'post_type'   => 'rh_point',
		'post_status' => 'publish',
		'post_title'  => $point['title'],
	);

	if ( $existing_id ) {
		$postarr['ID'] = (int) $existing_id;
	}

	$post_id = wp_insert_post( $postarr, true );

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	$meta = array(
		'point_address'       => $point['address'],
		'point_lat'           => $point['lat'],
		'point_lng'           => $point['lng'],
		'point_type'          => 'container',
		'point_materials'     => 'TEXTILE',
		'point_provider'      => 'Vilnius GIS',
		'point_source'        => 'vilnius_gis',
		'point_source_url'    => rh_vilnius_gis_textile_source_url(),
		'point_import_id'     => $point['import_id'],
		'point_import_reason' => $point['reason'],
		'point_imported_at'   => current_time( 'mysql' ),
		'point_region_key'    => 'vilnius',
	);

	if ( ! empty( $point['private_meta'] ) && is_array( $point['private_meta'] ) ) {
		$meta = array_merge( $meta, $point['private_meta'] );
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	delete_post_meta( $post_id, 'point_verified_at' );

	return $existing_id ? 'updated' : 'created';
}

function rh_get_vilnius_gis_textile_existing_address_keys() {
	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => 'vilnius_gis' ),
				array( 'key' => 'point_vilnius_gis_layer', 'value' => rh_vilnius_gis_textile_layer_id() ),
			),
		)
	);
	$keys = array();

	foreach ( $ids as $post_id ) {
		$key = trim( (string) get_post_meta( (int) $post_id, 'point_vilnius_gis_address_key', true ) );

		if ( '' !== $key ) {
			$keys[ $key ] = true;
		}
	}

	return $keys;
}

function rh_get_vasa_points_for_textile_intersections() {
	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => 'vasa' ),
			),
		)
	);
	$points = array();

	foreach ( $ids as $post_id ) {
		$lat = get_post_meta( (int) $post_id, 'point_lat', true );
		$lng = get_post_meta( (int) $post_id, 'point_lng', true );

		if ( is_numeric( $lat ) && is_numeric( $lng ) ) {
			$points[] = array(
				'id' => (int) $post_id,
				'lat' => (float) $lat,
				'lng' => (float) $lng,
			);
		}
	}

	return $points;
}

function rh_distance_meters_between_coords( $lat1, $lng1, $lat2, $lng2 ) {
	$earth_radius = 6371000;
	$lat1 = deg2rad( (float) $lat1 );
	$lat2 = deg2rad( (float) $lat2 );
	$delta_lat = $lat2 - $lat1;
	$delta_lng = deg2rad( (float) $lng2 - (float) $lng1 );
	$a = sin( $delta_lat / 2 ) * sin( $delta_lat / 2 ) + cos( $lat1 ) * cos( $lat2 ) * sin( $delta_lng / 2 ) * sin( $delta_lng / 2 );

	return 2 * $earth_radius * asin( min( 1, sqrt( $a ) ) );
}

function rh_vilnius_gis_textile_intersection_stats( $groups ) {
	$vasa_points = rh_get_vasa_points_for_textile_intersections();
	$stats = array(
		'within_5m' => 0,
		'between_5_15m' => 0,
		'between_15_50m' => 0,
	);

	foreach ( $groups as $point ) {
		$nearest = null;

		foreach ( $vasa_points as $vasa_point ) {
			$distance = rh_distance_meters_between_coords( $point['lat'], $point['lng'], $vasa_point['lat'], $vasa_point['lng'] );

			if ( null === $nearest || $distance < $nearest ) {
				$nearest = $distance;
			}
		}

		if ( null === $nearest ) {
			continue;
		}

		if ( $nearest <= 5 ) {
			$stats['within_5m']++;
		} elseif ( $nearest <= 15 ) {
			$stats['between_5_15m']++;
		} elseif ( $nearest <= 50 ) {
			$stats['between_15_50m']++;
		}
	}

	return $stats;
}

function rh_import_vilnius_gis_textile_points( $dry_run = true, $file_path = '' ) {
	$source = rh_read_vilnius_gis_textile_source( $file_path );

	if ( is_wp_error( $source ) ) {
		return $source;
	}

	$groups = $source['groups_data'];
	$current_address_keys = array();

	foreach ( $groups as $group ) {
		$current_address_keys[ $group['address_key'] ] = true;
	}

	$existing_address_keys = rh_get_vilnius_gis_textile_existing_address_keys();
	$intersection_stats = rh_vilnius_gis_textile_intersection_stats( $groups );
	$result = array(
		'dry_run' => (bool) $dry_run,
		'features' => (int) $source['features'],
		'groups' => (int) $source['groups'],
		'invalid_geometry' => (int) $source['invalid_geometry'],
		'missing_address' => (int) $source['missing_address'],
		'missing_container_number' => (int) $source['missing_container_number'],
		'created' => 0,
		'updated' => 0,
		'skipped' => 0,
		'errors' => $source['errors'],
		'warnings' => $source['warnings'],
		'missing_from_current_source' => 0,
		'intersections' => $intersection_stats,
		'example_import_id' => '',
	);

	$result['missing_from_current_source'] = count( array_diff_key( $existing_address_keys, $current_address_keys ) );

	foreach ( $groups as $point ) {
		if ( '' === $result['example_import_id'] ) {
			$result['example_import_id'] = $point['import_id'];
		}

		if ( $dry_run ) {
			continue;
		}

		$upsert = rh_upsert_vilnius_gis_textile_point( $point );

		if ( is_wp_error( $upsert ) ) {
			$result['errors'][] = $upsert->get_error_message();
			continue;
		}

		if ( 'created' === $upsert ) {
			$result['created']++;
		} elseif ( 'updated' === $upsert ) {
			$result['updated']++;
		} else {
			$result['skipped']++;
		}
	}

	if ( ! $dry_run && empty( $result['errors'] ) && ( $result['created'] || $result['updated'] ) ) {
		update_option( 'rh_vilnius_gis_textile_last_import_date', current_time( 'Y-m-d' ), false );
		update_option( 'rh_vilnius_gis_textile_last_source_file_mtime', (string) $source['file_mtime'], false );
		rh_clear_map_points_cache();
	}

	return $result;
}

function rh_vilnius_gis_dekui_layer_id() {
	return '88';
}

function rh_vilnius_gis_dekui_source_url() {
	return 'https://gis.vplanas.lt/arcgis/rest/services/Interaktyvus_zemelapis2/Miesto_tvarkymas_VMSA/MapServer/88';
}

function rh_dekui_current_station_map_url() {
	return 'https://www.stoteledekui.lt/stoteliu-zemelapis/';
}

function rh_dekui_current_municipality_url() {
	return 'https://vilnius.lt/naujienos/viena-atiduok-kita-pasiimk-vilnieciai-kvieciami-i-daiktu-mainytuves';
}

function rh_vilnius_gis_dekui_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/dek-ui.geojson';
}

function rh_get_dekui_stale_gis_records() {
	return array(
		array(
			'layer'     => rh_vilnius_gis_dekui_layer_id(),
			'object_id' => '105',
			'address'   => 'Tuskulėnų g. 39',
			'reason'    => 'Vilnius GIS layer 88 record is stale according to current Vilnius / VAATC Dėk-ui operational data verified on 2026-08-21.',
		),
		array(
			'layer'     => rh_vilnius_gis_dekui_layer_id(),
			'object_id' => '234',
			'address'   => 'Žydų g. 2',
			'reason'    => 'Vilnius GIS layer 88 record is stale according to current Vilnius / VAATC Dėk-ui operational data verified on 2026-08-21.',
		),
	);
}

function rh_is_dekui_stale_gis_record( $object_id, $address ) {
	$object_id   = trim( (string) $object_id );
	$address_key = rh_normalize_vilnius_gis_facility_address( $address );

	foreach ( rh_get_dekui_stale_gis_records() as $record ) {
		if (
			$object_id === (string) $record['object_id']
			&& $address_key === rh_normalize_vilnius_gis_facility_address( $record['address'] )
		) {
			return $record;
		}
	}

	return array();
}

function rh_get_dekui_current_overrides() {
	$verified_at = '2026-08-21';
	$source_urls = implode(
		"\n",
		array(
			rh_dekui_current_municipality_url(),
			rh_dekui_current_station_map_url(),
		)
	);
	$points = array(
		array(
			'slug'    => 'sausupio-g-9',
			'address' => 'Sausupio g. 9',
			'lat'     => '54.64641',
			'lng'     => '25.21888',
		),
		array(
			'slug'    => 'j-kazlausko-g-1a',
			'address' => 'J. Kazlausko g. 1A',
			'lat'     => '54.7221051',
			'lng'     => '25.2818834',
		),
	);

	return array_map(
		static function ( $point ) use ( $verified_at, $source_urls ) {
			return array(
				'source'    => 'vaatc',
				'import_id' => 'vaatc:dekui_current:' . $point['slug'],
				'title'     => $point['address'],
				'address'   => $point['address'],
				'lat'       => $point['lat'],
				'lng'       => $point['lng'],
				'type'      => 'site',
				'materials' => "REUSE\nBULKY",
				'provider'  => 'VAATC / Vilniaus miesto savivaldybė',
				'source_url' => rh_dekui_current_station_map_url(),
				'reason'    => 'Current official Dėk-ui / DGAS operational data verified against Vilnius municipality and VAATC / DĖK’ui sources.',
				'source_ref' => array(
					'source'      => 'vaatc',
					'dataset'     => 'dekui_current',
					'object_id'   => $point['slug'],
					'address'     => $point['address'],
					'services'    => array( 'REUSE', 'BULKY' ),
					'source_url'  => rh_dekui_current_station_map_url(),
					'verified_at' => $verified_at,
					'status'      => 'active',
				),
				'private_meta' => array(
					'point_verified_at' => $verified_at,
					'point_verified_source_url' => $source_urls,
				),
			);
		},
		$points
	);
}

function rh_read_vilnius_gis_dekui_source( $file_path = '' ) {
	$file_path = $file_path ? $file_path : rh_vilnius_gis_dekui_file_path();

	if ( '' === $file_path || ! file_exists( $file_path ) ) {
		return new WP_Error( 'rh_dekui_missing_file', 'Файл wp-content/uploads/imports/dek-ui.geojson не найден.' );
	}

	$raw = file_get_contents( $file_path );

	if ( false === $raw || '' === trim( $raw ) ) {
		return new WP_Error( 'rh_dekui_empty_file', 'GeoJSON-файл Dėk-ui пустой или не читается.' );
	}

	$data = json_decode( $raw, true );

	if ( ! is_array( $data ) || 'FeatureCollection' !== ( $data['type'] ?? '' ) || ! isset( $data['features'] ) || ! is_array( $data['features'] ) ) {
		return new WP_Error( 'rh_dekui_bad_geojson', 'GeoJSON Dėk-ui не похож на FeatureCollection.' );
	}

	$features = $data['features'];

	if ( 6 !== count( $features ) ) {
		return new WP_Error( 'rh_dekui_unexpected_feature_count', sprintf( 'Ожидалось 6 Dėk-ui features, найдено %d. Импорт остановлен до проверки источника.', count( $features ) ) );
	}

	$required_props = array( 'OBJECTID', 'NUMERIS', 'TIPAS', 'ADRESAS' );
	$stats = array(
		'file_exists' => true,
		'file_path' => $file_path,
		'file_mtime' => filemtime( $file_path ),
		'file_mtime_label' => date_i18n( get_option( 'date_format' ) . ' H:i', filemtime( $file_path ) ),
		'features' => count( $features ),
		'points' => 0,
		'valid_geometry' => 0,
		'invalid_geometry' => 0,
		'missing_address' => 0,
		'stale_records' => 0,
		'tipas' => array(),
		'errors' => array(),
		'warnings' => array(),
		'points_data' => array(),
	);

	foreach ( $features as $index => $feature ) {
		if ( ! is_array( $feature ) ) {
			$stats['errors'][] = sprintf( 'Feature #%d is not an object.', $index + 1 );
			continue;
		}

		$properties = isset( $feature['properties'] ) && is_array( $feature['properties'] ) ? $feature['properties'] : array();

		foreach ( $required_props as $prop_key ) {
			if ( ! array_key_exists( $prop_key, $properties ) ) {
				return new WP_Error( 'rh_dekui_missing_property', sprintf( 'GeoJSON Dėk-ui не содержит обязательное поле %s.', $prop_key ) );
			}
		}

		$geometry = isset( $feature['geometry'] ) && is_array( $feature['geometry'] ) ? $feature['geometry'] : array();
		$coords   = $geometry['coordinates'] ?? array();

		if ( 'Point' !== ( $geometry['type'] ?? '' ) || ! is_array( $coords ) || count( $coords ) < 2 ) {
			$stats['invalid_geometry']++;
			$stats['errors'][] = sprintf( 'Feature #%d: geometry is not Point.', $index + 1 );
			continue;
		}

		$lng = (float) $coords[0];
		$lat = (float) $coords[1];

		if ( ! rh_is_vilnius_wgs84( $lat, $lng ) ) {
			$stats['invalid_geometry']++;
			$stats['errors'][] = sprintf( 'Feature #%d: coordinates are outside expected Vilnius WGS84 bounds.', $index + 1 );
			continue;
		}

		$address   = trim( preg_replace( '/\s+/u', ' ', (string) $properties['ADRESAS'] ) );
		$number    = trim( (string) $properties['NUMERIS'] );
		$tipas     = trim( (string) $properties['TIPAS'] );
		$object_id = trim( (string) $properties['OBJECTID'] );

		$stats['tipas'][ $tipas ] = ( $stats['tipas'][ $tipas ] ?? 0 ) + 1;

		if ( '' === $address ) {
			$stats['missing_address']++;
			$stats['errors'][] = sprintf( 'Feature #%d: ADRESAS is empty.', $index + 1 );
			continue;
		}

		if ( '' === $object_id ) {
			$stats['errors'][] = sprintf( 'Feature #%d: OBJECTID is empty.', $index + 1 );
			continue;
		}

		if ( '12' !== $tipas ) {
			$stats['errors'][] = sprintf( 'Feature #%d: unexpected TIPAS=%s.', $index + 1, $tipas );
			continue;
		}

		$stale_record = rh_is_dekui_stale_gis_record( $object_id, $address );

		if ( $stale_record ) {
			$stats['stale_records']++;
			$stats['warnings'][] = sprintf( 'Feature #%d skipped as stale Dėk-ui layer 88 record: OBJECTID=%s, address=%s.', $index + 1, $object_id, $address );
			continue;
		}

		$stats['valid_geometry']++;
		$stats['points_data'][] = array(
			'import_id' => 'vilnius_gis:' . rh_vilnius_gis_dekui_layer_id() . ':' . $object_id,
			'title' => $address,
			'address' => $address,
			'lat' => (string) $lat,
			'lng' => (string) $lng,
			'type' => 'site',
			'materials' => 'REUSE',
			'provider' => 'Dėk-ui / Vilnius GIS',
			'reason' => 'Vilnius GIS layer 88: official Dėk-ui item-sharing station coordinates and address.',
			'object_id' => $object_id,
			'number' => $number,
			'source_url' => rh_vilnius_gis_dekui_source_url(),
			'source_ref' => array(
				'source' => 'vilnius_gis',
				'layer' => rh_vilnius_gis_dekui_layer_id(),
				'dataset' => 'dek_ui',
				'object_id' => $object_id,
				'number' => $number,
				'address' => $address,
			),
			'private_meta' => array(
				'point_vilnius_gis_layer' => rh_vilnius_gis_dekui_layer_id(),
				'point_vilnius_gis_object_id' => $object_id,
				'point_vilnius_gis_number' => $number,
			),
		);
	}

	$stats['points'] = count( $stats['points_data'] );

	if ( $stats['errors'] ) {
		return new WP_Error( 'rh_dekui_preflight_failed', 'Preflight Dėk-ui не пройден: ' . implode( ' ', array_slice( $stats['errors'], 0, 3 ) ) );
	}

	if ( 4 !== $stats['points'] ) {
		return new WP_Error( 'rh_dekui_valid_points_count', sprintf( 'Ожидалось 4 актуальные Dėk-ui точки из Vilnius GIS layer 88 после исключения stale-записей, найдено %d. Импорт остановлен.', $stats['points'] ) );
	}

	return $stats;
}

function rh_get_vilnius_gis_dekui_existing_import_ids() {
	return rh_get_vilnius_gis_layer_existing_ref_keys( rh_vilnius_gis_dekui_layer_id() );
}

function rh_get_points_for_vilnius_gis_dekui_intersections() {
	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	$points = array();

	foreach ( $ids as $post_id ) {
		$post_id = (int) $post_id;
		$lat     = get_post_meta( $post_id, 'point_lat', true );
		$lng     = get_post_meta( $post_id, 'point_lng', true );

		if ( ! is_numeric( $lat ) || ! is_numeric( $lng ) ) {
			continue;
		}

		if (
			'vilnius_gis' === get_post_meta( $post_id, 'point_source', true )
			&& rh_vilnius_gis_dekui_layer_id() === get_post_meta( $post_id, 'point_vilnius_gis_layer', true )
		) {
			continue;
		}

		$points[] = array(
			'id' => $post_id,
			'lat' => (float) $lat,
			'lng' => (float) $lng,
			'address' => get_post_meta( $post_id, 'point_address', true ),
			'materials' => get_post_meta( $post_id, 'point_materials', true ),
		);
	}

	return $points;
}

function rh_vilnius_gis_dekui_intersection_stats( $points ) {
	$existing_points = rh_get_points_for_vilnius_gis_dekui_intersections();
	$stats = array(
		'within_5m' => 0,
		'between_5_15m' => 0,
		'between_15_50m' => 0,
		'examples' => array(),
	);

	foreach ( $points as $point ) {
		$nearest = null;

		foreach ( $existing_points as $existing_point ) {
			$distance = rh_distance_meters_between_coords( $point['lat'], $point['lng'], $existing_point['lat'], $existing_point['lng'] );

			if ( null === $nearest || $distance < $nearest['distance'] ) {
				$nearest = array(
					'distance' => $distance,
					'point' => $existing_point,
				);
			}
		}

		if ( null === $nearest || $nearest['distance'] > 50 ) {
			continue;
		}

		if ( $nearest['distance'] <= 5 ) {
			$stats['within_5m']++;
		} elseif ( $nearest['distance'] <= 15 ) {
			$stats['between_5_15m']++;
		} else {
			$stats['between_15_50m']++;
		}

		if ( count( $stats['examples'] ) < 6 ) {
			$stats['examples'][] = array(
				'dekui_address' => $point['address'],
				'dekui_coordinates' => $point['lat'] . ',' . $point['lng'],
				'existing_post_id' => $nearest['point']['id'],
				'existing_address' => $nearest['point']['address'],
				'existing_materials' => $nearest['point']['materials'],
				'distance_m' => round( $nearest['distance'], 1 ),
			);
		}
	}

	return $stats;
}

function rh_import_vilnius_gis_dekui_points( $dry_run = true, $file_path = '' ) {
	$source = rh_read_vilnius_gis_dekui_source( $file_path );

	if ( is_wp_error( $source ) ) {
		return $source;
	}

	$points = $source['points_data'];
	$current_import_ids = array();

	foreach ( $points as $point ) {
		$current_import_ids[ $point['import_id'] ] = true;
	}

	$existing_import_ids = rh_get_vilnius_gis_dekui_existing_import_ids();
	$intersection_stats = rh_vilnius_gis_dekui_intersection_stats( $points );
	$result = array(
		'dry_run' => (bool) $dry_run,
		'features' => (int) $source['features'],
		'points' => (int) $source['points'],
		'valid_geometry' => (int) $source['valid_geometry'],
		'invalid_geometry' => (int) $source['invalid_geometry'],
		'missing_address' => (int) $source['missing_address'],
		'stale_records' => (int) $source['stale_records'],
		'created' => 0,
		'updated' => 0,
		'merged' => 0,
		'skipped' => 0,
		'current_overrides' => count( rh_get_dekui_current_overrides() ),
		'errors' => $source['errors'],
		'warnings' => $source['warnings'],
		'missing_from_current_source' => 0,
		'intersections' => $intersection_stats,
		'example_import_id' => '',
	);

	$result['missing_from_current_source'] = count( array_diff_key( $existing_import_ids, $current_import_ids ) );

	foreach ( $points as $point ) {
		if ( '' === $result['example_import_id'] ) {
			$result['example_import_id'] = $point['import_id'];
		}

		if ( $dry_run ) {
			continue;
		}

		$upsert = rh_upsert_vilnius_gis_facility_point( $point );

		if ( is_wp_error( $upsert ) ) {
			$result['errors'][] = $upsert->get_error_message();
			continue;
		}

		if ( 'created' === $upsert ) {
			$result['created']++;
		} elseif ( 'updated' === $upsert ) {
			$result['updated']++;
		} elseif ( 'merged' === $upsert ) {
			$result['merged']++;
		} else {
			$result['skipped']++;
		}
	}

	foreach ( rh_get_dekui_current_overrides() as $point ) {
		if ( $dry_run ) {
			continue;
		}

		$upsert = rh_upsert_vilnius_gis_facility_point( $point );

		if ( is_wp_error( $upsert ) ) {
			$result['errors'][] = $upsert->get_error_message();
			continue;
		}

		if ( isset( $result[ $upsert ] ) ) {
			$result[ $upsert ]++;
		} else {
			$result['skipped']++;
		}
	}

	if ( ! $dry_run && empty( $result['errors'] ) && ( $result['created'] || $result['updated'] || $result['merged'] ) ) {
		update_option( 'rh_vilnius_gis_dekui_data_retrieved_date', current_time( 'Y-m-d' ), false );
		update_option( 'rh_vilnius_gis_dekui_last_source_file_mtime', (string) $source['file_mtime'], false );
		update_option( 'rh_dekui_current_overrides_verified_at', '2026-08-21', false );
		rh_clear_map_points_cache();
	}

	return $result;
}

function rh_get_facility_points_by_address( $address ) {
	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_address', 'value' => trim( (string) $address ) ),
				array( 'key' => 'point_type', 'value' => 'site' ),
			),
		)
	);

	return array_values( array_unique( array_map( 'intval', $ids ) ) );
}

function rh_remove_point_material_code( $materials, $code ) {
	$code = strtoupper( trim( (string) $code ) );
	$remaining = array();

	foreach ( rh_parse_point_lines( $materials ) as $material ) {
		$material_code = strtoupper( trim( preg_replace( '/\s+-.*$/', '', (string) $material ) ) );

		if ( $code === $material_code ) {
			continue;
		}

		$remaining[ $material ] = true;
	}

	return implode( "\n", array_keys( $remaining ) );
}

function rh_point_has_active_source_refs( $post_id ) {
	foreach ( rh_get_point_source_refs( $post_id ) as $ref ) {
		$status = sanitize_key( $ref['status'] ?? 'active' );

		if ( 'stale' !== $status && 'inactive' !== $status ) {
			return true;
		}
	}

	return false;
}

function rh_mark_point_source_ref_stale( $post_id, $record ) {
	$refs = rh_get_point_source_refs( $post_id );
	$key  = rh_vilnius_gis_source_ref_key( $record['layer'], $record['object_id'] );
	$found = false;

	foreach ( $refs as $index => $ref ) {
		if ( $key !== rh_point_source_ref_key_from_ref( $ref ) ) {
			continue;
		}

		$refs[ $index ] = array_merge(
			$ref,
			array(
				'status'       => 'stale',
				'stale_at'     => '2026-08-21',
				'stale_reason' => $record['reason'],
			)
		);
		$found = true;
	}

	if ( ! $found ) {
		$refs[] = array(
			'source'       => 'vilnius_gis',
			'layer'        => (string) $record['layer'],
			'dataset'      => 'dek_ui',
			'object_id'    => (string) $record['object_id'],
			'address'      => $record['address'],
			'status'       => 'stale',
			'stale_at'     => '2026-08-21',
			'stale_reason' => $record['reason'],
		);
	}

	rh_save_point_source_refs( $post_id, $refs );
}

function rh_get_reuse_current_facility_rows() {
	$rows = array();

	foreach ( get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_materials', 'value' => 'REUSE', 'compare' => 'LIKE' ),
				array( 'key' => 'point_region_key', 'value' => 'vilnius' ),
			),
		)
	) as $post_id ) {
		$rows[] = array(
			'post_id' => (int) $post_id,
			'address' => get_post_meta( (int) $post_id, 'point_address', true ),
			'materials' => rh_parse_point_lines( get_post_meta( (int) $post_id, 'point_materials', true ) ),
			'lat' => get_post_meta( (int) $post_id, 'point_lat', true ),
			'lng' => get_post_meta( (int) $post_id, 'point_lng', true ),
		);
	}

	usort(
		$rows,
		static function ( $a, $b ) {
			return strnatcasecmp( $a['address'], $b['address'] );
		}
	);

	return $rows;
}

function rh_apply_dekui_current_correction( $dry_run = true ) {
	$result = array(
		'dry_run' => (bool) $dry_run,
		'keep_reuse' => array(),
		'remove_reuse' => array(),
		'add_or_merge' => array(),
		'keep_bulky_only' => array(),
		'created' => 0,
		'updated' => 0,
		'merged' => 0,
		'drafted' => 0,
		'errors' => array(),
	);

	foreach ( array( 'Pumpėnų g. 10', 'Pilaitės pr. 50', 'Liepkalnio g. 113B', 'Pramonės g. 209S' ) as $address ) {
		$result['keep_reuse'][] = array(
			'address' => $address,
			'post_ids' => rh_get_facility_points_by_address( $address ),
		);
	}

	foreach ( rh_get_dekui_stale_gis_records() as $record ) {
		$post_id = rh_find_vilnius_gis_point_by_source_ref( $record['layer'], $record['object_id'] );

		if ( is_wp_error( $post_id ) ) {
			$result['errors'][] = $post_id->get_error_message();
			continue;
		}

		if ( ! $post_id ) {
			$result['remove_reuse'][] = array(
				'address' => $record['address'],
				'post_id' => 0,
				'action' => 'not_found',
			);
			continue;
		}

		$current_materials = get_post_meta( $post_id, 'point_materials', true );
		$new_materials = rh_remove_point_material_code( $current_materials, 'REUSE' );
		$will_draft = '' === trim( $new_materials );

		$result['remove_reuse'][] = array(
			'address' => $record['address'],
			'post_id' => (int) $post_id,
			'new_materials' => rh_parse_point_lines( $new_materials ),
			'new_status' => $will_draft ? 'draft' : get_post_status( $post_id ),
			'stale_ref' => rh_vilnius_gis_source_ref_key( $record['layer'], $record['object_id'] ),
		);

		if ( $dry_run ) {
			continue;
		}

		update_post_meta( $post_id, 'point_materials', $new_materials );
		rh_mark_point_source_ref_stale( $post_id, $record );
		update_post_meta( $post_id, 'point_correction_note', $record['reason'] );

		if ( $will_draft && ! rh_point_has_active_source_refs( $post_id ) ) {
			$update = wp_update_post(
				array(
					'ID' => (int) $post_id,
					'post_status' => 'draft',
				),
				true
			);

			if ( is_wp_error( $update ) ) {
				$result['errors'][] = $update->get_error_message();
			} else {
				$result['drafted']++;
			}
		}
	}

	foreach ( rh_get_dekui_current_overrides() as $point ) {
		if ( ! rh_is_vilnius_wgs84( $point['lat'], $point['lng'] ) ) {
			$result['errors'][] = sprintf( 'Override %s has coordinates outside Vilnius bounds.', $point['address'] );
			continue;
		}

		$existing = rh_find_point_by_source_ref( $point['source_ref'] );

		if ( is_wp_error( $existing ) ) {
			$result['errors'][] = $existing->get_error_message();
			continue;
		}

		if ( ! $existing ) {
			$existing = rh_find_compatible_facility_point( $point['address'], $point['lat'], $point['lng'] );
		}

		$result['add_or_merge'][] = array(
			'address' => $point['address'],
			'existing_post_id' => (int) $existing,
			'lat' => $point['lat'],
			'lng' => $point['lng'],
			'materials' => rh_parse_point_lines( $point['materials'] ),
		);

		if ( $dry_run ) {
			continue;
		}

		$upsert = rh_upsert_vilnius_gis_facility_point( $point );

		if ( is_wp_error( $upsert ) ) {
			$result['errors'][] = $upsert->get_error_message();
			continue;
		}

		if ( isset( $result[ $upsert ] ) ) {
			$result[ $upsert ]++;
		}
	}

	$result['keep_bulky_only'][] = array(
		'address' => 'Graičiūno g. 36C',
		'post_ids' => rh_get_facility_points_by_address( 'Graičiūno g. 36C' ),
	);

	if ( ! $dry_run && empty( $result['errors'] ) ) {
		update_option( 'rh_dekui_current_overrides_verified_at', '2026-08-21', false );
		rh_clear_map_points_cache();
	}

	$result['reuse_current'] = rh_get_reuse_current_facility_rows();

	return $result;
}

function rh_vilnius_gis_bulky_layer_id() {
	return '74';
}

function rh_vilnius_gis_bulky_source_url() {
	return 'https://gis.vplanas.lt/arcgis/rest/services/Interaktyvus_zemelapis2/Miesto_tvarkymas_VMSA/MapServer/74';
}

function rh_vilnius_gis_bulky_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/dideliu-gabaritu.geojson';
}

function rh_polygon_centroid_from_ring( $ring ) {
	$points = array_values(
		array_filter(
			is_array( $ring ) ? $ring : array(),
			static function ( $point ) {
				return is_array( $point ) && count( $point ) >= 2 && is_numeric( $point[0] ) && is_numeric( $point[1] );
			}
		)
	);

	if ( count( $points ) < 3 ) {
		return array();
	}

	$area = 0.0;
	$cx   = 0.0;
	$cy   = 0.0;
	$count = count( $points );

	for ( $i = 0; $i < $count; $i++ ) {
		$current = $points[ $i ];
		$next    = $points[ ( $i + 1 ) % $count ];
		$cross   = ( (float) $current[0] * (float) $next[1] ) - ( (float) $next[0] * (float) $current[1] );
		$area   += $cross;
		$cx     += ( (float) $current[0] + (float) $next[0] ) * $cross;
		$cy     += ( (float) $current[1] + (float) $next[1] ) * $cross;
	}

	$area *= 0.5;

	if ( abs( $area ) < 0.000000000001 ) {
		return array();
	}

	return array(
		'lng' => $cx / ( 6 * $area ),
		'lat' => $cy / ( 6 * $area ),
	);
}

function rh_point_is_inside_polygon_ring( $lat, $lng, $ring ) {
	$inside = false;
	$points = array_values(
		array_filter(
			is_array( $ring ) ? $ring : array(),
			static function ( $point ) {
				return is_array( $point ) && count( $point ) >= 2 && is_numeric( $point[0] ) && is_numeric( $point[1] );
			}
		)
	);
	$count = count( $points );

	if ( $count < 3 ) {
		return false;
	}

	for ( $i = 0, $j = $count - 1; $i < $count; $j = $i++ ) {
		$xi = (float) $points[ $i ][0];
		$yi = (float) $points[ $i ][1];
		$xj = (float) $points[ $j ][0];
		$yj = (float) $points[ $j ][1];
		$intersects = ( ( $yi > $lat ) !== ( $yj > $lat ) ) && ( $lng < ( $xj - $xi ) * ( $lat - $yi ) / ( ( $yj - $yi ) ?: 0.000000000001 ) + $xi );

		if ( $intersects ) {
			$inside = ! $inside;
		}
	}

	return $inside;
}

function rh_read_vilnius_gis_bulky_source( $file_path = '' ) {
	$file_path = $file_path ? $file_path : rh_vilnius_gis_bulky_file_path();

	if ( '' === $file_path || ! file_exists( $file_path ) ) {
		return new WP_Error( 'rh_bulky_missing_file', 'Файл wp-content/uploads/imports/dideliu-gabaritu.geojson не найден.' );
	}

	$raw = file_get_contents( $file_path );

	if ( false === $raw || '' === trim( $raw ) ) {
		return new WP_Error( 'rh_bulky_empty_file', 'GeoJSON-файл Didelių gabaritų пустой или не читается.' );
	}

	$data = json_decode( $raw, true );

	if ( ! is_array( $data ) || 'FeatureCollection' !== ( $data['type'] ?? '' ) || ! isset( $data['features'] ) || ! is_array( $data['features'] ) ) {
		return new WP_Error( 'rh_bulky_bad_geojson', 'GeoJSON Didelių gabaritų не похож на FeatureCollection.' );
	}

	$features = $data['features'];

	if ( 5 !== count( $features ) ) {
		return new WP_Error( 'rh_bulky_unexpected_feature_count', sprintf( 'Ожидалось 5 Didelių gabaritų features, найдено %d. Импорт остановлен до проверки источника.', count( $features ) ) );
	}

	$required_props = array( 'OBJECTID', 'NUMERIS', 'PAVADINIMAS', 'ADRESAS', 'TIPAS', 'PASTABA', 'NUORODA' );
	$stats = array(
		'file_exists' => true,
		'file_path' => $file_path,
		'file_mtime' => filemtime( $file_path ),
		'file_mtime_label' => date_i18n( get_option( 'date_format' ) . ' H:i', filemtime( $file_path ) ),
		'features' => count( $features ),
		'points' => 0,
		'valid_polygons' => 0,
		'invalid_polygons' => 0,
		'valid_representative_points' => 0,
		'missing_address' => 0,
		'tipas' => array(),
		'errors' => array(),
		'warnings' => array(),
		'points_data' => array(),
	);

	foreach ( $features as $index => $feature ) {
		if ( ! is_array( $feature ) ) {
			$stats['errors'][] = sprintf( 'Feature #%d is not an object.', $index + 1 );
			continue;
		}

		$properties = isset( $feature['properties'] ) && is_array( $feature['properties'] ) ? $feature['properties'] : array();

		foreach ( $required_props as $prop_key ) {
			if ( ! array_key_exists( $prop_key, $properties ) ) {
				return new WP_Error( 'rh_bulky_missing_property', sprintf( 'GeoJSON Didelių gabaritų не содержит обязательное поле %s.', $prop_key ) );
			}
		}

		$geometry = isset( $feature['geometry'] ) && is_array( $feature['geometry'] ) ? $feature['geometry'] : array();
		$coords   = $geometry['coordinates'] ?? array();

		if ( 'Polygon' !== ( $geometry['type'] ?? '' ) || ! is_array( $coords ) || empty( $coords[0] ) || ! is_array( $coords[0] ) ) {
			$stats['invalid_polygons']++;
			$stats['errors'][] = sprintf( 'Feature #%d: geometry is not Polygon.', $index + 1 );
			continue;
		}

		$ring = $coords[0];
		$all_coords_are_vilnius = true;

		foreach ( $ring as $coord ) {
			if ( ! is_array( $coord ) || count( $coord ) < 2 || ! rh_is_vilnius_wgs84( $coord[1], $coord[0] ) ) {
				$all_coords_are_vilnius = false;
				break;
			}
		}

		if ( ! $all_coords_are_vilnius ) {
			$stats['invalid_polygons']++;
			$stats['errors'][] = sprintf( 'Feature #%d: polygon coordinates are outside expected Vilnius WGS84 bounds.', $index + 1 );
			continue;
		}

		$centroid = rh_polygon_centroid_from_ring( $ring );

		if ( empty( $centroid ) || ! rh_is_vilnius_wgs84( $centroid['lat'], $centroid['lng'] ) || ! rh_point_is_inside_polygon_ring( $centroid['lat'], $centroid['lng'], $ring ) ) {
			$stats['invalid_polygons']++;
			$stats['errors'][] = sprintf( 'Feature #%d: polygon centroid is invalid or outside polygon.', $index + 1 );
			continue;
		}

		$address   = trim( preg_replace( '/\s+/u', ' ', (string) $properties['ADRESAS'] ) );
		$name      = trim( preg_replace( '/\s+/u', ' ', (string) $properties['PAVADINIMAS'] ) );
		$tipas     = trim( preg_replace( '/\s+/u', ' ', (string) $properties['TIPAS'] ) );
		$note      = trim( preg_replace( '/\s+/u', ' ', (string) $properties['PASTABA'] ) );
		$url       = esc_url_raw( trim( (string) $properties['NUORODA'] ) );
		$number    = trim( (string) $properties['NUMERIS'] );
		$object_id = trim( (string) $properties['OBJECTID'] );

		$stats['tipas'][ $tipas ] = ( $stats['tipas'][ $tipas ] ?? 0 ) + 1;

		if ( '' === $address ) {
			$stats['missing_address']++;
			$stats['errors'][] = sprintf( 'Feature #%d: ADRESAS is empty.', $index + 1 );
			continue;
		}

		if ( '' === $object_id ) {
			$stats['errors'][] = sprintf( 'Feature #%d: OBJECTID is empty.', $index + 1 );
			continue;
		}

		if ( 'Didelių gabaritų' !== $tipas ) {
			$stats['errors'][] = sprintf( 'Feature #%d: unexpected TIPAS=%s.', $index + 1, $tipas );
			continue;
		}

		$stats['valid_polygons']++;
		$stats['valid_representative_points']++;
		$stats['points_data'][] = array(
			'import_id' => 'vilnius_gis:' . rh_vilnius_gis_bulky_layer_id() . ':' . $object_id,
			'title' => $address,
			'address' => $address,
			'lat' => (string) $centroid['lat'],
			'lng' => (string) $centroid['lng'],
			'type' => 'site',
			'materials' => 'BULKY',
			'provider' => 'VAATC / Vilnius GIS',
			'source_url' => rh_vilnius_gis_bulky_source_url(),
			'reason' => 'Vilnius GIS layer 74: official bulky waste collection site polygon converted to representative centroid point.',
			'object_id' => $object_id,
			'number' => $number,
			'source_ref' => array(
				'source' => 'vilnius_gis',
				'layer' => rh_vilnius_gis_bulky_layer_id(),
				'dataset' => 'bulky',
				'object_id' => $object_id,
				'number' => $number,
				'name' => $name,
				'type' => $tipas,
				'address' => $address,
				'note' => $note,
				'url' => $url,
			),
			'private_meta' => array(
				'point_vilnius_gis_bulky_name' => $name,
				'point_vilnius_gis_bulky_type' => $tipas,
				'point_vilnius_gis_bulky_address' => $address,
				'point_vilnius_gis_bulky_note' => $note,
				'point_vilnius_gis_bulky_url' => $url,
			),
		);
	}

	$stats['points'] = count( $stats['points_data'] );

	if ( $stats['errors'] ) {
		return new WP_Error( 'rh_bulky_preflight_failed', 'Preflight Didelių gabaritų не пройден: ' . implode( ' ', array_slice( $stats['errors'], 0, 3 ) ) );
	}

	if ( 5 !== $stats['points'] ) {
		return new WP_Error( 'rh_bulky_valid_points_count', sprintf( 'Ожидалось 5 валидных Didelių gabaritų точек, найдено %d. Импорт остановлен.', $stats['points'] ) );
	}

	return $stats;
}

function rh_dry_run_vilnius_gis_bulky_point_plan( $points ) {
	$plan = array(
		'physical_matches' => 0,
		'new_physical_points' => 0,
		'existing_source_records' => 0,
		'cross_layer_matches' => array(),
		'new_points' => array(),
	);

	foreach ( $points as $point ) {
		$ref = $point['source_ref'];
		$source_existing = rh_find_vilnius_gis_point_by_source_ref( $ref['layer'], $ref['object_id'] );

		if ( is_wp_error( $source_existing ) ) {
			$plan['cross_layer_matches'][] = array(
				'address' => $point['address'],
				'error' => $source_existing->get_error_message(),
			);
			continue;
		}

		if ( $source_existing ) {
			$plan['existing_source_records']++;
			$plan['cross_layer_matches'][] = array(
				'address' => $point['address'],
				'post_id' => (int) $source_existing,
				'status' => 'existing_source_record',
				'distance_m' => 0,
			);
			continue;
		}

		$physical = rh_find_compatible_vilnius_gis_physical_point( $point['address'], $point['lat'], $point['lng'] );

		if ( $physical ) {
			$distance = rh_distance_meters_between_coords( $point['lat'], $point['lng'], get_post_meta( $physical, 'point_lat', true ), get_post_meta( $physical, 'point_lng', true ) );
			$plan['physical_matches']++;
			$plan['cross_layer_matches'][] = array(
				'address' => $point['address'],
				'post_id' => (int) $physical,
				'status' => 'physical_match',
				'distance_m' => round( $distance, 1 ),
			);
		} else {
			$plan['new_physical_points']++;
			$plan['new_points'][] = $point['address'];
		}
	}

	return $plan;
}

function rh_import_vilnius_gis_bulky_points( $dry_run = true, $file_path = '' ) {
	$source = rh_read_vilnius_gis_bulky_source( $file_path );

	if ( is_wp_error( $source ) ) {
		return $source;
	}

	$points = $source['points_data'];
	$current_ref_keys = array();

	foreach ( $points as $point ) {
		$current_ref_keys[ rh_point_source_ref_key_from_ref( $point['source_ref'] ) ] = true;
	}

	$existing_ref_keys = rh_get_vilnius_gis_layer_existing_ref_keys( rh_vilnius_gis_bulky_layer_id() );
	$plan = rh_dry_run_vilnius_gis_bulky_point_plan( $points );
	$result = array(
		'dry_run' => (bool) $dry_run,
		'features' => (int) $source['features'],
		'points' => (int) $source['points'],
		'valid_polygons' => (int) $source['valid_polygons'],
		'invalid_polygons' => (int) $source['invalid_polygons'],
		'valid_representative_points' => (int) $source['valid_representative_points'],
		'missing_address' => (int) $source['missing_address'],
		'created' => 0,
		'updated' => 0,
		'merged' => 0,
		'skipped' => 0,
		'errors' => $source['errors'],
		'warnings' => $source['warnings'],
		'missing_from_current_source' => 0,
		'physical_matches' => (int) $plan['physical_matches'],
		'new_physical_points' => (int) $plan['new_physical_points'],
		'existing_source_records' => (int) $plan['existing_source_records'],
		'cross_layer_matches' => $plan['cross_layer_matches'],
		'example_import_id' => '',
	);

	$result['missing_from_current_source'] = count( array_diff_key( $existing_ref_keys, $current_ref_keys ) );

	foreach ( $points as $point ) {
		if ( '' === $result['example_import_id'] ) {
			$result['example_import_id'] = $point['import_id'];
		}

		if ( $dry_run ) {
			continue;
		}

		$upsert = rh_upsert_vilnius_gis_facility_point( $point );

		if ( is_wp_error( $upsert ) ) {
			$result['errors'][] = $upsert->get_error_message();
			continue;
		}

		if ( isset( $result[ $upsert ] ) ) {
			$result[ $upsert ]++;
		} else {
			$result['skipped']++;
		}
	}

	if ( ! $dry_run && empty( $result['errors'] ) && ( $result['created'] || $result['updated'] || $result['merged'] ) ) {
		update_option( 'rh_vilnius_gis_bulky_last_import_date', current_time( 'Y-m-d' ), false );
		update_option( 'rh_vilnius_gis_bulky_last_source_file_mtime', (string) $source['file_mtime'], false );
		rh_clear_map_points_cache();
	}

	return $result;
}

function rh_atvr_vaatc_green_snapshot_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/atvr-vaatc-green.json';
}

function rh_atvr_vaatc_green_source_url() {
	return 'https://data.gov.lt/datasets/3840/';
}

function rh_expected_atvr_vaatc_green_facilities() {
	return array(
		'RVL-000001768' => array( 'address' => 'Trakų g. 1A, Lentvaris', 'lat' => 54.6434216, 'lng' => 24.9302899 ),
		'RVL-000001769' => array( 'address' => 'Pakryžės k., Vilniaus r.', 'lat' => 54.7453743, 'lng' => 25.5396387 ),
		'RVL-000001770' => array( 'address' => 'Čiužakampio k., Šalčininkų r.', 'lat' => 54.3205474, 'lng' => 25.3300064 ),
		'RVL-000000878' => array( 'address' => 'Maleikėnų k., Švenčionių r.', 'lat' => 55.1139665, 'lng' => 26.0176565 ),
		'RVL-000000879' => array( 'address' => 'Šniponių k., Širvintų r.', 'lat' => 55.0340585, 'lng' => 24.9192947 ),
		'RVL-000001774' => array( 'address' => 'Obenių g., Elektrėnai', 'lat' => 54.7659524, 'lng' => 24.6375016 ),
	);
}

function rh_read_atvr_vaatc_green_snapshot( $file_path = '' ) {
	$file_path = $file_path ? $file_path : rh_atvr_vaatc_green_snapshot_file_path();

	if ( '' === $file_path || ! file_exists( $file_path ) ) {
		return new WP_Error( 'rh_atvr_green_missing_file', 'Файл wp-content/uploads/imports/atvr-vaatc-green.json не найден.' );
	}

	$raw = file_get_contents( $file_path );

	if ( false === $raw || '' === trim( $raw ) ) {
		return new WP_Error( 'rh_atvr_green_empty_file', 'Snapshot ATVR / VAATC green пустой или не читается.' );
	}

	$data = json_decode( $raw, true );

	if ( ! is_array( $data ) || ! isset( $data['items'] ) || ! is_array( $data['items'] ) ) {
		return new WP_Error( 'rh_atvr_green_bad_json', 'Snapshot ATVR / VAATC green не содержит массив items.' );
	}

	$items    = $data['items'];
	$expected = rh_expected_atvr_vaatc_green_facilities();
	$stats    = array(
		'file_exists' => true,
		'file_path' => $file_path,
		'file_mtime' => filemtime( $file_path ),
		'file_mtime_label' => date_i18n( get_option( 'date_format' ) . ' H:i', filemtime( $file_path ) ),
		'records' => count( $items ),
		'valid' => 0,
		'invalid' => 0,
		'errors' => array(),
		'warnings' => array(),
		'points_data' => array(),
		'metadata' => isset( $data['metadata'] ) && is_array( $data['metadata'] ) ? $data['metadata'] : array(),
	);

	if ( 6 !== count( $items ) ) {
		return new WP_Error( 'rh_atvr_green_count', sprintf( 'Ожидалось 6 records в snapshot, найдено %d. Импорт остановлен.', count( $items ) ) );
	}

	$seen = array();

	foreach ( $items as $index => $item ) {
		if ( ! is_array( $item ) ) {
			$stats['invalid']++;
			$stats['errors'][] = sprintf( 'Record #%d is not an object.', $index + 1 );
			continue;
		}

		$facility_id = trim( (string) ( $item['atvr_facility_id'] ?? '' ) );
		$expected_item = $expected[ $facility_id ] ?? null;

		if ( ! $expected_item ) {
			$stats['invalid']++;
			$stats['errors'][] = sprintf( 'Record #%d has unexpected facility ID: %s.', $index + 1, $facility_id ?: 'empty' );
			continue;
		}

		$seen[ $facility_id ] = true;
		$lat = $item['lat'] ?? null;
		$lng = $item['lng'] ?? null;

		if ( ! is_numeric( $lat ) || ! is_numeric( $lng ) || ! rh_is_lithuania_wgs84( $lat, $lng ) ) {
			$stats['invalid']++;
			$stats['errors'][] = sprintf( 'Facility %s has invalid or non-Lithuania coordinates.', $facility_id );
			continue;
		}

		if ( abs( (float) $lat - (float) $expected_item['lat'] ) > 0.000001 || abs( (float) $lng - (float) $expected_item['lng'] ) > 0.000001 ) {
			$stats['invalid']++;
			$stats['errors'][] = sprintf( 'Facility %s coordinates differ from expected snapshot coordinates.', $facility_id );
			continue;
		}

		if ( '20 02 01' !== rh_normalize_waste_code( $item['waste_code'] ?? '' ) ) {
			$stats['invalid']++;
			$stats['errors'][] = sprintf( 'Facility %s has unexpected waste code.', $facility_id );
			continue;
		}

		if ( 'Patvirtinta' !== trim( (string) ( $item['status'] ?? '' ) ) ) {
			$stats['invalid']++;
			$stats['errors'][] = sprintf( 'Facility %s has non-approved status.', $facility_id );
			continue;
		}

		if ( 'GREEN' !== strtoupper( trim( (string) ( $item['category'] ?? '' ) ) ) ) {
			$stats['invalid']++;
			$stats['errors'][] = sprintf( 'Facility %s has unexpected category.', $facility_id );
			continue;
		}

		$public_address = trim( (string) ( $item['whitelist_reference'] ?? '' ) );

		if ( $public_address !== $expected_item['address'] ) {
			$stats['invalid']++;
			$stats['errors'][] = sprintf( 'Facility %s whitelist address differs from expected address.', $facility_id );
			continue;
		}

		$source_ref = array(
			'source' => 'atvr',
			'dataset' => 'PatvirtintaAtlieka',
			'facility_id' => $facility_id,
			'waste_code' => '20 02 01',
			'waste_name' => trim( (string) ( $item['waste_name'] ?? '' ) ),
			'operator' => trim( (string) ( $item['operator'] ?? '' ) ),
			'status' => trim( (string) ( $item['status'] ?? '' ) ),
			'address' => $public_address,
			'raw_address' => trim( (string) ( $item['address'] ?? '' ) ),
			'operational_whitelist' => 'VASA',
		);

		$stats['valid']++;
		$stats['points_data'][] = array(
			'import_id' => 'atvr:' . $facility_id,
			'title' => $public_address,
			'address' => $public_address,
			'lat' => (string) (float) $lat,
			'lng' => (string) (float) $lng,
			'type' => 'site',
			'materials' => 'GREEN',
			'provider' => 'Aplinkos apsaugos agentūra / ATVR',
			'source' => 'atvr',
			'source_url' => rh_atvr_vaatc_green_source_url(),
			'reason' => 'ATVR dataset 3840: confirmed VAATC facility accepting green waste (20 02 01), included from local operational whitelist snapshot.',
			'facility_id' => $facility_id,
			'source_ref' => $source_ref,
			'private_meta' => array(
				'point_atvr_facility_id' => $facility_id,
				'point_atvr_waste_code' => '20 02 01',
				'point_atvr_waste_name' => trim( (string) ( $item['waste_name'] ?? '' ) ),
				'point_atvr_operator' => trim( (string) ( $item['operator'] ?? '' ) ),
				'point_atvr_operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
				'point_atvr_status' => trim( (string) ( $item['status'] ?? '' ) ),
				'point_atvr_raw_address' => trim( (string) ( $item['address'] ?? '' ) ),
				'point_source_dataset' => 'ATVR dataset 3840',
				'point_source_license' => 'CC BY 4.0',
				'point_operational_whitelist' => 'VASA',
			),
		);
	}

	$missing = array_diff_key( $expected, $seen );

	if ( $missing ) {
		$stats['errors'][] = 'Snapshot is missing expected facility IDs: ' . implode( ', ', array_keys( $missing ) ) . '.';
	}

	if ( $stats['errors'] || 6 !== $stats['valid'] ) {
		return new WP_Error( 'rh_atvr_green_preflight_failed', 'Preflight ATVR / VAATC green не пройден: ' . implode( ' ', array_slice( $stats['errors'], 0, 5 ) ) );
	}

	return $stats;
}

function rh_find_existing_atvr_vaatc_green_point( $point ) {
	$existing_id = rh_find_point_by_source_ref( $point['source_ref'] );

	if ( is_wp_error( $existing_id ) || $existing_id ) {
		return $existing_id;
	}

	$matches = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => 10,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => 'atvr' ),
				array( 'key' => 'point_atvr_facility_id', 'value' => $point['facility_id'] ),
			),
		)
	);
	$matches = array_values( array_unique( array_map( 'intval', $matches ) ) );

	if ( count( $matches ) > 1 ) {
		return new WP_Error( 'rh_atvr_green_facility_conflict', sprintf( 'ATVR facility conflict for %s: matching posts %s.', $point['facility_id'], implode( ', ', $matches ) ) );
	}

	return $matches ? (int) $matches[0] : 0;
}

function rh_nearest_existing_points_for_coords( $lat, $lng, $exclude_post_id = 0, $limit = 3 ) {
	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	$nearest = array();

	foreach ( $ids as $post_id ) {
		$post_id = (int) $post_id;

		if ( $exclude_post_id && $post_id === (int) $exclude_post_id ) {
			continue;
		}

		$post_lat = get_post_meta( $post_id, 'point_lat', true );
		$post_lng = get_post_meta( $post_id, 'point_lng', true );

		if ( ! is_numeric( $post_lat ) || ! is_numeric( $post_lng ) ) {
			continue;
		}

		$distance = rh_distance_meters_between_coords( $lat, $lng, $post_lat, $post_lng );

		$nearest[] = array(
			'post_id' => $post_id,
			'status' => get_post_status( $post_id ),
			'source' => get_post_meta( $post_id, 'point_source', true ),
			'address' => get_post_meta( $post_id, 'point_address', true ),
			'distance_m' => round( $distance, 1 ),
		);
	}

	usort(
		$nearest,
		static function ( $a, $b ) {
			return $a['distance_m'] <=> $b['distance_m'];
		}
	);

	return array_slice( $nearest, 0, max( 1, (int) $limit ) );
}

function rh_upsert_atvr_vaatc_green_point( $point ) {
	$existing_id = rh_find_existing_atvr_vaatc_green_point( $point );

	if ( is_wp_error( $existing_id ) ) {
		return $existing_id;
	}

	$existing_hash = '';

	if ( $existing_id ) {
		$current = array(
			'title' => get_the_title( $existing_id ),
			'address' => get_post_meta( $existing_id, 'point_address', true ),
			'lat' => get_post_meta( $existing_id, 'point_lat', true ),
			'lng' => get_post_meta( $existing_id, 'point_lng', true ),
			'type' => get_post_meta( $existing_id, 'point_type', true ),
			'materials' => get_post_meta( $existing_id, 'point_materials', true ),
			'source' => get_post_meta( $existing_id, 'point_source', true ),
			'import_id' => get_post_meta( $existing_id, 'point_import_id', true ),
		);
		$existing_hash = wp_json_encode( $current );
	}

	$postarr = array(
		'post_type'   => 'rh_point',
		'post_status' => 'publish',
		'post_title'  => $point['title'],
	);

	if ( $existing_id ) {
		$postarr['ID'] = (int) $existing_id;
	}

	$post_id = wp_insert_post( $postarr, true );

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	$meta = array(
		'point_address'       => $point['address'],
		'point_lat'           => $point['lat'],
		'point_lng'           => $point['lng'],
		'point_type'          => 'site',
		'point_materials'     => 'GREEN',
		'point_provider'      => $point['provider'],
		'point_source'        => 'atvr',
		'point_source_url'    => $point['source_url'],
		'point_import_id'     => $point['import_id'],
		'point_import_reason' => $point['reason'],
		'point_imported_at'   => current_time( 'mysql' ),
		'point_region_key'    => 'vilnius',
		'point_needs_address_review' => '0',
	);

	if ( ! empty( $point['private_meta'] ) && is_array( $point['private_meta'] ) ) {
		$meta = array_merge( $meta, $point['private_meta'] );
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	rh_add_or_update_point_source_ref( $post_id, $point['source_ref'] );
	delete_post_meta( $post_id, 'point_verified_at' );

	if ( ! $existing_id ) {
		return 'created';
	}

	$current = array(
		'title' => get_the_title( $post_id ),
		'address' => get_post_meta( $post_id, 'point_address', true ),
		'lat' => get_post_meta( $post_id, 'point_lat', true ),
		'lng' => get_post_meta( $post_id, 'point_lng', true ),
		'type' => get_post_meta( $post_id, 'point_type', true ),
		'materials' => get_post_meta( $post_id, 'point_materials', true ),
		'source' => get_post_meta( $post_id, 'point_source', true ),
		'import_id' => get_post_meta( $post_id, 'point_import_id', true ),
	);

	return $existing_hash === wp_json_encode( $current ) ? 'unchanged' : 'updated';
}

function rh_import_atvr_vaatc_green_points( $dry_run = true, $file_path = '' ) {
	$source = rh_read_atvr_vaatc_green_snapshot( $file_path );

	if ( is_wp_error( $source ) ) {
		return $source;
	}

	$points = $source['points_data'];
	$current_ref_keys = array();

	foreach ( $points as $point ) {
		$current_ref_keys[ rh_point_source_ref_key_from_ref( $point['source_ref'] ) ] = true;
	}

	$existing_ref_keys = rh_get_atvr_vaatc_green_existing_ref_keys();
	$result = array(
		'dry_run' => (bool) $dry_run,
		'records' => (int) $source['records'],
		'valid' => (int) $source['valid'],
		'invalid' => (int) $source['invalid'],
		'created' => 0,
		'updated' => 0,
		'merged' => 0,
		'unchanged' => 0,
		'skipped' => 0,
		'errors' => $source['errors'],
		'warnings' => $source['warnings'],
		'missing_from_current_source' => count( array_diff_key( $existing_ref_keys, $current_ref_keys ) ),
		'nearest_existing' => array(),
		'points' => array(),
		'example_import_id' => '',
	);

	foreach ( $points as $point ) {
		if ( '' === $result['example_import_id'] ) {
			$result['example_import_id'] = $point['import_id'];
		}

		$existing_id = rh_find_existing_atvr_vaatc_green_point( $point );

		if ( is_wp_error( $existing_id ) ) {
			$result['errors'][] = $existing_id->get_error_message();
			continue;
		}

		$nearest = rh_nearest_existing_points_for_coords( $point['lat'], $point['lng'], (int) $existing_id, 3 );
		$result['nearest_existing'][ $point['facility_id'] ] = $nearest;
		$result['points'][ $point['facility_id'] ] = array(
			'post_id' => (int) $existing_id,
			'address' => $point['address'],
			'lat' => (float) $point['lat'],
			'lng' => (float) $point['lng'],
			'import_id' => $point['import_id'],
			'existing' => (bool) $existing_id,
		);

		if ( $dry_run ) {
			continue;
		}

		$upsert = rh_upsert_atvr_vaatc_green_point( $point );

		if ( is_wp_error( $upsert ) ) {
			$result['errors'][] = $upsert->get_error_message();
			continue;
		}

		if ( isset( $result[ $upsert ] ) ) {
			$result[ $upsert ]++;
		} else {
			$result['skipped']++;
		}

		$created_or_updated_id = rh_find_existing_atvr_vaatc_green_point( $point );

		if ( ! is_wp_error( $created_or_updated_id ) ) {
			$result['points'][ $point['facility_id'] ]['post_id'] = (int) $created_or_updated_id;
		}
	}

	if ( ! $dry_run && empty( $result['errors'] ) && ( $result['created'] || $result['updated'] || $result['unchanged'] ) ) {
		update_option( 'rh_atvr_vaatc_green_last_import_date', current_time( 'Y-m-d' ), false );
		update_option( 'rh_atvr_vaatc_green_last_source_file_mtime', (string) $source['file_mtime'], false );
		rh_clear_map_points_cache();
	}

	return $result;
}

function rh_get_atvr_vaatc_green_existing_ref_keys() {
	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => rh_vilnius_gis_textile_existing_statuses(),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => 'atvr' ),
				array( 'key' => 'point_materials', 'value' => 'GREEN', 'compare' => 'LIKE' ),
			),
		)
	);
	$keys = array();

	foreach ( $ids as $post_id ) {
		foreach ( rh_get_point_source_ref_keys( (int) $post_id ) as $key ) {
			if ( 0 === strpos( $key, 'atvr:' ) ) {
				$keys[ $key ] = true;
			}
		}
	}

	return $keys;
}

function rh_atvr_vaatc_electronics_snapshot_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/atvr-vaatc-electronics.json';
}

function rh_atvr_vaatc_electronics_source_url() {
	return 'https://data.gov.lt/datasets/3840/';
}

function rh_atvr_vaatc_lamps_source_csv_file_path() {
	return rh_atvr_vaatc_paper_source_csv_file_path();
}

function rh_atvr_vaatc_lamps_source_url() {
	return 'https://data.gov.lt/datasets/3840/';
}

function rh_point_material_lines_include( $materials, $needle ) {
	$needle = strtoupper( trim( (string) $needle ) );

	foreach ( rh_parse_point_lines( $materials ) as $material ) {
		if ( $needle === strtoupper( trim( (string) $material ) ) ) {
			return true;
		}
	}

	return false;
}

function rh_atvr_vaatc_construction_metal_waste_codes() {
	return array(
		'17 04 01',
		'17 04 02',
		'17 04 03',
		'17 04 04',
		'17 04 05',
		'17 04 06',
		'17 04 07',
	);
}

function rh_atvr_vaatc_construction_matched_metal_codes( $codes ) {
	$codes       = rh_atvr_vaatc_snapshot_string_list( $codes );
	$metal_codes = rh_atvr_vaatc_construction_metal_waste_codes();

	return array_values( array_intersect( $codes, $metal_codes ) );
}

function rh_atvr_vaatc_lamp_waste_codes() {
	return array( '20 01 21' );
}

function rh_atvr_vaatc_public_dgas_is_vilnius_city_facility( $item, $public_facility = array() ) {
	$addresses = array(
		$item['public_address'] ?? '',
		$item['address'] ?? '',
		$item['atvr_address'] ?? '',
		$public_facility['public_address'] ?? '',
		$public_facility['atvr_address'] ?? '',
	);

	foreach ( $addresses as $address ) {
		$address = trim( (string) $address );

		if ( '' === $address ) {
			continue;
		}

		if ( false !== stripos( $address, 'Vilnius' ) && false !== stripos( $address, 'Vilniaus miesto sav' ) ) {
			return true;
		}

		if ( preg_match( '/,\s*Vilnius\s*$/u', $address ) ) {
			return true;
		}
	}

	return false;
}

function rh_atvr_vaatc_batteries_snapshot_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/atvr-vaatc-batteries.json';
}

function rh_atvr_vaatc_batteries_source_url() {
	return 'https://data.gov.lt/datasets/3840/';
}

function rh_atvr_vaatc_hazardous_snapshot_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/atvr-vaatc-hazardous.json';
}

function rh_atvr_vaatc_hazardous_source_url() {
	return 'https://data.gov.lt/datasets/3840/';
}

function rh_atvr_vaatc_tires_snapshot_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/atvr-vaatc-tires.json';
}

function rh_atvr_vaatc_tires_source_url() {
	return 'https://data.gov.lt/datasets/3840/';
}

function rh_atvr_vaatc_construction_snapshot_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/atvr-vaatc-construction.json';
}

function rh_atvr_vaatc_construction_source_url() {
	return 'https://data.gov.lt/datasets/3840/';
}

function rh_atvr_vaatc_cooking_oil_snapshot_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/atvr-vaatc-cooking-oil.json';
}

function rh_atvr_vaatc_cooking_oil_source_url() {
	return 'https://data.gov.lt/datasets/3840/';
}

function rh_atvr_vaatc_paper_snapshot_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/atvr-vaatc-paper.json';
}

function rh_atvr_vaatc_paper_source_csv_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/atvr-patvirtinta-atlieka.csv';
}

function rh_atvr_vaatc_paper_source_url() {
	return 'https://data.gov.lt/datasets/3840/';
}

function rh_atvr_vaatc_public_dgas_whitelist_file_path() {
	$uploads = wp_upload_dir();

	if ( ! empty( $uploads['error'] ) ) {
		return '';
	}

	return trailingslashit( $uploads['basedir'] ) . 'imports/vaatc-public-dgas.json';
}

function rh_read_atvr_vaatc_public_dgas_whitelist() {
	$file_path = rh_atvr_vaatc_public_dgas_whitelist_file_path();

	if ( '' === $file_path || ! file_exists( $file_path ) ) {
		return new WP_Error( 'rh_vaatc_public_dgas_missing_file', 'Файл wp-content/uploads/imports/vaatc-public-dgas.json не найден.' );
	}

	$raw = file_get_contents( $file_path );

	if ( false === $raw || '' === trim( $raw ) ) {
		return new WP_Error( 'rh_vaatc_public_dgas_empty_file', 'Canonical PUBLIC DGAS whitelist пустой или не читается.' );
	}

	$data = json_decode( $raw, true );

	if ( ! is_array( $data ) || ! isset( $data['items'] ) || ! is_array( $data['items'] ) ) {
		return new WP_Error( 'rh_vaatc_public_dgas_bad_json', 'Canonical PUBLIC DGAS whitelist не содержит массив items.' );
	}

	$items = array();
	$seen  = array();
	$errors = array();

	foreach ( $data['items'] as $index => $item ) {
		if ( ! is_array( $item ) ) {
			$errors[] = sprintf( 'Whitelist record #%d is not an object.', $index + 1 );
			continue;
		}

		$facility_id = trim( (string) ( $item['atvr_facility_id'] ?? '' ) );

		if ( '' === $facility_id ) {
			$errors[] = sprintf( 'Whitelist record #%d has empty facility ID.', $index + 1 );
			continue;
		}

		if ( isset( $seen[ $facility_id ] ) ) {
			$errors[] = sprintf( 'Whitelist has duplicate facility ID: %s.', $facility_id );
			continue;
		}

		$seen[ $facility_id ] = true;

		if ( true !== (bool) ( $item['public_access'] ?? false ) ) {
			$errors[] = sprintf( 'Whitelist facility %s does not have public_access=true.', $facility_id );
			continue;
		}

		if ( 'DGAS' !== strtoupper( trim( (string) ( $item['facility_type'] ?? '' ) ) ) ) {
			$errors[] = sprintf( 'Whitelist facility %s does not have facility_type=DGAS.', $facility_id );
			continue;
		}

		$items[ $facility_id ] = array(
			'atvr_facility_id' => $facility_id,
			'atvr_name'        => trim( (string) ( $item['atvr_name'] ?? '' ) ),
			'atvr_address'     => trim( (string) ( $item['atvr_address'] ?? '' ) ),
			'public_address'   => trim( (string) ( $item['public_address'] ?? ( $item['atvr_address'] ?? '' ) ) ),
			'operator'         => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
		);
	}

	$metadata_count = isset( $data['metadata']['count'] ) ? (int) $data['metadata']['count'] : 0;

	if ( $metadata_count > 0 && $metadata_count !== count( $items ) ) {
		$errors[] = sprintf( 'Whitelist metadata count=%d, валидно найдено %d.', $metadata_count, count( $items ) );
	}

	if ( $errors ) {
		return new WP_Error( 'rh_vaatc_public_dgas_preflight_failed', implode( ' ', array_slice( $errors, 0, 8 ) ) );
	}

	return array(
		'file_path' => $file_path,
		'file_mtime' => filemtime( $file_path ),
		'items' => $items,
		'count' => count( $items ),
		'metadata' => isset( $data['metadata'] ) && is_array( $data['metadata'] ) ? $data['metadata'] : array(),
	);
}

function rh_atvr_vaatc_snapshot_string_list( $value ) {
	if ( ! is_array( $value ) ) {
		$value = trim( (string) $value );

		if ( '' === $value ) {
			return array();
		}

		$value = preg_split( '/[\r\n,;]+/', $value );
	}

	$values = array_values(
		array_unique(
			array_filter(
				array_map(
					static function ( $item ) {
						return trim( (string) $item );
					},
					$value
				),
				'strlen'
			)
		)
	);
	sort( $values );

	return $values;
}

function rh_atvr_public_dgas_address_candidates( $address ) {
	$candidates = array();
	$address    = trim( preg_replace( '/\s+/', ' ', (string) $address ) );

	if ( '' === $address ) {
		return array();
	}

	$candidates[ $address ] = true;

	if ( false !== strpos( $address, ',' ) ) {
		$short_address = trim( preg_replace( '/\s+/', ' ', strtok( $address, ',' ) ) );

		if ( '' !== $short_address ) {
			$candidates[ $short_address ] = true;
		}
	}

	return array_keys( $candidates );
}

function rh_find_atvr_public_dgas_point_id( $facility_id, $public_address = '' ) {
	$facility_id = trim( (string) $facility_id );

	if ( '' === $facility_id ) {
		return 0;
	}

	$statuses = rh_vilnius_gis_textile_existing_statuses();
	$matches = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => $statuses,
			'posts_per_page' => 20,
			'fields'         => 'ids',
			'meta_query'     => array(
				'relation' => 'OR',
				array( 'key' => 'point_source_ref_keys', 'value' => 'atvr:' . $facility_id, 'compare' => 'LIKE' ),
				array( 'key' => 'point_import_id', 'value' => 'atvr:' . $facility_id ),
				array( 'key' => 'point_atvr_facility_id', 'value' => $facility_id ),
				array( 'key' => 'point_atvr_electronics_facility_id', 'value' => $facility_id ),
				array( 'key' => 'point_atvr_lamps_facility_id', 'value' => $facility_id ),
				array( 'key' => 'point_atvr_batteries_facility_id', 'value' => $facility_id ),
				array( 'key' => 'point_atvr_hazardous_facility_id', 'value' => $facility_id ),
				array( 'key' => 'point_atvr_tires_facility_id', 'value' => $facility_id ),
				array( 'key' => 'point_atvr_construction_facility_id', 'value' => $facility_id ),
				array( 'key' => 'point_atvr_cooking_oil_facility_id', 'value' => $facility_id ),
				array( 'key' => 'point_atvr_paper_facility_id', 'value' => $facility_id ),
			),
		)
	);
	$matches = array_values( array_unique( array_map( 'intval', $matches ) ) );

	if ( count( $matches ) > 1 ) {
		return new WP_Error( 'rh_atvr_public_dgas_facility_conflict', sprintf( 'ATVR facility conflict for %s: matching posts %s.', $facility_id, implode( ', ', $matches ) ) );
	}

	if ( $matches ) {
		return (int) $matches[0];
	}

	$address_candidates = rh_atvr_public_dgas_address_candidates( $public_address );

	if ( empty( $address_candidates ) ) {
		return 0;
	}

	$address_matches = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => $statuses,
			'posts_per_page' => 20,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'     => 'point_address',
					'value'   => $address_candidates,
					'compare' => 'IN',
				),
			),
		)
	);

	global $wpdb;

	$title_placeholders  = implode( ', ', array_fill( 0, count( $address_candidates ), '%s' ) );
	$status_placeholders = implode( ', ', array_fill( 0, count( $statuses ), '%s' ) );
	$title_sql = "
		SELECT ID
		FROM {$wpdb->posts}
		WHERE post_type = %s
			AND post_status IN ( {$status_placeholders} )
			AND post_title IN ( {$title_placeholders} )
		LIMIT 20
	";
	$title_matches = $wpdb->get_col( $wpdb->prepare( $title_sql, array_merge( array( 'rh_point' ), $statuses, $address_candidates ) ) );
	$matches       = array_values( array_unique( array_map( 'intval', array_merge( $address_matches, $title_matches ) ) ) );

	if ( count( $matches ) > 1 ) {
		return new WP_Error( 'rh_atvr_public_dgas_address_conflict', sprintf( 'ATVR facility %s address matched multiple existing posts: %s.', $facility_id, implode( ', ', $matches ) ) );
	}

	if ( $matches ) {
		$post_id = (int) $matches[0];

		foreach ( rh_get_point_source_ref_keys( $post_id ) as $key ) {
			if ( 0 === strpos( $key, 'atvr:' ) && 'atvr:' . $facility_id !== $key ) {
				return new WP_Error( 'rh_atvr_public_dgas_existing_atvr_conflict', sprintf( 'ATVR facility %s address matched post %d, but it already has another ATVR ref %s.', $facility_id, $post_id, $key ) );
			}
		}

		return $post_id;
	}

	return 0;
}

function rh_prepare_atvr_vaatc_public_dgas_service_item( $item, $index, $category, $whitelist ) {
	if ( ! is_array( $item ) ) {
		return new WP_Error( 'rh_atvr_public_dgas_record_type', sprintf( 'Record #%d is not an object.', $index + 1 ) );
	}

	$facility_id = trim( (string) ( $item['atvr_facility_id'] ?? '' ) );

	if ( '' === $facility_id ) {
		return new WP_Error( 'rh_atvr_public_dgas_facility_missing', sprintf( 'Record #%d has empty facility ID.', $index + 1 ) );
	}

	if ( empty( $whitelist[ $facility_id ] ) ) {
		return new WP_Error( 'rh_atvr_public_dgas_not_whitelisted', sprintf( 'Record #%d facility %s is not in vaatc-public-dgas.json.', $index + 1, $facility_id ) );
	}

	$public_facility = $whitelist[ $facility_id ];
	$lat             = $item['lat'] ?? null;
	$lng             = $item['lng'] ?? null;

	if ( ! is_numeric( $lat ) || ! is_numeric( $lng ) || ! rh_is_lithuania_wgs84( $lat, $lng ) ) {
		return new WP_Error( 'rh_atvr_public_dgas_coordinates', sprintf( 'Facility %s has invalid or non-Lithuania coordinates.', $facility_id ) );
	}

	if ( strtoupper( trim( (string) ( $item['category'] ?? '' ) ) ) !== $category ) {
		return new WP_Error( 'rh_atvr_public_dgas_category', sprintf( 'Facility %s has unexpected category.', $facility_id ) );
	}

	if ( '181705485' !== trim( (string) ( $item['operator_legal_code'] ?? '' ) ) ) {
		return new WP_Error( 'rh_atvr_public_dgas_operator', sprintf( 'Facility %s has unexpected operator legal code.', $facility_id ) );
	}

	$statuses = rh_atvr_vaatc_snapshot_string_list( is_array( $item['status'] ?? null ) ? $item['status'] : array( $item['status'] ?? '' ) );

	if ( empty( $statuses ) || array_diff( $statuses, array( 'Patvirtinta' ) ) ) {
		return new WP_Error( 'rh_atvr_public_dgas_status', sprintf( 'Facility %s has non-approved status.', $facility_id ) );
	}

	$waste_names    = is_array( $item['waste_names'] ?? null ) ? $item['waste_names'] : array();
	$valid_from     = is_array( $item['valid_from'] ?? null ) ? $item['valid_from'] : array();
	$valid_until    = is_array( $item['valid_until'] ?? null ) ? $item['valid_until'] : array();
	$public_address = trim( (string) $public_facility['public_address'] );
	$snapshot_public_address = trim( (string) ( $item['public_address'] ?? '' ) );
	$warnings = array();
	$materials = $category;

	if ( '' !== $snapshot_public_address && $snapshot_public_address !== $public_address ) {
		$warnings[] = sprintf( 'Facility %s snapshot public address differs from canonical whitelist address.', $facility_id );
	}

	if ( 'BATTERIES' === $category ) {
		$household_codes = rh_atvr_vaatc_snapshot_string_list( $item['household_battery_codes'] ?? array() );
		$accum_codes     = rh_atvr_vaatc_snapshot_string_list( $item['additional_accumulator_codes'] ?? array() );

		if ( empty( $household_codes ) || array_diff( $household_codes, array( '20 01 33', '20 01 34' ) ) ) {
			return new WP_Error( 'rh_atvr_public_dgas_battery_codes', sprintf( 'Facility %s has unexpected household battery codes.', $facility_id ) );
		}

		if ( array_diff( $accum_codes, array( '16 06 01', '16 06 02', '16 06 03', '16 06 04', '16 06 05' ) ) ) {
			return new WP_Error( 'rh_atvr_public_dgas_accumulator_codes', sprintf( 'Facility %s has unexpected accumulator codes.', $facility_id ) );
		}

		$service_ref = array(
			'household_battery_codes' => $household_codes,
			'additional_accumulator_codes' => $accum_codes,
			'waste_names' => $waste_names,
			'valid_from' => $valid_from,
			'valid_until' => $valid_until,
			'operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'source_dataset' => 'ATVR dataset 3840',
			'license' => 'CC BY 4.0',
		);
		$private_meta = array(
			'point_atvr_batteries_facility_id' => $facility_id,
			'point_atvr_batteries_household_codes' => implode( "\n", $household_codes ),
			'point_atvr_batteries_accumulator_codes' => implode( "\n", $accum_codes ),
			'point_atvr_batteries_waste_names' => wp_json_encode( $waste_names, JSON_UNESCAPED_UNICODE ),
			'point_atvr_batteries_operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'point_atvr_batteries_operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'point_atvr_batteries_status' => implode( "\n", $statuses ),
			'point_atvr_batteries_raw_address' => trim( (string) ( $item['address'] ?? ( $item['atvr_address'] ?? '' ) ) ),
			'point_atvr_batteries_lat' => (string) (float) $lat,
			'point_atvr_batteries_lng' => (string) (float) $lng,
			'point_atvr_batteries_source_dataset' => 'ATVR dataset 3840',
			'point_atvr_batteries_license' => 'CC BY 4.0',
		);
		$codes = array_values( array_unique( array_merge( $household_codes, $accum_codes ) ) );
		sort( $codes );
	} elseif ( 'ELECTRONICS' === $category ) {
		$codes = rh_atvr_vaatc_snapshot_string_list( $item['electronics_codes'] ?? array() );

		if ( empty( $codes ) || array_diff( $codes, array( '20 01 23', '20 01 35', '20 01 36' ) ) ) {
			return new WP_Error( 'rh_atvr_public_dgas_electronics_codes', sprintf( 'Facility %s has unexpected electronics waste codes.', $facility_id ) );
		}

		$service_ref = array(
			'electronics_codes' => $codes,
			'waste_names' => $waste_names,
			'valid_from' => $valid_from,
			'valid_until' => $valid_until,
			'operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'source_dataset' => 'ATVR dataset 3840',
			'license' => 'CC BY 4.0',
		);
		$private_meta = array(
			'point_atvr_electronics_facility_id' => $facility_id,
			'point_atvr_electronics_codes' => implode( "\n", $codes ),
			'point_atvr_electronics_waste_names' => wp_json_encode( $waste_names, JSON_UNESCAPED_UNICODE ),
			'point_atvr_electronics_operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'point_atvr_electronics_operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'point_atvr_electronics_status' => implode( "\n", $statuses ),
			'point_atvr_electronics_raw_address' => trim( (string) ( $item['address'] ?? ( $item['atvr_address'] ?? '' ) ) ),
			'point_atvr_electronics_lat' => (string) (float) $lat,
			'point_atvr_electronics_lng' => (string) (float) $lng,
			'point_atvr_electronics_source_dataset' => 'ATVR dataset 3840',
			'point_atvr_electronics_license' => 'CC BY 4.0',
		);
	} elseif ( 'LAMPS' === $category ) {
		$codes = rh_atvr_vaatc_snapshot_string_list( $item['lamp_codes'] ?? array() );

		if ( empty( $codes ) || array_diff( $codes, rh_atvr_vaatc_lamp_waste_codes() ) ) {
			return new WP_Error( 'rh_atvr_public_dgas_lamp_codes', sprintf( 'Facility %s has unexpected lamp waste codes.', $facility_id ) );
		}

		$service_ref = array(
			'lamp_codes' => $codes,
			'waste_names' => $waste_names,
			'valid_from' => $valid_from,
			'valid_until' => $valid_until,
			'operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'source_dataset' => 'ATVR dataset 3840',
			'license' => 'CC BY 4.0',
			'semantic_note' => 'ATVR code 20 01 21 confirms fluorescent and mercury-containing lamps; it does not by itself confirm LED, incandescent, or halogen lamp acceptance.',
		);
		$private_meta = array(
			'point_atvr_lamps_facility_id' => $facility_id,
			'point_atvr_lamps_codes' => implode( "\n", $codes ),
			'point_atvr_lamps_waste_names' => wp_json_encode( $waste_names, JSON_UNESCAPED_UNICODE ),
			'point_atvr_lamps_valid_from' => wp_json_encode( $valid_from, JSON_UNESCAPED_UNICODE ),
			'point_atvr_lamps_valid_until' => wp_json_encode( $valid_until, JSON_UNESCAPED_UNICODE ),
			'point_atvr_lamps_operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'point_atvr_lamps_operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'point_atvr_lamps_status' => implode( "\n", $statuses ),
			'point_atvr_lamps_raw_address' => trim( (string) ( $item['address'] ?? ( $item['atvr_address'] ?? '' ) ) ),
			'point_atvr_lamps_lat' => (string) (float) $lat,
			'point_atvr_lamps_lng' => (string) (float) $lng,
			'point_atvr_lamps_source_file' => trim( (string) ( $item['source_file'] ?? 'atvr-patvirtinta-atlieka.csv' ) ),
			'point_atvr_lamps_source_dataset' => 'ATVR dataset 3840',
			'point_atvr_lamps_license' => 'CC BY 4.0',
			'point_atvr_lamps_semantic_note' => '20 01 21 confirms fluorescent and mercury-containing lamps only.',
		);
	} elseif ( 'HAZARDOUS' === $category ) {
		$codes            = rh_atvr_vaatc_snapshot_string_list( $item['hazardous_codes'] ?? array() );
		$diagnostic_codes = rh_atvr_vaatc_snapshot_string_list( $item['diagnostic_codes_found'] ?? array() );

		if ( empty( $codes ) || array_diff( $codes, array( '20 01 13', '20 01 14', '20 01 15', '20 01 19', '20 01 27', '20 01 29' ) ) ) {
			return new WP_Error( 'rh_atvr_public_dgas_hazardous_codes', sprintf( 'Facility %s has unexpected hazardous waste codes.', $facility_id ) );
		}

		if ( array_diff( $diagnostic_codes, array( '15 01 10', '15 02 02' ) ) ) {
			return new WP_Error( 'rh_atvr_public_dgas_hazardous_diagnostic_codes', sprintf( 'Facility %s has unexpected hazardous diagnostic codes.', $facility_id ) );
		}

		$service_ref = array(
			'hazardous_codes' => $codes,
			'diagnostic_codes' => $diagnostic_codes,
			'waste_names' => $waste_names,
			'valid_from' => $valid_from,
			'valid_until' => $valid_until,
			'operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'source_dataset' => 'ATVR dataset 3840',
			'license' => 'CC BY 4.0',
		);
		$private_meta = array(
			'point_atvr_hazardous_facility_id' => $facility_id,
			'point_atvr_hazardous_codes' => implode( "\n", $codes ),
			'point_atvr_hazardous_diagnostic_codes' => implode( "\n", $diagnostic_codes ),
			'point_atvr_hazardous_waste_names' => wp_json_encode( $waste_names, JSON_UNESCAPED_UNICODE ),
			'point_atvr_hazardous_valid_from' => wp_json_encode( $valid_from, JSON_UNESCAPED_UNICODE ),
			'point_atvr_hazardous_valid_until' => wp_json_encode( $valid_until, JSON_UNESCAPED_UNICODE ),
			'point_atvr_hazardous_operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'point_atvr_hazardous_operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'point_atvr_hazardous_status' => implode( "\n", $statuses ),
			'point_atvr_hazardous_raw_address' => trim( (string) ( $item['address'] ?? ( $item['atvr_address'] ?? '' ) ) ),
			'point_atvr_hazardous_lat' => (string) (float) $lat,
			'point_atvr_hazardous_lng' => (string) (float) $lng,
			'point_atvr_hazardous_source_file' => trim( (string) ( $item['source_file'] ?? 'atvr-patvirtinta-atlieka.csv' ) ),
			'point_atvr_hazardous_source_dataset' => 'ATVR dataset 3840',
			'point_atvr_hazardous_license' => 'CC BY 4.0',
		);
	} elseif ( 'TIRES' === $category ) {
		$codes = rh_atvr_vaatc_snapshot_string_list( $item['tire_codes'] ?? array() );

		if ( empty( $codes ) || array_diff( $codes, array( '16 01 03' ) ) ) {
			return new WP_Error( 'rh_atvr_public_dgas_tire_codes', sprintf( 'Facility %s has unexpected tire waste codes.', $facility_id ) );
		}

		$service_ref = array(
			'tire_codes' => $codes,
			'waste_names' => $waste_names,
			'valid_from' => $valid_from,
			'valid_until' => $valid_until,
			'operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'source_dataset' => 'ATVR dataset 3840',
			'license' => 'CC BY 4.0',
		);
		$private_meta = array(
			'point_atvr_tires_facility_id' => $facility_id,
			'point_atvr_tires_codes' => implode( "\n", $codes ),
			'point_atvr_tires_waste_names' => wp_json_encode( $waste_names, JSON_UNESCAPED_UNICODE ),
			'point_atvr_tires_valid_from' => wp_json_encode( $valid_from, JSON_UNESCAPED_UNICODE ),
			'point_atvr_tires_valid_until' => wp_json_encode( $valid_until, JSON_UNESCAPED_UNICODE ),
			'point_atvr_tires_operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'point_atvr_tires_operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'point_atvr_tires_status' => implode( "\n", $statuses ),
			'point_atvr_tires_raw_address' => trim( (string) ( $item['address'] ?? ( $item['atvr_address'] ?? '' ) ) ),
			'point_atvr_tires_lat' => (string) (float) $lat,
			'point_atvr_tires_lng' => (string) (float) $lng,
			'point_atvr_tires_source_file' => trim( (string) ( $item['source_file'] ?? 'atvr-patvirtinta-atlieka.csv' ) ),
			'point_atvr_tires_source_dataset' => 'ATVR dataset 3840',
			'point_atvr_tires_license' => 'CC BY 4.0',
		);
	} elseif ( 'CONSTRUCTION' === $category ) {
		$approved_codes = array( '17 01 01', '17 01 02', '17 01 03', '17 01 07', '17 02 01', '17 02 02', '17 02 03', '17 04 01', '17 04 02', '17 04 03', '17 04 04', '17 04 05', '17 04 06', '17 04 07', '17 06 04', '17 08 02', '17 09 04' );
		$excluded_codes = array( '17 02 04', '17 05 06', '17 06 01', '17 06 03', '17 06 05', '17 08 01' );
		$codes          = rh_atvr_vaatc_snapshot_string_list( $item['construction_codes'] ?? array() );
		$excluded_found = rh_atvr_vaatc_snapshot_string_list( $item['excluded_construction_codes_found'] ?? array() );
		$metal_codes    = rh_atvr_vaatc_construction_matched_metal_codes( $codes );

		if ( empty( $codes ) || array_diff( $codes, $approved_codes ) ) {
			return new WP_Error( 'rh_atvr_public_dgas_construction_codes', sprintf( 'Facility %s has unexpected construction waste codes.', $facility_id ) );
		}

		if ( array_intersect( $codes, $excluded_codes ) ) {
			return new WP_Error( 'rh_atvr_public_dgas_construction_excluded_codes', sprintf( 'Facility %s includes excluded construction waste codes.', $facility_id ) );
		}

		if ( array_diff( $excluded_found, $excluded_codes ) ) {
			return new WP_Error( 'rh_atvr_public_dgas_construction_excluded_found', sprintf( 'Facility %s has unexpected excluded construction diagnostic codes.', $facility_id ) );
		}

		$service_ref = array(
			'construction_codes' => $codes,
			'construction_waste_names' => rh_atvr_vaatc_snapshot_string_list( $item['construction_waste_names'] ?? array() ),
			'waste_names' => $waste_names,
			'valid_from' => $valid_from,
			'valid_until' => $valid_until,
			'operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'source_dataset' => 'ATVR dataset 3840',
			'license' => 'CC BY 4.0',
		);
		$private_meta = array(
			'point_atvr_construction_facility_id' => $facility_id,
			'point_atvr_construction_codes' => implode( "\n", $codes ),
			'point_atvr_construction_waste_names' => wp_json_encode( $waste_names, JSON_UNESCAPED_UNICODE ),
			'point_atvr_construction_valid_from' => wp_json_encode( $valid_from, JSON_UNESCAPED_UNICODE ),
			'point_atvr_construction_valid_until' => wp_json_encode( $valid_until, JSON_UNESCAPED_UNICODE ),
			'point_atvr_construction_excluded_codes_found' => implode( "\n", $excluded_found ),
			'point_atvr_construction_operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'point_atvr_construction_operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'point_atvr_construction_status' => implode( "\n", $statuses ),
			'point_atvr_construction_raw_address' => trim( (string) ( $item['address'] ?? ( $item['atvr_address'] ?? '' ) ) ),
			'point_atvr_construction_lat' => (string) (float) $lat,
			'point_atvr_construction_lng' => (string) (float) $lng,
			'point_atvr_construction_source_file' => trim( (string) ( $item['source_file'] ?? 'atvr-patvirtinta-atlieka.csv' ) ),
			'point_atvr_construction_source_dataset' => 'ATVR dataset 3840',
			'point_atvr_construction_license' => 'CC BY 4.0',
		);

		if ( ! empty( $metal_codes ) && rh_atvr_vaatc_public_dgas_is_vilnius_city_facility( $item, $public_facility ) ) {
			$materials = rh_merge_point_material_lines( $materials, 'METAL' );
			$service_ref['derived_capabilities'] = array(
				'METAL' => array(
					'waste_codes' => $metal_codes,
					'source_service' => 'CONSTRUCTION',
					'source_dataset' => 'ATVR dataset 3840',
					'source_file' => trim( (string) ( $item['source_file'] ?? 'atvr-patvirtinta-atlieka.csv' ) ),
					'derivation' => 'Confirmed 17 04 metal waste codes on a whitelisted public Vilnius DGAS facility.',
				),
			);
			$private_meta['point_atvr_metal_facility_id'] = $facility_id;
			$private_meta['point_atvr_metal_codes'] = implode( "\n", $metal_codes );
			$private_meta['point_atvr_metal_source_service'] = 'CONSTRUCTION';
			$private_meta['point_atvr_metal_source_dataset'] = 'ATVR dataset 3840';
			$private_meta['point_atvr_metal_source_file'] = trim( (string) ( $item['source_file'] ?? 'atvr-patvirtinta-atlieka.csv' ) );
			$private_meta['point_atvr_metal_license'] = 'CC BY 4.0';
		}
	} elseif ( 'COOKING_OIL' === $category ) {
		$code = rh_normalize_waste_code( $item['waste_code'] ?? '' );

		if ( '20 01 25' !== $code ) {
			return new WP_Error( 'rh_atvr_public_dgas_cooking_oil_code', sprintf( 'Facility %s has unexpected cooking oil waste code.', $facility_id ) );
		}

		$codes = array( '20 01 25' );
		$service_ref = array(
			'waste_code' => '20 01 25',
			'waste_name' => trim( (string) ( $item['waste_name'] ?? 'maistinis aliejus ir riebalai' ) ),
			'waste_names' => $waste_names,
			'valid_from' => $valid_from,
			'valid_until' => $valid_until,
			'operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'source_dataset' => 'ATVR dataset 3840',
			'license' => 'CC BY 4.0',
		);
		$private_meta = array(
			'point_atvr_cooking_oil_facility_id' => $facility_id,
			'point_atvr_cooking_oil_code' => '20 01 25',
			'point_atvr_cooking_oil_waste_name' => trim( (string) ( $item['waste_name'] ?? 'maistinis aliejus ir riebalai' ) ),
			'point_atvr_cooking_oil_waste_names' => wp_json_encode( $waste_names, JSON_UNESCAPED_UNICODE ),
			'point_atvr_cooking_oil_valid_from' => wp_json_encode( $valid_from, JSON_UNESCAPED_UNICODE ),
			'point_atvr_cooking_oil_valid_until' => wp_json_encode( $valid_until, JSON_UNESCAPED_UNICODE ),
			'point_atvr_cooking_oil_operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'point_atvr_cooking_oil_operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'point_atvr_cooking_oil_status' => implode( "\n", $statuses ),
			'point_atvr_cooking_oil_raw_address' => trim( (string) ( $item['address'] ?? ( $item['atvr_address'] ?? '' ) ) ),
			'point_atvr_cooking_oil_lat' => (string) (float) $lat,
			'point_atvr_cooking_oil_lng' => (string) (float) $lng,
			'point_atvr_cooking_oil_source_file' => trim( (string) ( $item['source_file'] ?? 'atvr-patvirtinta-atlieka.csv' ) ),
			'point_atvr_cooking_oil_source_dataset' => 'ATVR dataset 3840',
			'point_atvr_cooking_oil_license' => 'CC BY 4.0',
		);
	} elseif ( 'PAPER' === $category ) {
		$codes = rh_atvr_vaatc_snapshot_string_list( $item['paper_codes'] ?? array() );

		if ( empty( $codes ) || array_diff( $codes, array( '15 01 01', '20 01 01' ) ) ) {
			return new WP_Error( 'rh_atvr_public_dgas_paper_codes', sprintf( 'Facility %s has unexpected paper waste codes.', $facility_id ) );
		}

		$service_ref = array(
			'paper_codes' => $codes,
			'waste_names' => $waste_names,
			'valid_from' => $valid_from,
			'valid_until' => $valid_until,
			'operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'source_dataset' => 'ATVR dataset 3840',
			'license' => 'CC BY 4.0',
		);
		$private_meta = array(
			'point_atvr_paper_facility_id' => $facility_id,
			'point_atvr_paper_codes' => implode( "\n", $codes ),
			'point_atvr_paper_waste_names' => wp_json_encode( $waste_names, JSON_UNESCAPED_UNICODE ),
			'point_atvr_paper_valid_from' => wp_json_encode( $valid_from, JSON_UNESCAPED_UNICODE ),
			'point_atvr_paper_valid_until' => wp_json_encode( $valid_until, JSON_UNESCAPED_UNICODE ),
			'point_atvr_paper_operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
			'point_atvr_paper_operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
			'point_atvr_paper_status' => implode( "\n", $statuses ),
			'point_atvr_paper_raw_address' => trim( (string) ( $item['address'] ?? ( $item['atvr_address'] ?? '' ) ) ),
			'point_atvr_paper_lat' => (string) (float) $lat,
			'point_atvr_paper_lng' => (string) (float) $lng,
			'point_atvr_paper_source_file' => trim( (string) ( $item['source_file'] ?? 'atvr-patvirtinta-atlieka.csv' ) ),
			'point_atvr_paper_source_dataset' => 'ATVR dataset 3840',
			'point_atvr_paper_license' => 'CC BY 4.0',
		);
	} else {
		return new WP_Error( 'rh_atvr_public_dgas_category_unknown', sprintf( 'Unsupported ATVR / VAATC service category: %s.', $category ) );
	}

	$source_ref = array(
		'source' => 'atvr',
		'dataset' => 'PatvirtintaAtlieka',
		'facility_id' => $facility_id,
		'operator' => trim( (string) ( $item['operator'] ?? 'VAATC' ) ),
		'operator_legal_code' => trim( (string) ( $item['operator_legal_code'] ?? '' ) ),
		'status' => $statuses,
		'address' => $public_address,
		'raw_address' => trim( (string) ( $item['address'] ?? ( $item['atvr_address'] ?? '' ) ) ),
		'lat' => (float) $lat,
		'lng' => (float) $lng,
		'source_dataset' => 'ATVR dataset 3840',
		'source_file' => 'atvr-patvirtinta-atlieka.csv',
		'provider' => 'Aplinkos apsaugos agentūra',
		'license' => 'CC BY 4.0',
		'public_facility_whitelist' => 'vaatc-public-dgas.json',
		'services' => array(
			$category => $service_ref,
		),
	);

	$existing_id = rh_find_atvr_public_dgas_point_id( $facility_id, $public_address );

	if ( is_wp_error( $existing_id ) ) {
		return $existing_id;
	}

	return array(
		'post_id' => (int) $existing_id,
		'import_id' => 'atvr:' . $facility_id,
		'facility_id' => $facility_id,
		'title' => $public_address,
		'address' => $public_address,
		'atvr_address' => trim( (string) ( $item['address'] ?? ( $item['atvr_address'] ?? '' ) ) ),
		'atvr_name' => trim( (string) ( $item['atvr_name'] ?? ( $public_facility['atvr_name'] ?? '' ) ) ),
		'lat' => (string) (float) $lat,
		'lng' => (string) (float) $lng,
		'type' => 'site',
		'materials' => $materials,
		'provider' => 'Aplinkos apsaugos agentūra / ATVR',
		'source' => 'atvr',
		'source_url' => 'https://data.gov.lt/datasets/3840/',
		'reason' => sprintf( 'ATVR dataset 3840: confirmed PUBLIC VAATC DGAS facility in vaatc-public-dgas.json with %s waste codes.', $category ),
		'codes' => $codes,
		'warnings' => $warnings,
		'source_ref' => $source_ref,
		'private_meta' => $private_meta,
	);
}

function rh_read_atvr_vaatc_public_dgas_service_snapshot( $category, $file_path = '' ) {
	$category  = strtoupper( trim( (string) $category ) );

	if ( 'PAPER' === $category && ! $file_path ) {
		return rh_read_atvr_vaatc_paper_snapshot();
	}

	if ( 'LAMPS' === $category && ! $file_path ) {
		return rh_read_atvr_vaatc_lamps_snapshot();
	}

	if ( ! $file_path ) {
		if ( 'BATTERIES' === $category ) {
			$file_path = rh_atvr_vaatc_batteries_snapshot_file_path();
		} elseif ( 'HAZARDOUS' === $category ) {
			$file_path = rh_atvr_vaatc_hazardous_snapshot_file_path();
		} elseif ( 'TIRES' === $category ) {
			$file_path = rh_atvr_vaatc_tires_snapshot_file_path();
		} elseif ( 'CONSTRUCTION' === $category ) {
			$file_path = rh_atvr_vaatc_construction_snapshot_file_path();
		} elseif ( 'COOKING_OIL' === $category ) {
			$file_path = rh_atvr_vaatc_cooking_oil_snapshot_file_path();
		} elseif ( 'PAPER' === $category ) {
			$file_path = rh_atvr_vaatc_paper_snapshot_file_path();
		} else {
			$file_path = rh_atvr_vaatc_electronics_snapshot_file_path();
		}
	}

	if ( '' === $file_path || ! file_exists( $file_path ) ) {
		return new WP_Error( 'rh_atvr_public_dgas_snapshot_missing_file', sprintf( 'Файл snapshot для %s не найден.', $category ) );
	}

	$whitelist = rh_read_atvr_vaatc_public_dgas_whitelist();

	if ( is_wp_error( $whitelist ) ) {
		return $whitelist;
	}

	$raw = file_get_contents( $file_path );

	if ( false === $raw || '' === trim( $raw ) ) {
		return new WP_Error( 'rh_atvr_public_dgas_snapshot_empty_file', sprintf( 'Snapshot ATVR / VAATC %s пустой или не читается.', $category ) );
	}

	$data = json_decode( $raw, true );

	if ( ! is_array( $data ) || ! isset( $data['items'] ) || ! is_array( $data['items'] ) ) {
		return new WP_Error( 'rh_atvr_public_dgas_snapshot_bad_json', sprintf( 'Snapshot ATVR / VAATC %s не содержит массив items.', $category ) );
	}

	$stats = array(
		'file_exists' => true,
		'file_path' => $file_path,
		'file_mtime' => filemtime( $file_path ),
		'file_mtime_label' => date_i18n( get_option( 'date_format' ) . ' H:i', filemtime( $file_path ) ),
		'records' => count( $data['items'] ),
		'whitelisted_public_dgas' => (int) $whitelist['count'],
		'valid' => 0,
		'invalid' => 0,
		'matched_existing_points' => 0,
		'new_physical_points' => 0,
		'skipped_not_whitelisted' => 0,
		'skipped' => 0,
		'errors' => array(),
		'warnings' => array(),
		'points_data' => array(),
		'metadata' => isset( $data['metadata'] ) && is_array( $data['metadata'] ) ? $data['metadata'] : array(),
		'whitelist_metadata' => $whitelist['metadata'],
	);
	$seen  = array();

	foreach ( $data['items'] as $index => $item ) {
		$prepared = rh_prepare_atvr_vaatc_public_dgas_service_item( $item, $index, $category, $whitelist['items'] );

		if ( is_wp_error( $prepared ) ) {
			$stats['invalid']++;
			$stats['skipped']++;

			if ( 'rh_atvr_public_dgas_not_whitelisted' === $prepared->get_error_code() ) {
				$stats['skipped_not_whitelisted']++;
			}

			$stats['errors'][] = $prepared->get_error_message();
			continue;
		}

		if ( isset( $seen[ $prepared['facility_id'] ] ) ) {
			$stats['invalid']++;
			$stats['skipped']++;
			$stats['errors'][] = sprintf( 'Snapshot has duplicate facility ID: %s.', $prepared['facility_id'] );
			continue;
		}

		$seen[ $prepared['facility_id'] ] = true;
		$stats['valid']++;

		if ( $prepared['post_id'] ) {
			$stats['matched_existing_points']++;
		} else {
			$stats['new_physical_points']++;
		}

		foreach ( $prepared['warnings'] as $warning ) {
			$stats['warnings'][] = $warning;
		}

		$stats['points_data'][] = $prepared;
	}

	if ( $stats['errors'] ) {
		return new WP_Error( 'rh_atvr_public_dgas_snapshot_preflight_failed', sprintf( 'Preflight ATVR / VAATC %s не пройден: %s', strtolower( $category ), implode( ' ', array_slice( $stats['errors'], 0, 8 ) ) ) );
	}

	return $stats;
}

function rh_point_has_atvr_facility_ref( $post_id, $facility_id ) {
	$facility_id = trim( (string) $facility_id );

	if ( '' === $facility_id ) {
		return false;
	}

	foreach ( rh_get_point_source_ref_keys( (int) $post_id ) as $key ) {
		if ( 'atvr:' . $facility_id === $key ) {
			return true;
		}
	}

	$meta_keys = array(
		'point_atvr_facility_id',
		'point_atvr_electronics_facility_id',
		'point_atvr_batteries_facility_id',
		'point_atvr_hazardous_facility_id',
		'point_atvr_tires_facility_id',
		'point_atvr_construction_facility_id',
		'point_atvr_cooking_oil_facility_id',
		'point_atvr_paper_facility_id',
	);

	foreach ( $meta_keys as $meta_key ) {
		if ( $facility_id === trim( (string) get_post_meta( (int) $post_id, $meta_key, true ) ) ) {
			return true;
		}
	}

	return false;
}

function rh_atvr_lks_point_to_wgs84( $value ) {
	if ( ! preg_match( '/POINT\s*\(\s*([0-9.,]+)\s*;\s*([0-9.,]+)\s*\)/i', (string) $value, $matches ) ) {
		return new WP_Error( 'rh_atvr_lks_point', 'ATVR: invalid LKS point.' );
	}

	$northing = (float) str_replace( ',', '.', $matches[1] );
	$easting  = (float) str_replace( ',', '.', $matches[2] );

	return rh_lks94_to_wgs84( $northing, $easting );
}

function rh_atvr_snapshot_add_value( &$target, $key, $value ) {
	$key   = trim( (string) $key );
	$value = trim( (string) $value );

	if ( '' === $key || '' === $value ) {
		return;
	}

	if ( ! isset( $target[ $key ] ) || ! is_array( $target[ $key ] ) ) {
		$target[ $key ] = array();
	}

	if ( ! in_array( $value, $target[ $key ], true ) ) {
		$target[ $key ][] = $value;
		sort( $target[ $key ] );
	}
}

function rh_read_atvr_vaatc_lamps_snapshot( $file_path = '' ) {
	if ( $file_path ) {
		return rh_read_atvr_vaatc_public_dgas_service_snapshot( 'LAMPS', $file_path );
	}

	$csv_path = rh_atvr_vaatc_lamps_source_csv_file_path();

	if ( '' === $csv_path || ! file_exists( $csv_path ) || ! is_readable( $csv_path ) ) {
		return new WP_Error( 'rh_atvr_public_dgas_lamps_csv_missing', 'Файл wp-content/uploads/imports/atvr-patvirtinta-atlieka.csv не найден или не читается.' );
	}

	$whitelist = rh_read_atvr_vaatc_public_dgas_whitelist();

	if ( is_wp_error( $whitelist ) ) {
		return $whitelist;
	}

	$handle = fopen( $csv_path, 'rb' );

	if ( ! $handle ) {
		return new WP_Error( 'rh_atvr_public_dgas_lamps_csv_open', 'Не удалось открыть atvr-patvirtinta-atlieka.csv.' );
	}

	$headers = fgetcsv( $handle );

	if ( ! is_array( $headers ) || empty( $headers ) ) {
		fclose( $handle );
		return new WP_Error( 'rh_atvr_public_dgas_lamps_csv_headers', 'Не удалось прочитать заголовки atvr-patvirtinta-atlieka.csv.' );
	}

	$headers    = array_map( 'trim', $headers );
	$headers[0] = preg_replace( '/^\xEF\xBB\xBF/', '', $headers[0] );
	$lamp_codes = rh_atvr_vaatc_lamp_waste_codes();
	$items      = array();
	$errors     = array();

	while ( false !== ( $values = fgetcsv( $handle ) ) ) {
		if ( count( $values ) === 1 && '' === trim( (string) $values[0] ) ) {
			continue;
		}

		$row = array();

		foreach ( $headers as $index => $header ) {
			$row[ $header ] = isset( $values[ $index ] ) ? trim( (string) $values[ $index ] ) : '';
		}

		$facility_id = trim( (string) ( $row['tvarkymo_vietos_numeris_atvr_sistemoje'] ?? '' ) );
		$code        = rh_normalize_waste_code( $row['atliekos_kodas'] ?? '' );

		if ( '' === $facility_id || ! isset( $whitelist['items'][ $facility_id ] ) || ! in_array( $code, $lamp_codes, true ) ) {
			continue;
		}

		if ( '181705485' !== trim( (string) ( $row['tvarkytojo_juridinio_asmens_kodas'] ?? '' ) ) ) {
			continue;
		}

		if ( 'Patvirtinta' !== trim( (string) ( $row['tvarkymo_vietos_busena'] ?? '' ) ) ) {
			continue;
		}

		$valid_until = trim( (string) ( $row['iki_kada_atliekos_patvirtintos'] ?? '' ) );

		if ( '' !== $valid_until ) {
			$valid_until_ts = strtotime( $valid_until );

			if ( ! $valid_until_ts || $valid_until_ts < current_time( 'timestamp' ) ) {
				continue;
			}
		}

		$public_facility = $whitelist['items'][ $facility_id ];
		$existing_id     = rh_find_atvr_public_dgas_point_id( $facility_id, $public_facility['public_address'] );

		if ( is_wp_error( $existing_id ) ) {
			$errors[] = $existing_id->get_error_message();
			continue;
		}

		if ( ! isset( $items[ $facility_id ] ) ) {
			$coords = rh_atvr_lks_point_to_wgs84( $row['tvarkymo_vietos_koordinates_lks'] ?? '' );
			$lat    = isset( $public_facility['lat'] ) ? (float) $public_facility['lat'] : null;
			$lng    = isset( $public_facility['lng'] ) ? (float) $public_facility['lng'] : null;

			if ( ! is_wp_error( $coords ) && rh_is_lithuania_wgs84( $coords['lat'], $coords['lng'] ) ) {
				$lat = (float) $coords['lat'];
				$lng = (float) $coords['lng'];
			}

			$items[ $facility_id ] = array(
				'atvr_facility_id' => $facility_id,
				'atvr_name' => trim( (string) ( $row['tvarkymo_vietos_pavadinimas'] ?? ( $public_facility['atvr_name'] ?? '' ) ) ),
				'address' => trim( (string) ( $row['tvarkymo_vietos_adresas'] ?? ( $public_facility['atvr_address'] ?? '' ) ) ),
				'atvr_address' => trim( (string) ( $row['tvarkymo_vietos_adresas'] ?? ( $public_facility['atvr_address'] ?? '' ) ) ),
				'public_address' => trim( (string) $public_facility['public_address'] ),
				'lat' => $lat,
				'lng' => $lng,
				'category' => 'LAMPS',
				'operator' => 'VAATC',
				'operator_legal_code' => '181705485',
				'source' => 'atvr',
				'source_dataset' => 'ATVR dataset 3840',
				'source_file' => 'atvr-patvirtinta-atlieka.csv',
				'provider' => 'Aplinkos apsaugos agentūra',
				'license' => 'CC BY 4.0',
				'public_facility_whitelist' => 'vaatc-public-dgas.json',
				'status' => array(),
				'original_lks' => trim( (string) ( $row['tvarkymo_vietos_koordinates_lks'] ?? '' ) ),
				'coordinate_accuracy' => trim( (string) ( $row['tvarkymo_vietos_tikslumas_balais'] ?? '' ) ),
				'waste_names' => array(),
				'valid_from' => array(),
				'valid_until' => array(),
				'lamp_codes' => array(),
			);
		}

		if ( ! in_array( 'Patvirtinta', $items[ $facility_id ]['status'], true ) ) {
			$items[ $facility_id ]['status'][] = 'Patvirtinta';
		}

		if ( ! in_array( $code, $items[ $facility_id ]['lamp_codes'], true ) ) {
			$items[ $facility_id ]['lamp_codes'][] = $code;
			sort( $items[ $facility_id ]['lamp_codes'] );
		}

		$items[ $facility_id ]['waste_names'][ $code ] = trim( (string) ( $row['atliekos_pavadinimas'] ?? '' ) );
		rh_atvr_snapshot_add_value( $items[ $facility_id ]['valid_from'], $code, $row['nuo_kada_atliekos_patvirtintos'] ?? '' );
		rh_atvr_snapshot_add_value( $items[ $facility_id ]['valid_until'], $code, $valid_until );
	}

	fclose( $handle );

	if ( $errors ) {
		return new WP_Error( 'rh_atvr_public_dgas_lamps_preflight_failed', implode( ' ', array_slice( $errors, 0, 8 ) ) );
	}

	ksort( $items );

	$data = array(
		'metadata' => array(
			'source' => 'atvr',
			'source_dataset' => 'ATVR dataset 3840',
			'source_file' => 'atvr-patvirtinta-atlieka.csv',
			'provider' => 'Aplinkos apsaugos agentūra',
			'license' => 'CC BY 4.0',
			'operator' => 'VAATC',
			'operator_legal_code' => '181705485',
			'public_facility_whitelist' => 'vaatc-public-dgas.json',
			'public_dgas_whitelist_count' => (int) $whitelist['count'],
			'category' => 'LAMPS',
			'count' => count( $items ),
			'lamp_codes' => $lamp_codes,
			'semantic_note' => '20 01 21 confirms fluorescent and mercury-containing lamps only.',
		),
		'items' => array_values( $items ),
	);

	$stats = array(
		'file_exists' => true,
		'file_path' => $csv_path,
		'file_mtime' => filemtime( $csv_path ),
		'file_mtime_label' => date_i18n( get_option( 'date_format' ) . ' H:i', filemtime( $csv_path ) ),
		'records' => count( $data['items'] ),
		'whitelisted_public_dgas' => (int) $whitelist['count'],
		'valid' => 0,
		'invalid' => 0,
		'matched_existing_points' => 0,
		'new_physical_points' => 0,
		'skipped_not_whitelisted' => 0,
		'skipped' => 0,
		'errors' => array(),
		'warnings' => array(),
		'points_data' => array(),
		'metadata' => $data['metadata'],
		'whitelist_metadata' => $whitelist['metadata'],
	);
	$seen = array();

	foreach ( $data['items'] as $index => $item ) {
		$prepared = rh_prepare_atvr_vaatc_public_dgas_service_item( $item, $index, 'LAMPS', $whitelist['items'] );

		if ( is_wp_error( $prepared ) ) {
			$stats['invalid']++;
			$stats['skipped']++;
			$stats['errors'][] = $prepared->get_error_message();
			continue;
		}

		if ( isset( $seen[ $prepared['facility_id'] ] ) ) {
			$stats['invalid']++;
			$stats['skipped']++;
			$stats['errors'][] = sprintf( 'Snapshot has duplicate facility ID: %s.', $prepared['facility_id'] );
			continue;
		}

		$seen[ $prepared['facility_id'] ] = true;
		$stats['valid']++;

		if ( $prepared['post_id'] ) {
			$stats['matched_existing_points']++;
		} else {
			$stats['new_physical_points']++;
		}

		foreach ( $prepared['warnings'] as $warning ) {
			$stats['warnings'][] = $warning;
		}

		$stats['points_data'][] = $prepared;
	}

	if ( $stats['errors'] ) {
		return new WP_Error( 'rh_atvr_public_dgas_snapshot_preflight_failed', sprintf( 'Preflight ATVR / VAATC lamps не пройден: %s', implode( ' ', array_slice( $stats['errors'], 0, 8 ) ) ) );
	}

	return $stats;
}

function rh_read_atvr_vaatc_paper_snapshot( $file_path = '' ) {
	if ( $file_path ) {
		return rh_read_atvr_vaatc_public_dgas_service_snapshot( 'PAPER', $file_path );
	}

	$csv_path = rh_atvr_vaatc_paper_source_csv_file_path();

	if ( '' === $csv_path || ! file_exists( $csv_path ) || ! is_readable( $csv_path ) ) {
		return new WP_Error( 'rh_atvr_public_dgas_paper_csv_missing', 'Файл wp-content/uploads/imports/atvr-patvirtinta-atlieka.csv не найден или не читается.' );
	}

	$whitelist = rh_read_atvr_vaatc_public_dgas_whitelist();

	if ( is_wp_error( $whitelist ) ) {
		return $whitelist;
	}

	$handle = fopen( $csv_path, 'rb' );

	if ( ! $handle ) {
		return new WP_Error( 'rh_atvr_public_dgas_paper_csv_open', 'Не удалось открыть atvr-patvirtinta-atlieka.csv.' );
	}

	$headers = fgetcsv( $handle );

	if ( ! is_array( $headers ) || empty( $headers ) ) {
		fclose( $handle );
		return new WP_Error( 'rh_atvr_public_dgas_paper_csv_headers', 'Не удалось прочитать заголовки atvr-patvirtinta-atlieka.csv.' );
	}

	$headers    = array_map( 'trim', $headers );
	$headers[0] = preg_replace( '/^\xEF\xBB\xBF/', '', $headers[0] );
	$paper_codes = array( '15 01 01', '20 01 01' );
	$items       = array();
	$errors      = array();

	while ( false !== ( $values = fgetcsv( $handle ) ) ) {
		if ( count( $values ) === 1 && '' === trim( (string) $values[0] ) ) {
			continue;
		}

		$row = array();

		foreach ( $headers as $index => $header ) {
			$row[ $header ] = isset( $values[ $index ] ) ? trim( (string) $values[ $index ] ) : '';
		}

		$facility_id = trim( (string) ( $row['tvarkymo_vietos_numeris_atvr_sistemoje'] ?? '' ) );
		$code        = rh_normalize_waste_code( $row['atliekos_kodas'] ?? '' );

		if ( '' === $facility_id || ! isset( $whitelist['items'][ $facility_id ] ) || ! in_array( $code, $paper_codes, true ) ) {
			continue;
		}

		if ( '181705485' !== trim( (string) ( $row['tvarkytojo_juridinio_asmens_kodas'] ?? '' ) ) ) {
			continue;
		}

		if ( 'Patvirtinta' !== trim( (string) ( $row['tvarkymo_vietos_busena'] ?? '' ) ) ) {
			continue;
		}

		$valid_until = trim( (string) ( $row['iki_kada_atliekos_patvirtintos'] ?? '' ) );

		if ( '' !== $valid_until ) {
			$valid_until_ts = strtotime( $valid_until );

			if ( ! $valid_until_ts || $valid_until_ts < current_time( 'timestamp' ) ) {
				continue;
			}
		}

		$public_facility = $whitelist['items'][ $facility_id ];
		$existing_id     = rh_find_atvr_public_dgas_point_id( $facility_id, $public_facility['public_address'] );

		if ( is_wp_error( $existing_id ) ) {
			$errors[] = $existing_id->get_error_message();
			continue;
		}

		if (
			! $existing_id
			|| 'publish' !== get_post_status( (int) $existing_id )
			|| 'vilnius' !== trim( (string) get_post_meta( (int) $existing_id, 'point_region_key', true ) )
			|| ! rh_point_has_atvr_facility_ref( (int) $existing_id, $facility_id )
		) {
			continue;
		}

		if ( ! isset( $items[ $facility_id ] ) ) {
			$coords = rh_atvr_lks_point_to_wgs84( $row['tvarkymo_vietos_koordinates_lks'] ?? '' );
			$lat    = isset( $public_facility['lat'] ) ? (float) $public_facility['lat'] : null;
			$lng    = isset( $public_facility['lng'] ) ? (float) $public_facility['lng'] : null;

			if ( ! is_wp_error( $coords ) && rh_is_lithuania_wgs84( $coords['lat'], $coords['lng'] ) ) {
				$lat = (float) $coords['lat'];
				$lng = (float) $coords['lng'];
			}

			$items[ $facility_id ] = array(
				'atvr_facility_id' => $facility_id,
				'atvr_name' => trim( (string) ( $row['tvarkymo_vietos_pavadinimas'] ?? ( $public_facility['atvr_name'] ?? '' ) ) ),
				'address' => trim( (string) ( $row['tvarkymo_vietos_adresas'] ?? ( $public_facility['atvr_address'] ?? '' ) ) ),
				'atvr_address' => trim( (string) ( $row['tvarkymo_vietos_adresas'] ?? ( $public_facility['atvr_address'] ?? '' ) ) ),
				'public_address' => trim( (string) $public_facility['public_address'] ),
				'lat' => $lat,
				'lng' => $lng,
				'category' => 'PAPER',
				'operator' => 'VAATC',
				'operator_legal_code' => '181705485',
				'source' => 'atvr',
				'source_dataset' => 'ATVR dataset 3840',
				'source_file' => 'atvr-patvirtinta-atlieka.csv',
				'provider' => 'Aplinkos apsaugos agentūra',
				'license' => 'CC BY 4.0',
				'public_facility_whitelist' => 'vaatc-public-dgas.json',
				'status' => array(),
				'original_lks' => trim( (string) ( $row['tvarkymo_vietos_koordinates_lks'] ?? '' ) ),
				'coordinate_accuracy' => trim( (string) ( $row['tvarkymo_vietos_tikslumas_balais'] ?? '' ) ),
				'waste_names' => array(),
				'valid_from' => array(),
				'valid_until' => array(),
				'paper_codes' => array(),
			);
		}

		if ( ! in_array( 'Patvirtinta', $items[ $facility_id ]['status'], true ) ) {
			$items[ $facility_id ]['status'][] = 'Patvirtinta';
		}

		if ( ! in_array( $code, $items[ $facility_id ]['paper_codes'], true ) ) {
			$items[ $facility_id ]['paper_codes'][] = $code;
			sort( $items[ $facility_id ]['paper_codes'] );
		}

		$items[ $facility_id ]['waste_names'][ $code ] = trim( (string) ( $row['atliekos_pavadinimas'] ?? '' ) );
		rh_atvr_snapshot_add_value( $items[ $facility_id ]['valid_from'], $code, $row['nuo_kada_atliekos_patvirtintos'] ?? '' );
		rh_atvr_snapshot_add_value( $items[ $facility_id ]['valid_until'], $code, $valid_until );
	}

	fclose( $handle );

	if ( $errors ) {
		return new WP_Error( 'rh_atvr_public_dgas_paper_preflight_failed', implode( ' ', array_slice( $errors, 0, 8 ) ) );
	}

	ksort( $items );

	$data = array(
		'metadata' => array(
			'source' => 'atvr',
			'source_dataset' => 'ATVR dataset 3840',
			'source_file' => 'atvr-patvirtinta-atlieka.csv',
			'provider' => 'Aplinkos apsaugos agentūra',
			'license' => 'CC BY 4.0',
			'operator' => 'VAATC',
			'operator_legal_code' => '181705485',
			'public_facility_whitelist' => 'vaatc-public-dgas.json',
			'public_dgas_whitelist_count' => (int) $whitelist['count'],
			'category' => 'PAPER',
			'count' => count( $items ),
			'paper_codes' => $paper_codes,
			'note' => 'Generated from local ATVR CSV for existing published Vilnius rh_point records with confirmed ATVR facility refs.',
		),
		'items' => array_values( $items ),
	);

	$stats = array(
		'file_exists' => true,
		'file_path' => $csv_path,
		'file_mtime' => filemtime( $csv_path ),
		'file_mtime_label' => date_i18n( get_option( 'date_format' ) . ' H:i', filemtime( $csv_path ) ),
		'records' => count( $data['items'] ),
		'whitelisted_public_dgas' => (int) $whitelist['count'],
		'valid' => 0,
		'invalid' => 0,
		'matched_existing_points' => 0,
		'new_physical_points' => 0,
		'skipped_not_whitelisted' => 0,
		'skipped' => 0,
		'errors' => array(),
		'warnings' => array(),
		'points_data' => array(),
		'metadata' => $data['metadata'],
		'whitelist_metadata' => $whitelist['metadata'],
	);
	$seen = array();

	foreach ( $data['items'] as $index => $item ) {
		$prepared = rh_prepare_atvr_vaatc_public_dgas_service_item( $item, $index, 'PAPER', $whitelist['items'] );

		if ( is_wp_error( $prepared ) ) {
			$stats['invalid']++;
			$stats['skipped']++;
			$stats['errors'][] = $prepared->get_error_message();
			continue;
		}

		if ( isset( $seen[ $prepared['facility_id'] ] ) ) {
			$stats['invalid']++;
			$stats['skipped']++;
			$stats['errors'][] = sprintf( 'Snapshot has duplicate facility ID: %s.', $prepared['facility_id'] );
			continue;
		}

		$seen[ $prepared['facility_id'] ] = true;
		$stats['valid']++;

		if ( $prepared['post_id'] ) {
			$stats['matched_existing_points']++;
		} else {
			$stats['new_physical_points']++;
		}

		foreach ( $prepared['warnings'] as $warning ) {
			$stats['warnings'][] = $warning;
		}

		$stats['points_data'][] = $prepared;
	}

	if ( $stats['errors'] ) {
		return new WP_Error( 'rh_atvr_public_dgas_snapshot_preflight_failed', sprintf( 'Preflight ATVR / VAATC paper не пройден: %s', implode( ' ', array_slice( $stats['errors'], 0, 8 ) ) ) );
	}

	return $stats;
}

function rh_read_atvr_vaatc_electronics_snapshot( $file_path = '' ) {
	return rh_read_atvr_vaatc_public_dgas_service_snapshot( 'ELECTRONICS', $file_path );
}

function rh_read_atvr_vaatc_batteries_snapshot( $file_path = '' ) {
	return rh_read_atvr_vaatc_public_dgas_service_snapshot( 'BATTERIES', $file_path );
}

function rh_read_atvr_vaatc_hazardous_snapshot( $file_path = '' ) {
	return rh_read_atvr_vaatc_public_dgas_service_snapshot( 'HAZARDOUS', $file_path );
}

function rh_read_atvr_vaatc_tires_snapshot( $file_path = '' ) {
	return rh_read_atvr_vaatc_public_dgas_service_snapshot( 'TIRES', $file_path );
}

function rh_read_atvr_vaatc_construction_snapshot( $file_path = '' ) {
	return rh_read_atvr_vaatc_public_dgas_service_snapshot( 'CONSTRUCTION', $file_path );
}

function rh_read_atvr_vaatc_cooking_oil_snapshot( $file_path = '' ) {
	return rh_read_atvr_vaatc_public_dgas_service_snapshot( 'COOKING_OIL', $file_path );
}

function rh_create_atvr_public_dgas_point( $point ) {
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'rh_point',
			'post_status' => 'publish',
			'post_title'  => $point['title'],
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	$meta = array(
		'point_address' => $point['address'],
		'point_lat' => $point['lat'],
		'point_lng' => $point['lng'],
		'point_type' => 'site',
		'point_materials' => '',
		'point_provider' => $point['provider'],
		'point_source' => 'atvr',
		'point_source_url' => $point['source_url'],
		'point_import_id' => $point['import_id'],
		'point_import_reason' => $point['reason'],
		'point_imported_at' => current_time( 'mysql' ),
		'point_region_key' => '',
		'point_needs_address_review' => '0',
	);

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	return (int) $post_id;
}

function rh_apply_atvr_public_dgas_service_to_point( $post_id, $point ) {
	$post_id = (int) $post_id;

	if ( $post_id <= 0 ) {
		return new WP_Error( 'rh_atvr_public_dgas_missing_post', sprintf( 'Facility %s has no target rh_point.', $point['facility_id'] ) );
	}

	$before_materials = (string) get_post_meta( $post_id, 'point_materials', true );
	$after_materials  = rh_merge_point_material_lines( $before_materials, $point['materials'] );

	if ( $after_materials !== $before_materials ) {
		update_post_meta( $post_id, 'point_materials', $after_materials );
	}

	foreach ( $point['private_meta'] as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	if ( '' === trim( (string) get_post_meta( $post_id, 'point_import_id', true ) ) ) {
		update_post_meta( $post_id, 'point_import_id', $point['import_id'] );
	}

	if ( '' === trim( (string) get_post_meta( $post_id, 'point_source_url', true ) ) ) {
		update_post_meta( $post_id, 'point_source_url', $point['source_url'] );
	}

	if ( '' === trim( (string) get_post_meta( $post_id, 'point_provider', true ) ) ) {
		update_post_meta( $post_id, 'point_provider', $point['provider'] );
	}

	update_post_meta( $post_id, 'point_imported_at', current_time( 'mysql' ) );

	return rh_add_or_update_point_source_ref( $post_id, $point['source_ref'] );
}

function rh_import_atvr_vaatc_public_dgas_service_points( $category, $dry_run = true, $file_path = '' ) {
	$category = strtoupper( trim( (string) $category ) );
	$source   = rh_read_atvr_vaatc_public_dgas_service_snapshot( $category, $file_path );

	if ( is_wp_error( $source ) ) {
		return $source;
	}

	if ( in_array( $category, array( 'HAZARDOUS', 'TIRES', 'CONSTRUCTION', 'COOKING_OIL', 'PAPER', 'LAMPS' ), true ) && ! $dry_run && ! empty( $source['new_physical_points'] ) ) {
		$missing = array();

		foreach ( $source['points_data'] as $point ) {
			if ( empty( $point['post_id'] ) ) {
				$missing[] = sprintf( '%s — %s', $point['facility_id'], $point['address'] );
			}
		}

		return new WP_Error( 'rh_atvr_public_dgas_create_blocked', sprintf( '%s import blocked: %d snapshot facilities have no existing rh_point: %s', $category, (int) $source['new_physical_points'], implode( '; ', $missing ) ) );
	}

	$result = array(
		'dry_run' => (bool) $dry_run,
		'category' => $category,
		'records' => (int) $source['records'],
		'whitelisted_public_dgas' => (int) $source['whitelisted_public_dgas'],
		'valid' => (int) $source['valid'],
		'invalid' => (int) $source['invalid'],
		'matched_existing_points' => (int) $source['matched_existing_points'],
		'new_physical_points' => (int) $source['new_physical_points'],
		'created' => 0,
		'enriched_existing' => 0,
		'new_assignments' => 0,
		'unchanged_assignments' => 0,
		'source_refs_created' => 0,
		'source_refs_updated' => 0,
		'source_refs_unchanged' => 0,
		'source_refs_skipped' => 0,
		'updated_private_meta' => 0,
		'skipped' => (int) $source['skipped'],
		'skipped_not_whitelisted' => (int) $source['skipped_not_whitelisted'],
		'errors' => $source['errors'],
		'warnings' => $source['warnings'],
		'points' => array(),
	);

	foreach ( $source['points_data'] as $point ) {
		$post_id          = (int) $point['post_id'];
		$will_create      = ! $post_id;
		$before_materials = $post_id ? (string) get_post_meta( $post_id, 'point_materials', true ) : '';
		$after_materials  = rh_merge_point_material_lines( $before_materials, $point['materials'] );
		$missing_materials = array_values(
			array_filter(
				rh_parse_point_lines( $point['materials'] ),
				static function ( $material ) use ( $before_materials ) {
					return ! rh_point_material_lines_include( $before_materials, $material );
				}
			)
		);
		$already_had      = empty( $missing_materials );
		$action           = $will_create ? 'CREATE' : ( $already_had ? 'NO CHANGE' : 'ENRICH' );
		$source_ref_result = 'dry_run';

		if ( $will_create ) {
			$result['created']++;
		} elseif ( ! $already_had ) {
			$result['enriched_existing']++;
		}

		if ( $already_had ) {
			$result['unchanged_assignments']++;
		} else {
			$result['new_assignments']++;
		}

		if ( ! $dry_run ) {
			if ( $will_create ) {
				$post_id = rh_create_atvr_public_dgas_point( $point );

				if ( is_wp_error( $post_id ) ) {
					$result['errors'][] = $post_id->get_error_message();
					continue;
				}
			}

			$source_ref_result = rh_apply_atvr_public_dgas_service_to_point( $post_id, $point );

			if ( is_wp_error( $source_ref_result ) ) {
				$result['errors'][] = $source_ref_result->get_error_message();
				continue;
			}

			$result['updated_private_meta']++;

			if ( isset( $result[ 'source_refs_' . $source_ref_result ] ) ) {
				$result[ 'source_refs_' . $source_ref_result ]++;
			} else {
				$result['source_refs_skipped']++;
			}
		}

		$result['points'][ $point['facility_id'] ] = array(
			'post_id' => (int) $post_id,
			'facility_id' => $point['facility_id'],
			'address' => $point['address'],
			'atvr_address' => $point['atvr_address'],
			'before_materials' => $before_materials,
			'after_materials' => $after_materials,
			'missing_materials' => $missing_materials,
			'action' => $action,
			'new_assignment' => ! $already_had,
			'source_ref' => rh_point_source_ref_key_from_ref( $point['source_ref'] ),
			'source_ref_result' => $source_ref_result,
			'lat' => $point['lat'],
			'lng' => $point['lng'],
		);
	}

	if ( ! $dry_run && empty( $result['errors'] ) ) {
		if ( 'BATTERIES' === $category ) {
			update_option( 'rh_atvr_vaatc_batteries_last_import_date', current_time( 'Y-m-d' ), false );
			update_option( 'rh_atvr_vaatc_batteries_last_source_file_mtime', (string) $source['file_mtime'], false );
		} elseif ( 'ELECTRONICS' === $category ) {
			update_option( 'rh_atvr_vaatc_electronics_last_import_date', current_time( 'Y-m-d' ), false );
			update_option( 'rh_atvr_vaatc_electronics_last_source_file_mtime', (string) $source['file_mtime'], false );
		} elseif ( 'LAMPS' === $category ) {
			update_option( 'rh_atvr_vaatc_lamps_last_import_date', current_time( 'Y-m-d' ), false );
			update_option( 'rh_atvr_vaatc_lamps_last_source_file_mtime', (string) $source['file_mtime'], false );
		} elseif ( 'HAZARDOUS' === $category ) {
			update_option( 'rh_atvr_vaatc_hazardous_last_import_date', current_time( 'Y-m-d' ), false );
			update_option( 'rh_atvr_vaatc_hazardous_last_source_file_mtime', (string) $source['file_mtime'], false );
		} elseif ( 'TIRES' === $category ) {
			update_option( 'rh_atvr_vaatc_tires_last_import_date', current_time( 'Y-m-d' ), false );
			update_option( 'rh_atvr_vaatc_tires_last_source_file_mtime', (string) $source['file_mtime'], false );
		} elseif ( 'CONSTRUCTION' === $category ) {
			update_option( 'rh_atvr_vaatc_construction_last_import_date', current_time( 'Y-m-d' ), false );
			update_option( 'rh_atvr_vaatc_construction_last_source_file_mtime', (string) $source['file_mtime'], false );
		} elseif ( 'COOKING_OIL' === $category ) {
			update_option( 'rh_atvr_vaatc_cooking_oil_last_import_date', current_time( 'Y-m-d' ), false );
			update_option( 'rh_atvr_vaatc_cooking_oil_last_source_file_mtime', (string) $source['file_mtime'], false );
		} elseif ( 'PAPER' === $category ) {
			update_option( 'rh_atvr_vaatc_paper_last_import_date', current_time( 'Y-m-d' ), false );
			update_option( 'rh_atvr_vaatc_paper_last_source_file_mtime', (string) $source['file_mtime'], false );
		}

		rh_clear_map_points_cache();
	}

	return $result;
}

function rh_import_atvr_vaatc_electronics_points( $dry_run = true, $file_path = '' ) {
	return rh_import_atvr_vaatc_public_dgas_service_points( 'ELECTRONICS', $dry_run, $file_path );
}

function rh_import_atvr_vaatc_lamps_points( $dry_run = true, $file_path = '' ) {
	return rh_import_atvr_vaatc_public_dgas_service_points( 'LAMPS', $dry_run, $file_path );
}

function rh_import_atvr_vaatc_batteries_points( $dry_run = true, $file_path = '' ) {
	return rh_import_atvr_vaatc_public_dgas_service_points( 'BATTERIES', $dry_run, $file_path );
}

function rh_import_atvr_vaatc_hazardous_points( $dry_run = true, $file_path = '' ) {
	return rh_import_atvr_vaatc_public_dgas_service_points( 'HAZARDOUS', $dry_run, $file_path );
}

function rh_import_atvr_vaatc_tires_points( $dry_run = true, $file_path = '' ) {
	return rh_import_atvr_vaatc_public_dgas_service_points( 'TIRES', $dry_run, $file_path );
}

function rh_import_atvr_vaatc_construction_points( $dry_run = true, $file_path = '' ) {
	return rh_import_atvr_vaatc_public_dgas_service_points( 'CONSTRUCTION', $dry_run, $file_path );
}

function rh_import_atvr_vaatc_cooking_oil_points( $dry_run = true, $file_path = '' ) {
	return rh_import_atvr_vaatc_public_dgas_service_points( 'COOKING_OIL', $dry_run, $file_path );
}

function rh_import_atvr_vaatc_paper_points( $dry_run = true, $file_path = '' ) {
	return rh_import_atvr_vaatc_public_dgas_service_points( 'PAPER', $dry_run, $file_path );
}

function rh_vasa_import_job_option_key() {
	return 'rh_vasa_import_job';
}

function rh_vasa_import_lock_option_key() {
	return 'rh_vasa_import_job_lock';
}

function rh_get_vasa_import_job() {
	$job = get_option( rh_vasa_import_job_option_key(), array() );

	return is_array( $job ) ? $job : array();
}

function rh_save_vasa_import_job( $job ) {
	update_option( rh_vasa_import_job_option_key(), $job, false );
}

function rh_delete_vasa_import_job( $delete_file = true ) {
	$job = rh_get_vasa_import_job();

	if ( $delete_file && ! empty( $job['file_path'] ) && file_exists( $job['file_path'] ) ) {
		wp_delete_file( $job['file_path'] );
	}

	delete_option( rh_vasa_import_job_option_key() );
}

function rh_format_vasa_import_job_status( $job ) {
	if ( empty( $job ) ) {
		return 'Нет активного задания VASA.';
	}

	$total     = (int) ( $job['total'] ?? 0 );
	$offset    = (int) ( $job['offset'] ?? 0 );
	$remaining = max( 0, $total - $offset );

	return sprintf(
		"Задание: %s\nСтатус: %s\nОбработано: %d из %d\nСоздано: %d\nОбновлено: %d\nОпубликованных оставлено без изменений: %d\nОшибки: %d\nСледующая партия: %d\nТекущий offset: %d\nОсталось: %d\nНачато: %s\nПоследний запуск: %s",
		(string) ( $job['id'] ?? '' ),
		(string) ( $job['status'] ?? '' ),
		$offset,
		$total,
		(int) ( $job['created'] ?? 0 ),
		(int) ( $job['updated'] ?? 0 ),
		(int) ( $job['published_skipped'] ?? 0 ),
		count( $job['errors'] ?? array() ),
		(int) ( $job['batch_number'] ?? 0 ) + 1,
		$offset,
		$remaining,
		(string) ( $job['started_at'] ?? '' ),
		(string) ( $job['last_run_at'] ?? '' )
	);
}

function rh_ajax_vasa_import_job() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( array( 'message' => 'Not allowed.' ), 403 );
	}

	check_ajax_referer( 'rh_vasa_import_job', 'nonce' );

	$action     = sanitize_key( $_POST['job_action'] ?? '' );
	$batch_size = rh_sanitize_vasa_batch_size( $_POST['batch_size'] ?? 100 );

	if ( 'start' === $action ) {
		$response = rh_start_vasa_import_job( $batch_size );
	} elseif ( 'run' === $action ) {
		$response = rh_run_vasa_import_job_batch();
	} elseif ( 'cancel' === $action ) {
		$response = rh_cancel_vasa_import_job();
	} elseif ( 'delete' === $action ) {
		$response = rh_delete_completed_vasa_import_job();
	} else {
		wp_send_json_error( array( 'message' => 'Unknown action.' ), 400 );
	}

	if ( is_wp_error( $response ) ) {
		wp_send_json_error( array( 'message' => $response->get_error_message() ), 400 );
	}

	wp_send_json_success( $response );
}
add_action( 'wp_ajax_rh_vasa_import_job', 'rh_ajax_vasa_import_job' );

function rh_sanitize_vasa_batch_size( $value ) {
	return max( 25, min( 250, (int) $value ?: 100 ) );
}

function rh_normalize_vasa_import_mode( $mode ) {
	return 'shared' === $mode ? 'shared' : 'public';
}

function rh_start_vasa_import_job( $batch_size = 100, $csv_path = '', $mode = 'public' ) {
	$mode = rh_normalize_vasa_import_mode( $mode );
	if ( rh_get_active_vasa_import_lock() ) {
		return new WP_Error( 'rh_vasa_import_locked', 'Сейчас обрабатывается партия. Дождитесь её завершения.' );
	}

	$existing = rh_get_vasa_import_job();

	if ( ! empty( $existing ) && in_array( $existing['status'] ?? '', array( 'prepared', 'running', 'paused' ), true ) ) {
		return rh_vasa_job_response( $existing );
	}

	$sources = rh_points_import_sources();
	$source_url = $sources['vasa']['url'] ?? '';
	$prepared = rh_prepare_vasa_import_job_file( $source_url, $csv_path, $mode );

	if ( is_wp_error( $prepared ) ) {
		return $prepared;
	}

	$now = current_time( 'mysql' );
	$job = array(
		'id'                => 'vasa-' . $mode . '-' . wp_generate_uuid4(),
		'source'            => 'vasa',
		'mode'              => $mode,
		'source_url'        => $source_url,
		'file_path'         => $prepared['file_path'],
		'total'             => (int) $prepared['total'],
		'offset'            => 0,
		'batch_size'        => rh_sanitize_vasa_batch_size( $batch_size ),
		'batch_number'      => 0,
		'created'           => 0,
		'updated'           => 0,
		'published_skipped' => 0,
		'skipped'           => 0,
		'errors'            => array(),
		'conflicts'         => array(),
		'status'            => 'prepared',
		'started_at'        => $now,
		'last_run_at'       => $now,
		'completed'         => false,
		'prepare_stats'     => $prepared['stats'] ?? array(),
		'peak_memory_bytes' => memory_get_peak_usage( true ),
	);

	rh_save_vasa_import_job( $job );

	return rh_vasa_job_response( $job );
}

function rh_start_vasa_shared_import_job( $batch_size = 100, $csv_path = '' ) {
	return rh_start_vasa_import_job( $batch_size, $csv_path, 'shared' );
}

function rh_prepare_vasa_import_job_file( $source_url, $csv_path = '', $mode = 'public' ) {
	$mode = rh_normalize_vasa_import_mode( $mode );
	$tmp = '';

	if ( '' === $csv_path ) {
		if ( ! function_exists( 'download_url' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		$tmp = download_url( $source_url, 120 );

		if ( is_wp_error( $tmp ) ) {
			return $tmp;
		}

		$csv_path = $tmp;
	}

	try {
		$read = rh_read_vasa_candidates_from_csv_file( $csv_path, $mode );

		if ( is_wp_error( $read ) ) {
			return $read;
		}

		$prepared_groups = rh_prepare_vasa_import_groups_from_candidates_with_stats( $read['candidates'], 0, $mode );
		$points          = $prepared_groups['points'];
		$file_path = rh_create_vasa_job_points_file( $points );

		if ( is_wp_error( $file_path ) ) {
			return $file_path;
		}

		$read_stats = $read;
		unset( $read_stats['candidates'] );

		return array(
			'file_path' => $file_path,
			'total'     => count( $points ),
			'stats'     => array_merge( $read_stats, $prepared_groups['stats'] ),
		);
	} finally {
		if ( $tmp && file_exists( $tmp ) ) {
			wp_delete_file( $tmp );
		}
	}
}

function rh_vasa_import_jobs_dir() {
	$upload = wp_upload_dir();
	$dir    = trailingslashit( $upload['basedir'] ) . 'rh-import-jobs';

	if ( ! wp_mkdir_p( $dir ) ) {
		return new WP_Error( 'rh_vasa_job_dir', 'Could not create import jobs directory.' );
	}

	$index = trailingslashit( $dir ) . 'index.php';
	if ( ! file_exists( $index ) ) {
		file_put_contents( $index, "<?php\n// Silence is golden.\n" );
	}

	$htaccess = trailingslashit( $dir ) . '.htaccess';
	if ( ! file_exists( $htaccess ) ) {
		file_put_contents( $htaccess, "Deny from all\n" );
	}

	$web_config = trailingslashit( $dir ) . 'web.config';
	if ( ! file_exists( $web_config ) ) {
		file_put_contents(
			$web_config,
			"<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<configuration>\n  <system.webServer>\n    <security>\n      <requestFiltering>\n        <hiddenSegments>\n          <add segment=\"rh-import-jobs\" />\n        </hiddenSegments>\n      </requestFiltering>\n    </security>\n  </system.webServer>\n</configuration>\n"
		);
	}

	return $dir;
}

function rh_create_vasa_job_points_file( $points ) {
	$dir = rh_vasa_import_jobs_dir();

	if ( is_wp_error( $dir ) ) {
		return $dir;
	}

	$file_path = trailingslashit( $dir ) . 'vasa-' . wp_generate_password( 32, false, false ) . '.php';
	$handle    = fopen( $file_path, 'wb' );

	if ( ! $handle ) {
		return new WP_Error( 'rh_vasa_job_file', 'Could not create import job file.' );
	}

	fwrite( $handle, "<?php exit; ?>\n" );

	foreach ( $points as $point ) {
		fwrite( $handle, wp_json_encode( $point, JSON_UNESCAPED_UNICODE ) . "\n" );
	}

	fclose( $handle );
	@chmod( $file_path, 0600 );

	return $file_path;
}

function rh_acquire_vasa_import_lock( $job_id ) {
	$key   = rh_vasa_import_lock_option_key();
	$lock  = rh_get_active_vasa_import_lock();
	$token = wp_generate_password( 32, false, false );

	if ( ! empty( $lock ) ) {
		return new WP_Error( 'rh_vasa_import_locked', 'Эта партия уже обрабатывается.' );
	}

	$created = add_option(
		$key,
		array(
			'job_id'     => (string) $job_id,
			'token'      => $token,
			'created_at' => time(),
		),
		'',
		false
	);

	if ( ! $created ) {
		return new WP_Error( 'rh_vasa_import_locked', 'Эта партия уже обрабатывается.' );
	}

	return $token;
}

function rh_get_active_vasa_import_lock() {
	$key  = rh_vasa_import_lock_option_key();
	$lock = get_option( $key, array() );

	if ( empty( $lock ) ) {
		return array();
	}

	if ( ! is_array( $lock ) || empty( $lock['token'] ) || empty( $lock['created_at'] ) ) {
		delete_option( $key );
		return array();
	}

	if ( time() - (int) $lock['created_at'] > 600 ) {
		delete_option( $key );
		return array();
	}

	return $lock;
}

function rh_release_vasa_import_lock( $token ) {
	$key  = rh_vasa_import_lock_option_key();
	$lock = get_option( $key, array() );

	if ( is_array( $lock ) && isset( $lock['token'] ) && hash_equals( (string) $lock['token'], (string) $token ) ) {
		delete_option( $key );
	}
}

function rh_run_vasa_import_job_batch( $dry_run = false ) {
	$job = rh_get_vasa_import_job();

	if ( empty( $job ) ) {
		return new WP_Error( 'rh_vasa_no_job', 'No VASA import job exists.' );
	}

	if ( ! empty( $job['completed'] ) || 'completed' === ( $job['status'] ?? '' ) ) {
		return rh_vasa_job_response( $job );
	}

	if ( empty( $job['file_path'] ) || ! file_exists( $job['file_path'] ) ) {
		return new WP_Error( 'rh_vasa_missing_job_file', 'VASA import job file is missing.' );
	}

	$lock_token = rh_acquire_vasa_import_lock( $job['id'] ?? '' );

	if ( is_wp_error( $lock_token ) ) {
		return $lock_token;
	}

	try {
		return rh_run_vasa_import_job_batch_locked( $job, $dry_run );
	} finally {
		rh_release_vasa_import_lock( $lock_token );
	}
}

function rh_run_vasa_import_job_batch_locked( $job, $dry_run = false ) {
	$job['status']      = 'running';
	$job['last_run_at'] = current_time( 'mysql' );
	$batch_size         = rh_sanitize_vasa_batch_size( $job['batch_size'] ?? 100 );
	$offset             = max( 0, (int) ( $job['offset'] ?? 0 ) );
	$points             = rh_read_vasa_job_points_slice( $job['file_path'], $offset, $batch_size );

	if ( is_wp_error( $points ) ) {
		$job['errors'][] = $points->get_error_message();
		$job['status'] = 'paused';
		$job['completed'] = false;
		$job['failed_import_id'] = '';
		$job['failed_error'] = $points->get_error_message();

		if ( ! $dry_run ) {
			rh_save_vasa_import_job( $job );
		}

		return $points;
	}

	if ( empty( $points ) && $offset < (int) ( $job['total'] ?? 0 ) ) {
		$error = new WP_Error( 'rh_vasa_job_short_read', 'VASA import job file ended before the saved offset was fully processed.' );
		$job['errors'][] = $error->get_error_message();
		$job['status'] = 'paused';
		$job['completed'] = false;
		$job['failed_import_id'] = '';
		$job['failed_error'] = $error->get_error_message();

		if ( ! $dry_run ) {
			rh_save_vasa_import_job( $job );
		}

		return $error;
	}

	$index = rh_build_existing_vasa_points_index();
	$batch_result = rh_points_import_empty_result();
	$batch_result['conflicts'] = array();
	$processed = 0;
	$failed_point = array();

	foreach ( $points as $point ) {
		$conflict = rh_vasa_point_conflict_message_from_index( $point, $index );
		if ( $conflict ) {
			if ( rh_vasa_point_has_published_match_from_index( $point, $index ) ) {
				$batch_result['conflicts'][] = $conflict;
			} else {
				$batch_result['errors'][] = $conflict;
				$failed_point = $point;
				break;
			}
		}

		$imported = $dry_run ? rh_classify_vasa_point_upsert_result_with_index( $point, $index ) : rh_upsert_vasa_point_draft_with_index( $point, $index );

		if ( is_wp_error( $imported ) ) {
			$batch_result['errors'][] = $imported->get_error_message();
			$failed_point = $point;
			break;
		}

		if ( isset( $batch_result[ $imported ] ) ) {
			$batch_result[ $imported ]++;
		} else {
			$batch_result['skipped']++;
		}

		$processed++;
	}

	$job['offset'] += $processed;
	$job['batch_number'] = (int) ( $job['batch_number'] ?? 0 ) + 1;
	$job['created'] += (int) $batch_result['created'];
	$job['updated'] += (int) $batch_result['updated'];
	$job['published_skipped'] += (int) $batch_result['published_skipped'];
	$job['skipped'] += (int) $batch_result['skipped'];
	$job['errors'] = array_slice( array_merge( $job['errors'] ?? array(), $batch_result['errors'] ), -100 );
	$job['conflicts'] = array_slice( array_merge( $job['conflicts'] ?? array(), $batch_result['conflicts'] ), -100 );
	$job['peak_memory_bytes'] = max( (int) ( $job['peak_memory_bytes'] ?? 0 ), memory_get_peak_usage( true ) );

	if ( ! empty( $failed_point ) ) {
		$job['status'] = 'paused';
		$job['completed'] = false;
		$job['failed_import_id'] = (string) ( $failed_point['import_id'] ?? '' );
		$job['failed_error'] = end( $batch_result['errors'] );
	} elseif ( $job['offset'] >= (int) $job['total'] ) {
		$job['offset']    = (int) $job['total'];
		$job['completed'] = true;
		$job['status']    = 'completed';
		unset( $job['failed_import_id'], $job['failed_error'] );
		if ( ! $dry_run && ! empty( $job['file_path'] ) && file_exists( $job['file_path'] ) ) {
			wp_delete_file( $job['file_path'] );
		}
	} else {
		$job['status'] = 'prepared';
		unset( $job['failed_import_id'], $job['failed_error'] );
	}

	if ( ! $dry_run ) {
		rh_save_vasa_import_job( $job );
	}

	$response = rh_vasa_job_response( $job );
	$response['batch'] = array(
		'number'            => (int) $job['batch_number'],
		'processed'         => $processed,
		'created'           => (int) $batch_result['created'],
		'updated'           => (int) $batch_result['updated'],
		'published_skipped' => (int) $batch_result['published_skipped'],
		'errors'            => count( $batch_result['errors'] ),
		'conflicts'         => count( $batch_result['conflicts'] ),
		'failed_import_id'  => (string) ( $job['failed_import_id'] ?? '' ),
	);

	return $response;
}

function rh_read_vasa_job_points_slice( $file_path, $offset, $limit ) {
	$handle = fopen( $file_path, 'rb' );

	if ( ! $handle ) {
		return new WP_Error( 'rh_vasa_job_read', 'Could not read VASA import job file.' );
	}

	$points = array();
	$index  = 0;
	$line_number = 0;

	while ( false !== ( $line = fgets( $handle ) ) ) {
		$line_number++;

		if ( 1 === $line_number && 0 === strpos( $line, '<?php exit;' ) ) {
			continue;
		}

		if ( $index++ < $offset ) {
			continue;
		}

		if ( count( $points ) >= $limit ) {
			break;
		}

		$point = json_decode( trim( $line ), true );
		if ( is_array( $point ) ) {
			$points[] = $point;
		}
	}

	fclose( $handle );

	return $points;
}

function rh_cancel_vasa_import_job() {
	if ( rh_get_active_vasa_import_lock() ) {
		return new WP_Error( 'rh_vasa_import_locked', 'Сейчас обрабатывается партия. Дождитесь её завершения.' );
	}

	$job = rh_get_vasa_import_job();

	if ( empty( $job ) ) {
		return array( 'status_text' => 'Нет активного задания VASA.' );
	}

	if ( ! empty( $job['file_path'] ) && file_exists( $job['file_path'] ) ) {
		wp_delete_file( $job['file_path'] );
	}

	$job['status']      = 'cancelled';
	$job['completed']   = false;
	$job['last_run_at'] = current_time( 'mysql' );
	rh_save_vasa_import_job( $job );

	return rh_vasa_job_response( $job );
}

function rh_delete_completed_vasa_import_job() {
	if ( rh_get_active_vasa_import_lock() ) {
		return new WP_Error( 'rh_vasa_import_locked', 'Сейчас обрабатывается партия. Дождитесь её завершения.' );
	}

	$job = rh_get_vasa_import_job();

	if ( empty( $job ) ) {
		return array( 'status_text' => 'Нет задания VASA для удаления.' );
	}

	if ( ! in_array( $job['status'] ?? '', array( 'completed', 'cancelled', 'failed' ), true ) ) {
		return new WP_Error( 'rh_vasa_job_active', 'Active VASA import job cannot be deleted. Cancel it first.' );
	}

	rh_delete_vasa_import_job( true );

	return array( 'status_text' => 'Задание VASA удалено.' );
}

function rh_vasa_job_response( $job ) {
	$total     = (int) ( $job['total'] ?? 0 );
	$offset    = (int) ( $job['offset'] ?? 0 );
	$remaining = max( 0, $total - $offset );

	return array(
		'job_id'            => (string) ( $job['id'] ?? '' ),
		'source'            => (string) ( $job['source'] ?? 'vasa' ),
		'mode'              => (string) ( $job['mode'] ?? 'public' ),
		'total'             => $total,
		'offset'            => $offset,
		'remaining'         => $remaining,
		'created'           => (int) ( $job['created'] ?? 0 ),
		'updated'           => (int) ( $job['updated'] ?? 0 ),
		'published_skipped' => (int) ( $job['published_skipped'] ?? 0 ),
		'errors'            => count( $job['errors'] ?? array() ),
		'batch_number'      => (int) ( $job['batch_number'] ?? 0 ),
		'completed'         => ! empty( $job['completed'] ),
		'status'            => (string) ( $job['status'] ?? '' ),
		'failed_import_id'  => (string) ( $job['failed_import_id'] ?? '' ),
		'failed_error'      => (string) ( $job['failed_error'] ?? '' ),
		'prepare_stats'     => $job['prepare_stats'] ?? array(),
		'peak_memory_bytes' => (int) ( $job['peak_memory_bytes'] ?? 0 ),
		'status_text'       => rh_format_vasa_import_job_status( $job ),
	);
}

function rh_import_points_from_source( $source_key, $base_url, $limit ) {
	$result  = array(
		'created' => 0,
		'updated' => 0,
		'skipped' => 0,
		'published_skipped' => 0,
		'errors'  => array(),
	);

	if ( 'vasa' === $source_key ) {
		return rh_import_vasa_points_from_source( $base_url, $limit );
	}

	$rows = rh_points_fetch_csv_rows( $base_url, $limit );

	if ( is_wp_error( $rows ) ) {
		$result['errors'][] = strtoupper( $source_key ) . ': ' . $rows->get_error_message();
		return $result;
	}

	foreach ( $rows as $row ) {
		$prepared = rh_prepare_atvr_import_row( $row );

		if ( is_wp_error( $prepared ) ) {
			$result['skipped']++;
			continue;
		}

		$imported = rh_upsert_point_draft( $source_key, $prepared );

		if ( is_wp_error( $imported ) ) {
			$result['errors'][] = $imported->get_error_message();
			continue;
		}

		$result[ $imported ]++;
	}

	return $result;
}

function rh_points_fetch_csv_rows( $base_url, $limit ) {
	$response = wp_remote_get( $base_url, array( 'timeout' => 60 ) );

	if ( is_wp_error( $response ) ) {
		return $response;
	}

	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return new WP_Error( 'rh_points_import_http', 'Источник вернул HTTP ' . wp_remote_retrieve_response_code( $response ) . ': ' . $base_url );
	}

	$body = wp_remote_retrieve_body( $response );

	if ( '' === trim( (string) $body ) ) {
		return new WP_Error( 'rh_points_import_empty_csv', 'Источник вернул пустой CSV: ' . $base_url );
	}

	$lines = preg_split( '/\r\n|\n|\r/', $body );

	if ( ! is_array( $lines ) || count( $lines ) < 2 ) {
		return new WP_Error( 'rh_points_import_csv_rows', 'CSV не содержит строк данных: ' . $base_url );
	}

	$headers = str_getcsv( array_shift( $lines ) );
	$headers = array_map( 'trim', $headers );
	$headers = preg_replace( '/^\xEF\xBB\xBF/', '', $headers );
	$headers = array_values( array_filter( $headers, 'strlen' ) );

	if ( empty( $headers ) ) {
		return new WP_Error( 'rh_points_import_csv_headers', 'Не удалось разобрать заголовки CSV: ' . $base_url );
	}

	$rows = array();

	foreach ( $lines as $line ) {
		if ( $limit > 0 && count( $rows ) >= $limit ) {
			break;
		}

		if ( '' === trim( $line ) ) {
			continue;
		}

		$values = str_getcsv( $line );
		$row    = array();

		foreach ( $headers as $index => $header ) {
			$row[ $header ] = isset( $values[ $index ] ) ? trim( (string) $values[ $index ] ) : '';
		}

		$rows[] = $row;
	}

	return $rows;
}

function rh_import_vasa_points_from_source( $base_url, $limit ) {
	$result = rh_points_import_empty_result();
	$started = rh_start_vasa_import_job( rh_sanitize_vasa_batch_size( $limit ) );

	if ( is_wp_error( $started ) ) {
		$result['errors'][] = 'VASA: ' . $started->get_error_message();
		return $result;
	}

	$batch = rh_run_vasa_import_job_batch();

	if ( is_wp_error( $batch ) ) {
		$result['errors'][] = 'VASA: ' . $batch->get_error_message();
		return $result;
	}

	foreach ( array( 'created', 'updated', 'skipped', 'published_skipped' ) as $counter ) {
		$result[ $counter ] = (int) ( $batch['batch'][ $counter ] ?? 0 );
	}

	$result['vasa_stats'] = $batch;

	return $result;
}

function rh_points_import_empty_result() {
	return array(
		'created'           => 0,
		'updated'           => 0,
		'skipped'           => 0,
		'published_skipped' => 0,
		'errors'            => array(),
	);
}

function rh_import_vasa_points_from_csv_file( $csv_path, $limit = 0, $dry_run = false, $mode = 'public' ) {
	$mode   = rh_normalize_vasa_import_mode( $mode );
	$result = rh_points_import_empty_result();

	if ( ! $dry_run ) {
		$started = rh_start_vasa_import_job( rh_sanitize_vasa_batch_size( $limit ?: 100 ), $csv_path, $mode );

		if ( is_wp_error( $started ) ) {
			$result['errors'][] = 'VASA: ' . $started->get_error_message();
			return $result;
		}

		$batch = rh_run_vasa_import_job_batch();

		if ( is_wp_error( $batch ) ) {
			$result['errors'][] = 'VASA: ' . $batch->get_error_message();
			return $result;
		}

		foreach ( array( 'created', 'updated', 'skipped', 'published_skipped' ) as $counter ) {
			$result[ $counter ] = (int) ( $batch['batch'][ $counter ] ?? 0 );
		}

		$result['vasa_stats'] = $batch;
		return $result;
	}

	$read = rh_read_vasa_candidates_from_csv_file( $csv_path, $mode );

	if ( is_wp_error( $read ) ) {
		$result['errors'][] = 'VASA: ' . $read->get_error_message();
		return $result;
	}

	$prepared_groups = rh_prepare_vasa_import_groups_from_candidates_with_stats( $read['candidates'], $limit, $mode );
	$points          = $prepared_groups['points'];
	$index           = rh_build_existing_vasa_points_index();

	foreach ( $points as $point ) {
		$imported = $dry_run ? rh_classify_vasa_point_upsert_result_with_index( $point, $index ) : rh_upsert_point_draft( 'vasa', $point );

		if ( is_wp_error( $imported ) ) {
			$result['errors'][] = $imported->get_error_message();
			continue;
		}

		if ( isset( $result[ $imported ] ) ) {
			$result[ $imported ]++;
		} else {
			$result['skipped']++;
		}
	}

	$result['vasa_stats'] = array(
		'rows_read'              => $read['rows_read'],
		'valid_coordinates'      => $read['valid_coordinates'],
		'invalid_coordinates'    => $read['invalid_coordinates'],
		'public_candidate'       => $read['public_candidate'],
		'shared_candidate'       => $read['shared_candidate'],
		'individual'             => $read['individual'],
		'unknown'                => $read['unknown'],
		'unique_groups'          => (int) ( $prepared_groups['stats']['total_grouped'] ?? count( $points ) ),
		'prepared_points'        => count( $points ),
		'peak_memory_bytes'      => memory_get_peak_usage( true ),
	) + $prepared_groups['stats'];

	return $result;
}

function rh_dry_run_vasa_import_from_csv_file( $csv_path, $mode = 'public', $limit = 0 ) {
	$mode   = rh_normalize_vasa_import_mode( $mode );
	$result = rh_import_vasa_points_from_csv_file( $csv_path, $limit, true, $mode );

	if ( ! empty( $result['errors'] ) ) {
		return $result;
	}

	$result['existing_matches'] = (int) $result['updated'] + (int) $result['published_skipped'];

	return $result;
}

function rh_enrich_vasa_points_with_mixed_material_from_csv_file( $csv_path, $dry_run = true ) {
	if ( ! file_exists( $csv_path ) || ! is_readable( $csv_path ) ) {
		return new WP_Error( 'rh_vasa_csv_missing', 'CSV file is not readable: ' . $csv_path );
	}

	$points = rh_get_published_vasa_points_for_mixed_enrichment();
	$result = array(
		'ba_rows'             => 0,
		'ba_individual'       => 0,
		'ba_without_coords'   => 0,
		'matched_points'      => 0,
		'updated_points'      => 0,
		'already_had_mka'     => 0,
		'unmatched_ba_rows'   => 0,
		'errors'              => array(),
		'dry_run'             => (bool) $dry_run,
	);

	$handle = fopen( $csv_path, 'rb' );

	if ( ! $handle ) {
		return new WP_Error( 'rh_vasa_csv_open', 'Could not open CSV file: ' . $csv_path );
	}

	$headers = fgetcsv( $handle );

	if ( ! is_array( $headers ) || empty( $headers ) ) {
		fclose( $handle );
		return new WP_Error( 'rh_vasa_csv_headers', 'Could not read CSV headers: ' . $csv_path );
	}

	$headers    = array_map( 'trim', $headers );
	$headers[0] = preg_replace( '/^\xEF\xBB\xBF/', '', $headers[0] );
	$matched    = array();

	while ( false !== ( $values = fgetcsv( $handle ) ) ) {
		$row = array();

		foreach ( $headers as $index => $header ) {
			$row[ $header ] = isset( $values[ $index ] ) ? trim( (string) $values[ $index ] ) : '';
		}

		$route_name = rh_row_first_text( $row, array( 'aptarnavimo_pavadinimas' ) );
		$access     = rh_classify_vasa_access( $route_name );

		if ( 'individual' === $access['status'] && in_array( 'BA', $access['tokens'] ?? array(), true ) ) {
			$result['ba_individual']++;
			continue;
		}

		if ( 'mixed_candidate' !== $access['status'] ) {
			continue;
		}

		$result['ba_rows']++;
		$lat = rh_row_first_numeric( $row, array( 'lat', 'latitude', 'platuma', 'platuma_wgs', 'wgs84_lat', 'koord_lat' ) );
		$lng = rh_row_first_numeric( $row, array( 'lng', 'lon', 'longitude', 'ilguma', 'ilguma_wgs', 'wgs84_lng', 'koord_lng' ) );

		if ( ! rh_is_lithuania_wgs84( $lat, $lng ) ) {
			$result['ba_without_coords']++;
			continue;
		}

		$address = rh_normalize_vasa_group_address_for_conflict( rh_row_first_text( $row, array( 'aptarnaujamas_adresas', 'adresas', 'address' ) ) );
		$post_id = rh_find_vasa_point_for_mixed_enrichment( $points, (float) $lat, (float) $lng, $address );

		if ( ! $post_id ) {
			$result['unmatched_ba_rows']++;
			continue;
		}

		$matched[ $post_id ] = true;
	}

	fclose( $handle );

	$result['matched_points'] = count( $matched );

	foreach ( array_keys( $matched ) as $post_id ) {
		$materials = rh_point_materials_to_list( get_post_meta( (int) $post_id, 'point_materials', true ) );

		if ( in_array( 'MKA - mixed municipal waste', $materials, true ) || in_array( 'MKA', $materials, true ) ) {
			$result['already_had_mka']++;
			continue;
		}

		$materials[] = 'MKA - mixed municipal waste';

		if ( ! $dry_run ) {
			update_post_meta( (int) $post_id, 'point_materials', implode( "\n", array_values( array_unique( $materials ) ) ) );
		}

		$result['updated_points']++;
	}

	if ( ! $dry_run && function_exists( 'rh_clear_map_points_cache' ) ) {
		rh_clear_map_points_cache();
	}

	return $result;
}

function rh_import_vasa_mixed_points_from_csv_file( $csv_path, $dry_run = true, $args = array() ) {
	if ( ! file_exists( $csv_path ) || ! is_readable( $csv_path ) ) {
		return new WP_Error( 'rh_vasa_csv_missing', 'CSV file is not readable: ' . $csv_path );
	}

	$args = wp_parse_args(
		$args,
		array(
			'center_lat'        => 54.6872,
			'center_lng'        => 25.2797,
			'radius_m'          => 2500,
			'address_fragments' => array( 'Senamiesčio sen.', 'Naujamiesčio sen.' ),
			'limit'             => 0,
		)
	);

	$read = rh_read_vasa_mixed_candidates_from_csv_file( $csv_path, $args );

	if ( is_wp_error( $read ) ) {
		return $read;
	}

	$prepared = rh_prepare_vasa_mixed_import_groups_from_candidates( $read['candidates'], (int) $args['limit'] );
	$points   = $prepared['points'];
	$existing = rh_get_published_vasa_points_for_mixed_enrichment();
	$index    = rh_build_existing_vasa_points_index();
	$result   = array(
		'created'           => 0,
		'updated'           => 0,
		'published_skipped' => 0,
		'skipped_existing_nearby' => 0,
		'skipped'           => 0,
		'errors'            => array(),
		'dry_run'           => (bool) $dry_run,
		'stats'             => array_merge( $read['stats'], $prepared['stats'] ),
	);

	foreach ( $points as $point ) {
		if ( rh_find_vasa_point_for_mixed_enrichment( $existing, (float) $point['lat'], (float) $point['lng'], rh_normalize_vasa_group_address_for_conflict( $point['address'] ?? '' ) ) ) {
			$result['skipped_existing_nearby']++;
			continue;
		}

		$imported = $dry_run ? rh_classify_vasa_point_upsert_result_with_index( $point, $index ) : rh_upsert_vasa_point_draft_with_index( $point, $index );

		if ( is_wp_error( $imported ) ) {
			$result['errors'][] = $imported->get_error_message();
			continue;
		}

		if ( isset( $result[ $imported ] ) ) {
			$result[ $imported ]++;
		} else {
			$result['skipped']++;
		}
	}

	if ( ! $dry_run && function_exists( 'rh_clear_map_points_cache' ) ) {
		rh_clear_map_points_cache();
	}

	return $result;
}

function rh_read_vasa_mixed_candidates_from_csv_file( $csv_path, $args ) {
	$handle = fopen( $csv_path, 'rb' );

	if ( ! $handle ) {
		return new WP_Error( 'rh_vasa_csv_open', 'Could not open CSV file: ' . $csv_path );
	}

	$headers = fgetcsv( $handle );

	if ( ! is_array( $headers ) || empty( $headers ) ) {
		fclose( $handle );
		return new WP_Error( 'rh_vasa_csv_headers', 'Could not read CSV headers: ' . $csv_path );
	}

	$headers    = array_map( 'trim', $headers );
	$headers[0] = preg_replace( '/^\xEF\xBB\xBF/', '', $headers[0] );
	$candidates = array();
	$stats      = array(
		'rows_read'             => 0,
		'mixed_candidate'       => 0,
		'mixed_individual'      => 0,
		'invalid_coordinates'   => 0,
		'outside_pilot_area'    => 0,
		'outside_address_scope' => 0,
		'candidate_rows'        => 0,
	);

	while ( false !== ( $values = fgetcsv( $handle ) ) ) {
		$stats['rows_read']++;
		$row = array();

		foreach ( $headers as $index => $header ) {
			$row[ $header ] = isset( $values[ $index ] ) ? trim( (string) $values[ $index ] ) : '';
		}

		$route_name = rh_row_first_text( $row, array( 'aptarnavimo_pavadinimas' ) );
		$access     = rh_classify_vasa_access( $route_name );

		if ( 'individual' === $access['status'] && in_array( 'BA', $access['tokens'] ?? array(), true ) ) {
			$stats['mixed_individual']++;
			continue;
		}

		if ( 'mixed_candidate' !== $access['status'] ) {
			continue;
		}

		$stats['mixed_candidate']++;
		$lat = rh_row_first_numeric( $row, array( 'lat', 'latitude', 'platuma', 'platuma_wgs', 'wgs84_lat', 'koord_lat' ) );
		$lng = rh_row_first_numeric( $row, array( 'lng', 'lon', 'longitude', 'ilguma', 'ilguma_wgs', 'wgs84_lng', 'koord_lng' ) );

		if ( ! rh_is_lithuania_wgs84( $lat, $lng ) ) {
			$stats['invalid_coordinates']++;
			continue;
		}

		if ( rh_vasa_distance_meters( (float) $lat, (float) $lng, (float) $args['center_lat'], (float) $args['center_lng'] ) > (float) $args['radius_m'] ) {
			$stats['outside_pilot_area']++;
			continue;
		}

		$address = rh_row_first_text( $row, array( 'aptarnaujamas_adresas', 'adresas', 'address' ) );

		if ( ! rh_vasa_address_matches_fragments( $address, (array) $args['address_fragments'] ) ) {
			$stats['outside_address_scope']++;
			continue;
		}

		$candidates[] = array(
			'lat'               => (float) $lat,
			'lng'               => (float) $lng,
			'access_class'      => 'mixed_candidate',
			'source_id'         => rh_vasa_candidate_source_id( $row, $lat, $lng, $route_name ),
			'waste_object_id'   => rh_row_first_text( $row, array( 'waste_object_id' ) ),
			'dumpster_id'       => rh_row_first_text( $row, array( 'dumpster_id' ) ),
			'inventory_number'  => rh_row_first_text( $row, array( 'inventorinis_nr' ) ),
			'install_type'      => rh_row_first_text( $row, array( 'irengimo_tipas' ) ),
			'route_name'        => $route_name,
			'address'           => $address,
			'owner'             => rh_row_first_text( $row, array( 'priklauso' ) ),
			'materials'         => array( 'MKA - mixed municipal waste' ),
			'unknown_materials' => array(),
		);
		$stats['candidate_rows']++;
	}

	fclose( $handle );

	return array(
		'candidates' => $candidates,
		'stats'      => $stats,
	);
}

function rh_prepare_vasa_mixed_import_groups_from_candidates( $candidates, $limit = 0 ) {
	$groups       = array();
	$bucket_index = array();

	rh_sort_vasa_candidates( $candidates );

	foreach ( $candidates as $candidate ) {
		$group_index = rh_find_vasa_group_index( $groups, $bucket_index, $candidate['lat'], $candidate['lng'] );

		if ( null === $group_index ) {
			if ( $limit > 0 && count( $groups ) >= $limit ) {
				continue;
			}

			$group_index = rh_create_vasa_group( $groups, $bucket_index, $candidate );
		}

		rh_add_vasa_candidate_to_group( $groups[ $group_index ], $candidate );
	}

	$points = array();
	$stats  = array(
		'total_grouped'            => count( $groups ),
		'skipped_address_conflict' => 0,
		'skipped_missing_address'  => 0,
		'prepared_points'          => 0,
	);

	foreach ( $groups as $group ) {
		$point = rh_finalize_vasa_mixed_group( $group );

		if ( ! empty( $point['skip_reason'] ) ) {
			$key = 'skipped_' . sanitize_key( $point['skip_reason'] );
			if ( ! isset( $stats[ $key ] ) ) {
				$stats[ $key ] = 0;
			}
			$stats[ $key ]++;
			continue;
		}

		$points[] = $point;
		$stats['prepared_points']++;
	}

	return array(
		'points' => $points,
		'stats'  => $stats,
	);
}

function rh_finalize_vasa_mixed_group( $group ) {
	$group           = rh_sort_vasa_group_values( $group );
	$addresses       = array_values( $group['addresses'] );
	$owners          = array_values( $group['owners'] );
	$primary_address = rh_vasa_group_primary_address( $group );
	$identity_ids    = rh_vasa_group_identity_ids( $group );
	$import_id       = 'vasa-mixed-site-' . substr( sha1( implode( '|', $identity_ids ) ), 0, 20 );

	if ( '' === $primary_address ) {
		return array(
			'skip_reason' => 'missing_address',
			'import_id'   => $import_id,
		);
	}

	if ( rh_vasa_group_has_address_conflict( $group ) ) {
		return array(
			'skip_reason' => 'address_conflict',
			'import_id'   => $import_id,
		);
	}

	return array(
		'import_id'    => $import_id,
		'post_status'  => 'publish',
		'title'        => 'VASA container site: ' . $primary_address,
		'address'      => $primary_address,
		'lat'          => round( (float) $group['lat'], 6 ),
		'lng'          => round( (float) $group['lng'], 6 ),
		'type'         => 'container',
		'provider'     => 'VASA',
		'materials'    => 'MKA - mixed municipal waste',
		'reason'       => 'Route contains BA without individual markers; imported as a strict central mixed municipal waste pilot point.',
		'private_meta' => array(
			'point_access_class'           => 'mixed_candidate',
			'point_vasa_row_count'         => (string) $group['rows_count'],
			'point_vasa_container_count'   => (string) max( 1, count( $group['dumpster_ids'] ) ),
			'point_needs_address_review'   => '0',
			'point_vasa_source_ids'        => wp_json_encode( array_values( $group['source_ids'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_waste_object_ids'  => wp_json_encode( array_values( $group['waste_object_ids'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_dumpster_ids'      => wp_json_encode( array_values( $group['dumpster_ids'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_inventory_numbers' => wp_json_encode( array_values( $group['inventory_numbers'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_install_types'     => wp_json_encode( array_values( $group['install_types'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_route_names'       => wp_json_encode( array_values( $group['route_names'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_service_addresses' => wp_json_encode( $addresses, JSON_UNESCAPED_UNICODE ),
			'point_vasa_priklauso_values'  => wp_json_encode( $owners, JSON_UNESCAPED_UNICODE ),
		),
	);
}

function rh_vasa_address_matches_fragments( $address, $fragments ) {
	$address = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( (string) $address, 'UTF-8' ) : strtoupper( (string) $address );

	foreach ( $fragments as $fragment ) {
		$fragment = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( (string) $fragment, 'UTF-8' ) : strtoupper( (string) $fragment );

		if ( '' !== $fragment && false !== strpos( $address, $fragment ) ) {
			return true;
		}
	}

	return false;
}

function rh_get_published_vasa_points_for_mixed_enrichment() {
	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => 'vasa' ),
			),
		)
	);

	$points = array();

	foreach ( $ids as $post_id ) {
		$lat = get_post_meta( (int) $post_id, 'point_lat', true );
		$lng = get_post_meta( (int) $post_id, 'point_lng', true );

		if ( ! rh_is_lithuania_wgs84( $lat, $lng ) ) {
			continue;
		}

		$points[] = array(
			'id'      => (int) $post_id,
			'lat'     => (float) $lat,
			'lng'     => (float) $lng,
			'address' => rh_normalize_vasa_group_address_for_conflict( get_post_meta( (int) $post_id, 'point_address', true ) ),
		);
	}

	return $points;
}

function rh_find_vasa_point_for_mixed_enrichment( $points, $lat, $lng, $address ) {
	$best_id       = 0;
	$best_distance = 15.01;

	foreach ( $points as $point ) {
		if ( '' !== $address && '' !== $point['address'] && $address !== $point['address'] ) {
			continue;
		}

		$distance = rh_vasa_distance_meters( $lat, $lng, (float) $point['lat'], (float) $point['lng'] );

		if ( $distance <= 15 && $distance < $best_distance ) {
			$best_id       = (int) $point['id'];
			$best_distance = $distance;
		}
	}

	return $best_id;
}

function rh_point_materials_to_list( $materials ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $materials );

	return array_values( array_filter( array_map( 'trim', is_array( $lines ) ? $lines : array() ), 'strlen' ) );
}

function rh_read_vasa_candidates_from_csv_file( $csv_path, $mode = 'public' ) {
	$mode = rh_normalize_vasa_import_mode( $mode );

	if ( ! file_exists( $csv_path ) || ! is_readable( $csv_path ) ) {
		return new WP_Error( 'rh_vasa_csv_missing', 'CSV file is not readable: ' . $csv_path );
	}

	if ( 0 === filesize( $csv_path ) ) {
		return new WP_Error( 'rh_vasa_csv_empty', 'CSV file is empty: ' . $csv_path );
	}

	$handle = fopen( $csv_path, 'rb' );

	if ( ! $handle ) {
		return new WP_Error( 'rh_vasa_csv_open', 'Could not open CSV file: ' . $csv_path );
	}

	$candidates = array();
	$headers    = fgetcsv( $handle );

	if ( ! is_array( $headers ) || empty( $headers ) ) {
		fclose( $handle );
		return new WP_Error( 'rh_vasa_csv_headers', 'Could not read CSV headers: ' . $csv_path );
	}

	$headers    = array_map( 'trim', $headers );
	$headers[0] = preg_replace( '/^\xEF\xBB\xBF/', '', $headers[0] );
	$stats      = array(
		'rows_read'           => 0,
		'valid_coordinates'   => 0,
		'invalid_coordinates' => 0,
		'public_candidate'    => 0,
		'shared_candidate'    => 0,
		'mixed_candidate'     => 0,
		'individual'          => 0,
		'unknown'             => 0,
	);

	while ( false !== ( $values = fgetcsv( $handle ) ) ) {
		if ( count( $values ) === 1 && '' === trim( (string) $values[0] ) ) {
			continue;
		}

		$stats['rows_read']++;
		$row = array();

		foreach ( $headers as $index => $header ) {
			$row[ $header ] = isset( $values[ $index ] ) ? trim( (string) $values[ $index ] ) : '';
		}

		$lat = rh_row_first_numeric( $row, array( 'lat', 'latitude', 'platuma', 'platuma_wgs', 'wgs84_lat', 'koord_lat' ) );
		$lng = rh_row_first_numeric( $row, array( 'lng', 'lon', 'longitude', 'ilguma', 'ilguma_wgs', 'wgs84_lng', 'koord_lng' ) );
		$route_name = rh_row_first_text( $row, array( 'aptarnavimo_pavadinimas' ) );
		$access     = rh_classify_vasa_access( $route_name );

		if ( isset( $stats[ $access['status'] ] ) ) {
			$stats[ $access['status'] ]++;
		}

		if ( rh_is_lithuania_wgs84( $lat, $lng ) ) {
			$stats['valid_coordinates']++;
		} else {
			$stats['invalid_coordinates']++;
		}

		$candidate = rh_prepare_vasa_candidate_from_row( $row, $mode );

		if ( is_wp_error( $candidate ) ) {
			continue;
		}

		$candidates[] = $candidate;
	}

	if ( ! feof( $handle ) ) {
		fclose( $handle );
		return new WP_Error( 'rh_vasa_csv_read', 'CSV reading stopped before end of file: ' . $csv_path );
	}

	fclose( $handle );

	return array_merge( $stats, array( 'candidates' => $candidates ) );
}

function rh_prepare_vasa_candidate_from_row( $row, $mode = 'public' ) {
	$mode = rh_normalize_vasa_import_mode( $mode );
	$lat = rh_row_first_numeric( $row, array( 'lat', 'latitude', 'platuma', 'platuma_wgs', 'wgs84_lat', 'koord_lat' ) );
	$lng = rh_row_first_numeric( $row, array( 'lng', 'lon', 'longitude', 'ilguma', 'ilguma_wgs', 'wgs84_lng', 'koord_lng' ) );

	if ( ! rh_is_lithuania_wgs84( $lat, $lng ) ) {
		return new WP_Error( 'rh_vasa_coordinates', 'VASA: no valid WGS84 coordinates.' );
	}

	$route_name = rh_row_first_text( $row, array( 'aptarnavimo_pavadinimas' ) );
	$access     = rh_classify_vasa_access( $route_name );
	$required   = 'shared' === $mode ? 'shared_candidate' : 'public_candidate';

	$allowed = $required === $access['status'];

	if ( ! $allowed ) {
		return new WP_Error( 'rh_vasa_' . $access['status'], 'VASA: route is not ' . $required . '.' );
	}

	$material = 'shared' === $mode ? rh_classify_vasa_shared_material( $route_name ) : rh_classify_vasa_material( $route_name );

	return array(
		'lat'               => (float) $lat,
		'lng'               => (float) $lng,
		'access_class'      => $access['status'],
		'source_id'         => rh_vasa_candidate_source_id( $row, $lat, $lng, $route_name ),
		'waste_object_id'   => rh_row_first_text( $row, array( 'waste_object_id' ) ),
		'dumpster_id'       => rh_row_first_text( $row, array( 'dumpster_id' ) ),
		'inventory_number'  => rh_row_first_text( $row, array( 'inventorinis_nr' ) ),
		'install_type'      => rh_row_first_text( $row, array( 'irengimo_tipas' ) ),
		'route_name'        => $route_name,
		'address'           => rh_row_first_text( $row, array( 'aptarnaujamas_adresas', 'adresas', 'address' ) ),
		'owner'             => rh_row_first_text( $row, array( 'priklauso' ) ),
		'materials'         => $material['materials'],
		'unknown_materials' => $material['unknown_codes'],
	);
}

function rh_vasa_candidate_source_id( $row, $lat, $lng, $route_name ) {
	$parts = array(
		'waste:' . rh_row_first_text( $row, array( 'waste_object_id' ) ),
		'dumpster:' . rh_row_first_text( $row, array( 'dumpster_id' ) ),
		'inventory:' . rh_row_first_text( $row, array( 'inventorinis_nr' ) ),
	);

	$parts = array_values(
		array_filter(
			$parts,
			static function ( $part ) {
				return ! preg_match( '/:$/', $part );
			}
		)
	);

	if ( $parts ) {
		sort( $parts, SORT_STRING );
		return implode( '|', $parts );
	}

	return 'row:' . sha1( number_format( (float) $lat, 6, '.', '' ) . '|' . number_format( (float) $lng, 6, '.', '' ) . '|' . $route_name );
}

function rh_prepare_vasa_import_row( $row ) {
	$lat = rh_row_first_numeric( $row, array( 'lat', 'latitude', 'platuma', 'platuma_wgs', 'wgs84_lat', 'koord_lat' ) );
	$lng = rh_row_first_numeric( $row, array( 'lng', 'lon', 'longitude', 'ilguma', 'ilguma_wgs', 'wgs84_lng', 'koord_lng' ) );

	if ( ! rh_is_lithuania_wgs84( $lat, $lng ) ) {
		return new WP_Error( 'rh_vasa_coordinates', 'VASA: нет валидных WGS84-координат.' );
	}

	$service_name = rh_row_first_text( $row, array( 'aptarnavimo_pavadinimas' ) );
	$access       = rh_classify_vasa_access( $service_name );

	if ( 'individual' === $access['status'] ) {
		return new WP_Error( 'rh_vasa_individual', 'VASA: aptarnavimo_pavadinimas содержит индивидуальный маркер.' );
	}

	if ( 'public_candidate' !== $access['status'] ) {
		return new WP_Error( 'rh_vasa_' . $access['status'], 'VASA: маршрут не является public_candidate.' );
	}

	$material = rh_classify_vasa_material( $service_name );
	$owner    = rh_row_first_text( $row, array( 'priklauso', 'savininkas', 'valdytojas', 'imone', 'organizacija', 'owner' ) );

	$address = rh_row_first_text( $row, array( 'adresas', 'address', 'vieta', 'gatve', 'gatvė', 'aptarnaujamas_adresas' ) );
	$id      = rh_row_first_text( $row, array( '_id', 'id', 'inventorinis_nr', 'konteineris', 'container_id' ) );

	return array(
		'import_id' => $id ? $id : sha1( wp_json_encode( $row ) ),
		'title'     => $address ? $address : 'VASA container point',
		'address'   => $address,
		'lat'       => $lat,
		'lng'       => $lng,
		'type'      => 'container',
		'provider'  => 'VASA',
		'materials' => implode( "\n", $material['materials'] ),
		'reason'    => 'Маршрут содержит VIESAS; точка является кандидатом на общую инфраструктуру и требует проверки перед публикацией. priklauso: ' . ( $owner ? $owner : 'пусто' ) . ' — диагностическое значение.',
	);
}

function rh_prepare_vasa_import_groups( $rows, $limit, $mode = 'public' ) {
	$candidates = array();

	foreach ( $rows as $row ) {
		$candidate = rh_prepare_vasa_candidate_from_row( $row, $mode );

		if ( ! is_wp_error( $candidate ) ) {
			$candidates[] = $candidate;
		}
	}

	return rh_prepare_vasa_import_groups_from_candidates( $candidates, $limit, $mode );
}

function rh_prepare_vasa_import_groups_from_candidates( $candidates, $limit, $mode = 'public' ) {
	$prepared = rh_prepare_vasa_import_groups_from_candidates_with_stats( $candidates, $limit, $mode );

	return $prepared['points'];
}

function rh_prepare_vasa_import_groups_from_candidates_with_stats( $candidates, $limit, $mode = 'public' ) {
	$mode         = rh_normalize_vasa_import_mode( $mode );
	$groups       = array();
	$bucket_index = array();

	rh_sort_vasa_candidates( $candidates );

	foreach ( $candidates as $candidate ) {
		$group_index = rh_find_vasa_group_index( $groups, $bucket_index, $candidate['lat'], $candidate['lng'] );

		if ( null === $group_index ) {
			if ( $limit > 0 && count( $groups ) >= $limit ) {
				continue;
			}

			$group_index = rh_create_vasa_group( $groups, $bucket_index, $candidate );
		}

		rh_add_vasa_candidate_to_group( $groups[ $group_index ], $candidate );
	}

	$points = array();
	$stats  = array(
		'total_grouped'             => count( $groups ),
		'total_shared_grouped'      => 'shared' === $mode ? count( $groups ) : 0,
		'recognized_material'       => 0,
		'skipped_unknown_material'  => 0,
		'skipped_address_conflict'  => 0,
		'skipped_missing_address'   => 0,
		'publish_candidates'        => 0,
		'material_combinations'     => array(),
	);

	foreach ( $groups as $group ) {
		$stats_group = rh_sort_vasa_group_values( $group );

		if ( ! empty( $stats_group['materials'] ) ) {
			$stats['recognized_material']++;
			$combination = rh_vasa_material_combination_key( implode( "\n", array_values( $stats_group['materials'] ) ) );
			if ( ! isset( $stats['material_combinations'][ $combination ] ) ) {
				$stats['material_combinations'][ $combination ] = 0;
			}
			$stats['material_combinations'][ $combination ]++;
		}

		$point = rh_finalize_vasa_group( $group, $mode );

		if ( ! empty( $point['skip_reason'] ) ) {
			$skip_key = 'skipped_' . sanitize_key( $point['skip_reason'] );
			if ( ! isset( $stats[ $skip_key ] ) ) {
				$stats[ $skip_key ] = 0;
			}
			$stats[ $skip_key ]++;
			continue;
		}

		if ( 'publish' === ( $point['post_status'] ?? '' ) ) {
			$stats['publish_candidates']++;
		}

		$points[] = $point;
	}

	ksort( $stats['material_combinations'], SORT_STRING );

	return array(
		'points' => $points,
		'stats'  => $stats,
	);
}

function rh_sort_vasa_candidates( &$candidates ) {
	usort(
		$candidates,
		static function ( $a, $b ) {
			$lat_compare = (float) $a['lat'] <=> (float) $b['lat'];

			if ( 0 !== $lat_compare ) {
				return $lat_compare;
			}

			$lng_compare = (float) $a['lng'] <=> (float) $b['lng'];

			if ( 0 !== $lng_compare ) {
				return $lng_compare;
			}

			return strcmp( (string) $a['source_id'], (string) $b['source_id'] );
		}
	);
}

function rh_create_vasa_group( &$groups, &$bucket_index, $prepared ) {
	$group_index = count( $groups );
	$lat         = (float) $prepared['lat'];
	$lng         = (float) $prepared['lng'];

	$groups[] = array(
		'lat'                => $lat,
		'lng'                => $lng,
		'lat_sum'            => 0.0,
		'lng_sum'            => 0.0,
		'rows_count'         => 0,
		'source_ids'         => array(),
		'waste_object_ids'   => array(),
		'dumpster_ids'       => array(),
		'inventory_numbers'  => array(),
		'install_types'      => array(),
		'route_names'        => array(),
		'addresses'          => array(),
		'address_stats'      => array(),
		'owners'             => array(),
		'materials'          => array(),
		'unknown_materials'  => array(),
	);

	foreach ( rh_vasa_bucket_keys( $lat, $lng ) as $bucket_key ) {
		if ( ! isset( $bucket_index[ $bucket_key ] ) ) {
			$bucket_index[ $bucket_key ] = array();
		}

		$bucket_index[ $bucket_key ][] = $group_index;
	}

	return $group_index;
}

function rh_add_vasa_candidate_to_group( &$group, $candidate ) {
	$lat = (float) $candidate['lat'];
	$lng = (float) $candidate['lng'];

	$group['lat_sum']    += $lat;
	$group['lng_sum']    += $lng;
	$group['rows_count'] += 1;
	$group['lat']         = $group['lat_sum'] / $group['rows_count'];
	$group['lng']         = $group['lng_sum'] / $group['rows_count'];

	rh_vasa_group_add_value( $group['source_ids'], $candidate['source_id'] );
	rh_vasa_group_add_value( $group['waste_object_ids'], $candidate['waste_object_id'] );
	rh_vasa_group_add_value( $group['dumpster_ids'], $candidate['dumpster_id'] );
	rh_vasa_group_add_value( $group['inventory_numbers'], $candidate['inventory_number'] );
	rh_vasa_group_add_value( $group['install_types'], $candidate['install_type'] );
	rh_vasa_group_add_value( $group['route_names'], $candidate['route_name'] );
	rh_vasa_group_add_value( $group['addresses'], $candidate['address'] );
	rh_vasa_group_add_address_stat( $group, $candidate );
	rh_vasa_group_add_value( $group['owners'], $candidate['owner'] );

	foreach ( $candidate['materials'] as $material_label ) {
		rh_vasa_group_add_value( $group['materials'], $material_label );
	}

	foreach ( $candidate['unknown_materials'] as $unknown_code ) {
		rh_vasa_group_add_value( $group['unknown_materials'], $unknown_code );
	}
}

function rh_add_vasa_row_to_group( &$group, $row, $prepared ) {
	$candidate = rh_prepare_vasa_candidate_from_row( $row );

	if ( ! is_wp_error( $candidate ) ) {
		rh_add_vasa_candidate_to_group( $group, $candidate );
	}
}

function rh_finalize_vasa_group( $group, $mode = 'public' ) {
	$mode            = rh_normalize_vasa_import_mode( $mode );
	$group           = rh_sort_vasa_group_values( $group );
	$addresses       = array_values( $group['addresses'] );
	$owners          = array_values( $group['owners'] );
	$materials       = array_values( $group['materials'] );
	$primary_address = rh_vasa_group_primary_address( $group );
	$address_note    = count( $addresses ) > 1 ? ' Адрес площадки требует ручной проверки по координатам: в группе несколько обслуживаемых адресов.' : '';
	$owner_label     = $owners ? implode( ', ', $owners ) : 'пусто';
	$container_count = max( 1, count( $group['dumpster_ids'] ) );
	$identity_ids    = rh_vasa_group_identity_ids( $group );
	$import_id       = 'vasa-site-' . substr( sha1( implode( '|', $identity_ids ) ), 0, 20 );

	if ( 'shared' === $mode ) {
		if ( empty( $materials ) ) {
			return array(
				'skip_reason' => 'unknown_material',
				'import_id'   => $import_id,
			);
		}

		if ( '' === $primary_address ) {
			return array(
				'skip_reason' => 'missing_address',
				'import_id'   => $import_id,
			);
		}

		if ( rh_vasa_group_has_address_conflict( $group ) ) {
			return array(
				'skip_reason' => 'address_conflict',
				'import_id'   => $import_id,
			);
		}
	}

	$point = array(
		'import_id'    => $import_id,
		'title'        => $primary_address ? 'VASA container site: ' . $primary_address : 'VASA container site',
		'address'      => $primary_address,
		'lat'          => round( (float) $group['lat'], 6 ),
		'lng'          => round( (float) $group['lng'], 6 ),
		'type'         => 'container',
		'provider'     => 'VASA',
		'materials'    => implode( "\n", $materials ),
		'reason'       => 'Маршрут содержит VIESAS; точка является кандидатом на общую инфраструктуру и требует проверки перед публикацией. priklauso: ' . $owner_label . ' — диагностическое значение.' . $address_note,
		'private_meta' => array(
			'point_vasa_row_count'         => (string) $group['rows_count'],
			'point_vasa_container_count'   => (string) $container_count,
			'point_needs_address_review'   => count( $addresses ) > 1 ? '1' : '0',
			'point_vasa_source_ids'        => wp_json_encode( array_values( $group['source_ids'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_waste_object_ids'  => wp_json_encode( array_values( $group['waste_object_ids'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_dumpster_ids'      => wp_json_encode( array_values( $group['dumpster_ids'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_inventory_numbers' => wp_json_encode( array_values( $group['inventory_numbers'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_install_types'     => wp_json_encode( array_values( $group['install_types'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_route_names'       => wp_json_encode( array_values( $group['route_names'] ), JSON_UNESCAPED_UNICODE ),
			'point_vasa_service_addresses' => wp_json_encode( $addresses, JSON_UNESCAPED_UNICODE ),
			'point_vasa_priklauso_values'  => wp_json_encode( $owners, JSON_UNESCAPED_UNICODE ),
			'point_vasa_unknown_materials' => wp_json_encode( array_values( $group['unknown_materials'] ), JSON_UNESCAPED_UNICODE ),
		),
	);

	if ( 'shared' === $mode ) {
		$point['post_status'] = 'publish';
		$point['reason'] = 'Route contains BENDRI/BENDRO NAUDOJIMO without individual markers; recognized shared recycling materials are present. Published automatically as a shared VASA container site.';
		$point['private_meta']['point_access_class'] = 'shared_candidate';
		$point['private_meta']['point_needs_address_review'] = '0';
	} else {
		$point['private_meta']['point_access_class'] = 'public_candidate';
	}

	return $point;
}

function rh_sort_vasa_group_values( $group ) {
	foreach ( array( 'source_ids', 'waste_object_ids', 'dumpster_ids', 'inventory_numbers', 'install_types', 'route_names', 'addresses', 'owners', 'materials', 'unknown_materials' ) as $key ) {
		if ( isset( $group[ $key ] ) && is_array( $group[ $key ] ) ) {
			$group[ $key ] = array_values( array_unique( array_filter( array_map( 'strval', $group[ $key ] ), 'strlen' ) ) );
			sort( $group[ $key ], SORT_STRING );
		}
	}

	return $group;
}

function rh_vasa_group_identity_ids( $group ) {
	$identity_ids = array();

	foreach ( array( 'waste_object_ids' => 'waste', 'dumpster_ids' => 'dumpster' ) as $key => $prefix ) {
		foreach ( $group[ $key ] ?? array() as $value ) {
			$value = trim( (string) $value );

			if ( '' !== $value ) {
				$identity_ids[] = $prefix . ':' . $value;
			}
		}
	}

	if ( empty( $identity_ids ) ) {
		$identity_ids[] = 'coords:' . number_format( (float) $group['lat'], 5, '.', '' ) . ',' . number_format( (float) $group['lng'], 5, '.', '' );
	}

	sort( $identity_ids, SORT_STRING );

	return $identity_ids;
}

function rh_find_vasa_group_index( $groups, $bucket_index, $lat, $lng ) {
	$checked = array();

	foreach ( rh_vasa_bucket_keys( (float) $lat, (float) $lng ) as $bucket_key ) {
		if ( empty( $bucket_index[ $bucket_key ] ) ) {
			continue;
		}

		foreach ( $bucket_index[ $bucket_key ] as $group_index ) {
			if ( isset( $checked[ $group_index ] ) || empty( $groups[ $group_index ] ) ) {
				continue;
			}

			$checked[ $group_index ] = true;

			if ( rh_vasa_distance_meters( (float) $lat, (float) $lng, (float) $groups[ $group_index ]['lat'], (float) $groups[ $group_index ]['lng'] ) <= 15 ) {
				return $group_index;
			}
		}
	}

	return null;
}

function rh_vasa_bucket_keys( $lat, $lng ) {
	$cell       = 0.00015;
	$lat_bucket = (int) floor( (float) $lat / $cell );
	$lng_bucket = (int) floor( (float) $lng / $cell );
	$keys       = array();

	for ( $lat_offset = -1; $lat_offset <= 1; $lat_offset++ ) {
		for ( $lng_offset = -1; $lng_offset <= 1; $lng_offset++ ) {
			$keys[] = ( $lat_bucket + $lat_offset ) . ':' . ( $lng_bucket + $lng_offset );
		}
	}

	return $keys;
}

function rh_vasa_distance_meters( $lat1, $lng1, $lat2, $lng2 ) {
	$earth_radius = 6371000;
	$lat_delta    = deg2rad( $lat2 - $lat1 );
	$lng_delta    = deg2rad( $lng2 - $lng1 );
	$a            = sin( $lat_delta / 2 ) * sin( $lat_delta / 2 ) + cos( deg2rad( $lat1 ) ) * cos( deg2rad( $lat2 ) ) * sin( $lng_delta / 2 ) * sin( $lng_delta / 2 );

	return $earth_radius * 2 * atan2( sqrt( $a ), sqrt( 1 - $a ) );
}

function rh_vasa_group_add_value( &$values, $value ) {
	$value = trim( (string) $value );

	if ( '' !== $value ) {
		$values[ $value ] = $value;
	}
}

function rh_vasa_group_add_address_stat( &$group, $candidate ) {
	$address = trim( (string) ( $candidate['address'] ?? '' ) );

	if ( '' === $address ) {
		return;
	}

	if ( empty( $group['address_stats'][ $address ] ) ) {
		$group['address_stats'][ $address ] = array(
			'count'   => 0,
			'lat_sum' => 0.0,
			'lng_sum' => 0.0,
		);
	}

	$group['address_stats'][ $address ]['count']++;
	$group['address_stats'][ $address ]['lat_sum'] += (float) $candidate['lat'];
	$group['address_stats'][ $address ]['lng_sum'] += (float) $candidate['lng'];
}

function rh_vasa_group_primary_address( $group ) {
	$stats = $group['address_stats'] ?? array();

	if ( empty( $stats ) ) {
		$addresses = array_values( $group['addresses'] ?? array() );
		return $addresses[0] ?? '';
	}

	$target_lat = (float) ( $group['lat'] ?? 0 );
	$target_lng = (float) ( $group['lng'] ?? 0 );
	$best_address = '';
	$best_count = -1;
	$best_distance = PHP_FLOAT_MAX;

	foreach ( $stats as $address => $data ) {
		$count = (int) ( $data['count'] ?? 0 );
		$lat = $count > 0 ? (float) $data['lat_sum'] / $count : $target_lat;
		$lng = $count > 0 ? (float) $data['lng_sum'] / $count : $target_lng;
		$distance = rh_vasa_distance_meters( $target_lat, $target_lng, $lat, $lng );

		if ( $count > $best_count || ( $count === $best_count && $distance < $best_distance ) ) {
			$best_address = (string) $address;
			$best_count = $count;
			$best_distance = $distance;
		}
	}

	return $best_address;
}

function rh_vasa_group_has_address_conflict( $group ) {
	$normalized = array();

	foreach ( $group['addresses'] ?? array() as $address ) {
		$address = rh_normalize_vasa_group_address_for_conflict( $address );

		if ( '' !== $address ) {
			$normalized[ $address ] = true;
		}
	}

	return count( $normalized ) > 1;
}

function rh_normalize_vasa_group_address_for_conflict( $address ) {
	$address = preg_replace( '/\s+/u', ' ', trim( (string) $address ) );
	$address = trim( $address, " \t\n\r\0\x0B,.;" );

	return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $address, 'UTF-8' ) : strtoupper( $address );
}

function rh_vasa_material_combination_key( $materials ) {
	$codes = array();

	foreach ( preg_split( '/\r\n|\r|\n/', (string) $materials ) as $material ) {
		$material = trim( $material );

		if ( '' === $material ) {
			continue;
		}

		$codes[] = strtok( $material, ' ' );
	}

	$codes = array_values( array_unique( array_filter( $codes, 'strlen' ) ) );
	sort( $codes, SORT_STRING );

	return $codes ? implode( '+', $codes ) : 'UNKNOWN';
}

function rh_classify_vasa_access( string $route_name ): array {
	$normalized = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $route_name, 'UTF-8' ) : strtoupper( $route_name );
	$tokens     = preg_split( '/[^\p{L}]+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY );
	$tokens     = is_array( $tokens ) ? $tokens : array();
	$markers    = array(
		'ind'        => 0,
		'idv'        => 0,
		'individual' => 0,
		'invidual'   => 0,
	);
	$has_public = false;
	$has_shared = false;
	$has_mixed  = false;

	foreach ( $tokens as $token ) {
		if ( 'IND' === $token ) {
			$markers['ind']++;
		}

		if ( 'IDV' === $token ) {
			$markers['idv']++;
		}

		if ( 0 === strpos( $token, 'INDIVIDUAL' ) ) {
			$markers['individual']++;
		}

		if ( 0 === strpos( $token, 'INVIDUAL' ) ) {
			$markers['invidual']++;
		}

		if ( 'VIESAS' === $token ) {
			$has_public = true;
		}

		if ( 0 === strpos( $token, 'BENDR' ) ) {
			$has_shared = true;
		}

		if ( 'BA' === $token ) {
			$has_mixed = true;
		}
	}

	if ( array_sum( $markers ) > 0 ) {
		$status = 'individual';
	} elseif ( $has_public ) {
		$status = 'public_candidate';
	} elseif ( $has_shared ) {
		$status = 'shared_candidate';
	} elseif ( $has_mixed ) {
		$status = 'mixed_candidate';
	} else {
		$status = 'unknown';
	}

	return array(
		'status'  => $status,
		'tokens'  => $tokens,
		'markers' => $markers,
	);
}

function rh_classify_vasa_material( string $route_name ): array {
	$normalized = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $route_name, 'UTF-8' ) : strtoupper( $route_name );
	$tokens     = preg_split( '/[^\p{L}]+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY );
	$tokens     = is_array( $tokens ) ? $tokens : array();
	$materials  = array();
	$unknown    = array();

	if ( in_array( 'MKA', $tokens, true ) ) {
		$materials['MKA'] = 'MKA - mixed municipal waste';
	}

	if ( preg_match( '/(^|[^\p{L}])POP[^\p{L}]+PET($|[^\p{L}])/u', $normalized ) ) {
		$materials['PAPER']     = 'PAPER - paper/cardboard packaging';
		$materials['PACKAGING'] = 'PACKAGING - plastic/metal/combined packaging';
	}

	if ( in_array( 'STIKL', $tokens, true ) ) {
		$materials['STIKL'] = 'STIKL - glass packaging';
	}

	if ( empty( $materials ) ) {
		$unknown[] = $route_name;
	}

	return array(
		'materials'     => array_values( $materials ),
		'unknown_codes' => array_values( array_unique( $unknown ) ),
		'tokens'        => $tokens,
	);
}

function rh_classify_vasa_shared_material( string $route_name ): array {
	$normalized = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $route_name, 'UTF-8' ) : strtoupper( $route_name );
	$tokens     = preg_split( '/[^\p{L}]+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY );
	$tokens     = is_array( $tokens ) ? $tokens : array();
	$materials  = array();
	$unknown    = array();

	if ( in_array( 'POP', $tokens, true ) ) {
		$materials['PAPER'] = 'PAPER - paper/cardboard packaging';
	}

	if ( in_array( 'PP', $tokens, true ) ) {
		$materials['PAPER']     = 'PAPER - paper/cardboard packaging';
		$materials['PACKAGING'] = 'PACKAGING - plastic/metal/combined packaging';
	}

	if ( in_array( 'STIKLAS', $tokens, true ) ) {
		$materials['STIKL'] = 'STIKL - glass packaging';
	}

	if ( empty( $materials ) ) {
		$unknown[] = $route_name;
	}

	return array(
		'materials'     => array_values( $materials ),
		'unknown_codes' => array_values( array_unique( $unknown ) ),
		'tokens'        => $tokens,
	);
}

function rh_prepare_atvr_import_row( $row ) {
	$code = rh_normalize_waste_code( rh_row_first_text( $row, array( 'atliekos_kodas', 'atlieka_kodas', 'kodas', 'atliekos_kod' ) ) );
	$materials = rh_atvr_materials_for_code( $code );

	if ( ! $materials ) {
		return new WP_Error( 'rh_atvr_code', 'ATVR: код отходов не входит в разрешённый список.' );
	}

	if ( ! rh_atvr_status_is_active( $row ) || ! rh_atvr_valid_until_ok( $row ) || rh_atvr_own_waste_only( $row ) || ! rh_atvr_activity_is_collection( $row ) ) {
		return new WP_Error( 'rh_atvr_filters', 'ATVR: запись не прошла консервативные фильтры.' );
	}

	$coords = rh_atvr_lks94_to_wgs84_from_row( $row );

	if ( is_wp_error( $coords ) ) {
		return $coords;
	}

	$address  = rh_row_first_text( $row, array( 'adresas', 'address', 'vieta', 'tvarkymo_vietos_adresas' ) );
	$provider = rh_row_first_text( $row, array( 'imones_pavadinimas', 'tvarkytojas', 'pavadinimas', 'juridinio_asmens_pavadinimas' ) );
	$id       = rh_row_first_text( $row, array( '_id', 'id', 'patvirtinimo_id', 'registro_id' ) );

	return array(
		'import_id' => $id ? $id : sha1( wp_json_encode( $row ) ),
		'title'     => $provider ? $provider : 'ATVR collection point',
		'address'   => $address,
		'lat'       => $coords['lat'],
		'lng'       => $coords['lng'],
		'type'      => 'site',
		'provider'  => $provider ? $provider : 'ATVR / GPAIS',
		'materials' => $materials,
		'reason'    => 'ATVR: код ' . $code . ' разрешён, площадка активна, срок не истёк, не только свои отходы, деятельность похожа на приём/сбор.',
	);
}

function rh_classify_vasa_point_upsert_result( $point ) {
	$existing_id = rh_find_existing_point_for_upsert( 'vasa', $point );

	if ( ! $existing_id ) {
		return 'created';
	}

	return 'publish' === get_post_status( $existing_id ) ? 'published_skipped' : 'updated';
}

function rh_build_existing_vasa_points_index() {
	$ids = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => 'vasa' ),
			),
		)
	);

	$index = array(
		'import_id' => array(),
		'waste'     => array(),
		'dumpster'  => array(),
		'status'    => array(),
	);

	foreach ( $ids as $post_id ) {
		$post_id = (int) $post_id;
		$status  = get_post_status( $post_id );
		$index['status'][ $post_id ] = $status;
		$import_id = trim( (string) get_post_meta( $post_id, 'point_import_id', true ) );

		if ( '' !== $import_id ) {
			$index['import_id'][ $import_id ][] = $post_id;
		}

		foreach ( rh_vasa_decode_json_list( get_post_meta( $post_id, 'point_vasa_waste_object_ids', true ) ) as $value ) {
			$index['waste'][ $value ][] = $post_id;
		}

		foreach ( rh_vasa_decode_json_list( get_post_meta( $post_id, 'point_vasa_dumpster_ids', true ) ) as $value ) {
			$index['dumpster'][ $value ][] = $post_id;
		}
	}

	return $index;
}

function rh_classify_vasa_point_upsert_result_with_index( $point, $index ) {
	$match = rh_find_existing_vasa_point_from_index( $point, $index );

	if ( is_wp_error( $match ) ) {
		return $match;
	}

	if ( empty( $match['post_id'] ) ) {
		return 'created';
	}

	return 'publish' === ( $match['status'] ?? '' ) ? 'published_skipped' : 'updated';
}

function rh_find_existing_vasa_point_from_index( $point, $index ) {
	$post_ids = rh_vasa_point_matching_ids_from_index( $point, $index );

	if ( empty( $post_ids ) ) {
		return array( 'post_id' => 0, 'status' => '' );
	}

	$published = array_values(
		array_filter(
			$post_ids,
			static function ( $post_id ) use ( $index ) {
				return 'publish' === ( $index['status'][ $post_id ] ?? '' );
			}
		)
	);

	if ( ! empty( $published ) ) {
		sort( $published, SORT_NUMERIC );
		return array(
			'post_id'  => (int) $published[0],
			'status'   => 'publish',
			'conflict' => count( $post_ids ) > 1 ? 'multiple_matches_with_published' : '',
		);
	}

	if ( count( $post_ids ) > 1 ) {
		sort( $post_ids, SORT_NUMERIC );
		return new WP_Error( 'rh_vasa_duplicate_conflict', 'VASA conflict: multiple existing non-published points match ' . ( $point['import_id'] ?? '' ) . ': ' . implode( ', ', $post_ids ) );
	}

	$post_id = (int) $post_ids[0];

	return array(
		'post_id' => $post_id,
		'status'  => (string) ( $index['status'][ $post_id ] ?? get_post_status( $post_id ) ),
	);
}

function rh_vasa_point_matching_ids_from_index( $point, $index ) {
	$matches = array();
	$import_id = trim( (string) ( $point['import_id'] ?? '' ) );

	if ( '' !== $import_id && ! empty( $index['import_id'][ $import_id ] ) ) {
		foreach ( $index['import_id'][ $import_id ] as $post_id ) {
			$matches[ (int) $post_id ] = true;
		}
	}

	$private_meta = $point['private_meta'] ?? array();

	foreach ( rh_vasa_decode_json_list( $private_meta['point_vasa_waste_object_ids'] ?? '' ) as $value ) {
		foreach ( $index['waste'][ $value ] ?? array() as $post_id ) {
			$matches[ (int) $post_id ] = true;
		}
	}

	foreach ( rh_vasa_decode_json_list( $private_meta['point_vasa_dumpster_ids'] ?? '' ) as $value ) {
		foreach ( $index['dumpster'][ $value ] ?? array() as $post_id ) {
			$matches[ (int) $post_id ] = true;
		}
	}

	$post_ids = array_keys( $matches );
	sort( $post_ids, SORT_NUMERIC );

	return $post_ids;
}

function rh_vasa_point_conflict_message_from_index( $point, $index ) {
	$post_ids = rh_vasa_point_matching_ids_from_index( $point, $index );

	if ( count( $post_ids ) <= 1 ) {
		return '';
	}

	$published = array_values(
		array_filter(
			$post_ids,
			static function ( $post_id ) use ( $index ) {
				return 'publish' === ( $index['status'][ $post_id ] ?? '' );
			}
		)
	);

	return sprintf(
		'VASA conflict for %s: matched existing posts %s%s.',
		(string) ( $point['import_id'] ?? '' ),
		implode( ', ', $post_ids ),
		$published ? '; published has priority' : ''
	);
}

function rh_vasa_point_has_published_match_from_index( $point, $index ) {
	foreach ( rh_vasa_point_matching_ids_from_index( $point, $index ) as $post_id ) {
		if ( 'publish' === ( $index['status'][ $post_id ] ?? '' ) ) {
			return true;
		}
	}

	return false;
}

function rh_upsert_vasa_point_draft_with_index( $point, &$index ) {
	$match = rh_find_existing_vasa_point_from_index( $point, $index );

	if ( is_wp_error( $match ) ) {
		return $match;
	}

	$existing_id = (int) ( $match['post_id'] ?? 0 );

	if ( $existing_id && 'publish' === ( $match['status'] ?? '' ) ) {
		return 'published_skipped';
	}

	if ( $existing_id ) {
		$existing_import_id = get_post_meta( $existing_id, 'point_import_id', true );

		if ( '' !== trim( (string) $existing_import_id ) ) {
			$point['import_id'] = trim( (string) $existing_import_id );
		}
	}

	$postarr = array(
		'post_type'   => 'rh_point',
		'post_status' => $existing_id ? get_post_status( $existing_id ) : rh_vasa_point_new_post_status( $point ),
		'post_title'  => $point['title'],
	);

	if ( $existing_id ) {
		$postarr['ID'] = $existing_id;
	}

	$post_id = wp_insert_post( $postarr, true );

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	rh_update_point_import_meta( (int) $post_id, 'vasa', $point );

	if ( $existing_id ) {
		rh_remove_vasa_point_from_existing_index( $index, (int) $post_id );
	}

	rh_add_vasa_point_to_existing_index( $index, (int) $post_id, $point, get_post_status( $post_id ) );

	return $existing_id ? 'updated' : 'created';
}

function rh_vasa_point_new_post_status( $point ) {
	$status = sanitize_key( $point['post_status'] ?? 'draft' );

	return in_array( $status, array( 'draft', 'pending', 'publish' ), true ) ? $status : 'draft';
}

function rh_add_vasa_point_to_existing_index( &$index, $post_id, $point, $status ) {
	$post_id = (int) $post_id;
	$index['status'][ $post_id ] = $status;
	rh_add_vasa_index_post_id( $index['import_id'], $point['import_id'] ?? '', $post_id );
	$private_meta = $point['private_meta'] ?? array();

	foreach ( rh_vasa_decode_json_list( $private_meta['point_vasa_waste_object_ids'] ?? '' ) as $value ) {
		rh_add_vasa_index_post_id( $index['waste'], $value, $post_id );
	}

	foreach ( rh_vasa_decode_json_list( $private_meta['point_vasa_dumpster_ids'] ?? '' ) as $value ) {
		rh_add_vasa_index_post_id( $index['dumpster'], $value, $post_id );
	}
}

function rh_add_vasa_index_post_id( &$section, $key, $post_id ) {
	$key     = trim( (string) $key );
	$post_id = (int) $post_id;

	if ( '' === $key || $post_id <= 0 ) {
		return;
	}

	if ( empty( $section[ $key ] ) || ! is_array( $section[ $key ] ) ) {
		$section[ $key ] = array();
	}

	$existing = array_map( 'intval', $section[ $key ] );

	if ( ! in_array( $post_id, $existing, true ) ) {
		$section[ $key ][] = $post_id;
	}
}

function rh_remove_vasa_point_from_existing_index( array &$index, int $post_id ): void {
	foreach ( array( 'import_id', 'waste', 'dumpster' ) as $section_key ) {
		if ( empty( $index[ $section_key ] ) || ! is_array( $index[ $section_key ] ) ) {
			continue;
		}

		foreach ( $index[ $section_key ] as $key => $post_ids ) {
			if ( ! is_array( $post_ids ) ) {
				continue;
			}

			$filtered = array_values(
				array_filter(
					$post_ids,
					static function ( $indexed_post_id ) use ( $post_id ) {
						return (int) $indexed_post_id !== $post_id;
					}
				)
			);

			if ( empty( $filtered ) ) {
				unset( $index[ $section_key ][ $key ] );
			} else {
				$index[ $section_key ][ $key ] = $filtered;
			}
		}
	}
}

function rh_find_existing_point_for_upsert( $source_key, $point ) {
	$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );
	$exact    = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => $statuses,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array( 'key' => 'point_source', 'value' => $source_key ),
				array( 'key' => 'point_import_id', 'value' => $point['import_id'] ),
			),
		)
	);

	if ( ! empty( $exact ) ) {
		return (int) $exact[0];
	}

	if ( 'vasa' !== $source_key ) {
		return 0;
	}

	$overlap_query = rh_vasa_existing_overlap_meta_query( $point );

	if ( empty( $overlap_query ) ) {
		return 0;
	}

	$overlap = get_posts(
		array(
			'post_type'      => 'rh_point',
			'post_status'    => $statuses,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				'relation' => 'AND',
				array( 'key' => 'point_source', 'value' => 'vasa' ),
				$overlap_query,
			),
		)
	);

	return ! empty( $overlap ) ? (int) $overlap[0] : 0;
}

function rh_vasa_existing_overlap_meta_query( $point ) {
	$private_meta = $point['private_meta'] ?? array();
	$checks       = array( 'relation' => 'OR' );
	$pairs        = array(
		'point_vasa_waste_object_ids' => rh_vasa_decode_json_list( $private_meta['point_vasa_waste_object_ids'] ?? '' ),
		'point_vasa_dumpster_ids'     => rh_vasa_decode_json_list( $private_meta['point_vasa_dumpster_ids'] ?? '' ),
	);

	foreach ( $pairs as $meta_key => $values ) {
		foreach ( array_slice( $values, 0, 50 ) as $value ) {
			$value = trim( (string) $value );

			if ( '' === $value ) {
				continue;
			}

			$checks[] = array(
				'key'     => $meta_key,
				'value'   => '"' . $value . '"',
				'compare' => 'LIKE',
			);
		}
	}

	return count( $checks ) > 1 ? $checks : array();
}

function rh_vasa_decode_json_list( $value ) {
	$decoded = json_decode( (string) $value, true );

	return is_array( $decoded ) ? array_values( array_filter( array_map( 'strval', $decoded ), 'strlen' ) ) : array();
}

function rh_update_point_import_meta( $post_id, $source_key, $point ) {
	$meta = array(
		'point_address'       => $point['address'],
		'point_lat'           => $point['lat'],
		'point_lng'           => $point['lng'],
		'point_type'          => $point['type'],
		'point_materials'     => $point['materials'],
		'point_provider'      => $point['provider'],
		'point_source'        => $source_key,
		'point_source_url'    => 'vasa' === $source_key ? 'https://data.gov.lt/datasets/3897/' : 'https://data.gov.lt/datasets/3840/',
		'point_import_id'     => $point['import_id'],
		'point_import_reason' => $point['reason'],
		'point_imported_at'   => current_time( 'mysql' ),
		'point_region_key'    => 'vilnius',
	);

	if ( ! empty( $point['private_meta'] ) && is_array( $point['private_meta'] ) ) {
		$meta = array_merge( $meta, $point['private_meta'] );
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}
}

function rh_upsert_point_draft( $source_key, $point ) {
	if ( 'vasa' === $source_key ) {
		$existing_id = rh_find_existing_point_for_upsert( $source_key, $point );
	} else {
		$existing = get_posts(
			array(
				'post_type'      => 'rh_point',
				'post_status'    => array( 'draft', 'pending' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_query'     => array(
					array( 'key' => 'point_source', 'value' => $source_key ),
					array( 'key' => 'point_import_id', 'value' => $point['import_id'] ),
				),
			)
		);
		$existing_id = ! empty( $existing ) ? (int) $existing[0] : 0;
	}

	if ( $existing_id && 'publish' === get_post_status( $existing_id ) ) {
		return 'published_skipped';
	}

	if ( $existing_id && 'vasa' === $source_key ) {
		$existing_import_id = get_post_meta( $existing_id, 'point_import_id', true );

		if ( '' !== trim( (string) $existing_import_id ) ) {
			$point['import_id'] = trim( (string) $existing_import_id );
		}
	}

	$postarr = array(
		'post_type'   => 'rh_point',
		'post_status' => $existing_id ? get_post_status( $existing_id ) : 'draft',
		'post_title'  => $point['title'],
	);

	if ( $existing_id ) {
		$postarr['ID'] = (int) $existing_id;
	}

	$post_id = wp_insert_post( $postarr, true );

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	$meta = array(
		'point_address'       => $point['address'],
		'point_lat'           => $point['lat'],
		'point_lng'           => $point['lng'],
		'point_type'          => $point['type'],
		'point_materials'     => $point['materials'],
		'point_provider'      => $point['provider'],
		'point_source'        => $source_key,
		'point_source_url'    => 'vasa' === $source_key ? 'https://data.gov.lt/datasets/3897/' : 'https://data.gov.lt/datasets/3840/',
		'point_import_id'     => $point['import_id'],
		'point_import_reason' => $point['reason'],
		'point_imported_at'   => current_time( 'mysql' ),
		'point_region_key'    => 'vilnius',
	);

	if ( ! empty( $point['private_meta'] ) && is_array( $point['private_meta'] ) ) {
		$meta = array_merge( $meta, $point['private_meta'] );
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	return $existing_id ? 'updated' : 'created';
}

function rh_row_first_text( $row, $keys ) {
	foreach ( $keys as $key ) {
		foreach ( $row as $row_key => $value ) {
			if ( strtolower( (string) $row_key ) === strtolower( $key ) && '' !== trim( (string) $value ) ) {
				return trim( (string) $value );
			}
		}
	}

	return '';
}

function rh_row_first_numeric( $row, $keys ) {
	$value = rh_row_first_text( $row, $keys );
	$value = str_replace( ',', '.', $value );

	return is_numeric( $value ) ? (float) $value : null;
}

function rh_row_flat_text( $row ) {
	return implode( ' ', array_map( 'strval', $row ) );
}

function rh_is_lithuania_wgs84( $lat, $lng ) {
	return is_numeric( $lat ) && is_numeric( $lng ) && $lat > 53.5 && $lat < 56.5 && $lng > 20.5 && $lng < 27.5;
}

function rh_normalize_waste_code( $code ) {
	return preg_replace( '/\s+/', ' ', trim( (string) $code ) );
}

function rh_atvr_materials_for_code( $code ) {
	$map = array(
		'20 01 10' => 'Одежда',
		'20 01 11' => 'Текстиль',
		'20 01 40' => 'Металлы',
		'20 01 25' => 'Пищевые масла и жиры',
	);

	return $map[ $code ] ?? '';
}

function rh_atvr_status_is_active( $row ) {
	$status = rh_row_first_text( $row, array( 'busena', 'statusas', 'status' ) );

	if ( preg_match( '/negalio|panaik|išregistr|isregistr/i', $status ) ) {
		return false;
	}

	return '' === $status || preg_match( '/aktyv|galioj|patvirt/i', $status );
}

function rh_atvr_valid_until_ok( $row ) {
	$date = rh_row_first_text( $row, array( 'galioja_iki', 'galiojimo_pabaiga', 'patvirtinimo_galioja_iki' ) );

	if ( '' === $date ) {
		return true;
	}

	$timestamp = strtotime( $date );

	return $timestamp && $timestamp >= current_time( 'timestamp' );
}

function rh_atvr_own_waste_only( $row ) {
	$value = strtolower( rh_row_first_text( $row, array( 'ar_tvarkomos_savo_atliekos' ) ) );

	return in_array( $value, array( '1', 'true', 'taip', 'yes' ), true );
}

function rh_atvr_activity_is_collection( $row ) {
	$text = rh_row_flat_text( $row );

	if ( preg_match( '/import|transport/i', $text ) && ! preg_match( '/surink|pri[eė]m|rink/i', $text ) ) {
		return false;
	}

	return preg_match( '/surink|pri[eė]m|rink/i', $text );
}

function rh_atvr_lks94_to_wgs84_from_row( $row ) {
	$northing = rh_row_first_numeric( $row, array( 'northing', 'n', 'y', 'koord_y', 'lks_y' ) );
	$easting  = rh_row_first_numeric( $row, array( 'easting', 'e', 'x', 'koord_x', 'lks_x' ) );

	if ( ! $northing || ! $easting ) {
		return new WP_Error( 'rh_atvr_coordinates', 'ATVR: нет LKS94-координат.' );
	}

	if ( $northing < 1000000 && $easting > 1000000 ) {
		$tmp      = $northing;
		$northing = $easting;
		$easting  = $tmp;
	}

	if ( $northing < 5900000 || $northing > 6300000 || $easting < 300000 || $easting > 700000 ) {
		return new WP_Error( 'rh_atvr_axis', 'ATVR: LKS94-координаты не похожи на порядок northing/easting.' );
	}

	$coords = rh_lks94_to_wgs84( $northing, $easting );

	if ( ! rh_is_lithuania_wgs84( $coords['lat'], $coords['lng'] ) ) {
		return new WP_Error( 'rh_atvr_wgs84', 'ATVR: преобразованные координаты вне Литвы.' );
	}

	return $coords;
}

function rh_lks94_to_wgs84( $northing, $easting ) {
	$a   = 6378137.0;
	$f   = 1 / 298.257222101;
	$k0  = 0.9998;
	$lon0 = deg2rad( 24.0 );
	$x   = $easting - 500000.0;
	$y   = $northing;
	$e2  = 2 * $f - $f * $f;
	$ep2 = $e2 / ( 1 - $e2 );
	$m   = $y / $k0;
	$mu  = $m / ( $a * ( 1 - $e2 / 4 - 3 * $e2 * $e2 / 64 - 5 * $e2 * $e2 * $e2 / 256 ) );
	$e1  = ( 1 - sqrt( 1 - $e2 ) ) / ( 1 + sqrt( 1 - $e2 ) );
	$j1  = 3 * $e1 / 2 - 27 * pow( $e1, 3 ) / 32;
	$j2  = 21 * pow( $e1, 2 ) / 16 - 55 * pow( $e1, 4 ) / 32;
	$j3  = 151 * pow( $e1, 3 ) / 96;
	$j4  = 1097 * pow( $e1, 4 ) / 512;
	$fp  = $mu + $j1 * sin( 2 * $mu ) + $j2 * sin( 4 * $mu ) + $j3 * sin( 6 * $mu ) + $j4 * sin( 8 * $mu );
	$sinfp = sin( $fp );
	$cosfp = cos( $fp );
	$tanfp = tan( $fp );
	$c1 = $ep2 * $cosfp * $cosfp;
	$t1 = $tanfp * $tanfp;
	$n1 = $a / sqrt( 1 - $e2 * $sinfp * $sinfp );
	$r1 = $a * ( 1 - $e2 ) / pow( 1 - $e2 * $sinfp * $sinfp, 1.5 );
	$d  = $x / ( $n1 * $k0 );
	$lat = $fp - ( $n1 * $tanfp / $r1 ) * ( $d * $d / 2 - ( 5 + 3 * $t1 + 10 * $c1 - 4 * $c1 * $c1 - 9 * $ep2 ) * pow( $d, 4 ) / 24 + ( 61 + 90 * $t1 + 298 * $c1 + 45 * $t1 * $t1 - 252 * $ep2 - 3 * $c1 * $c1 ) * pow( $d, 6 ) / 720 );
	$lng = $lon0 + ( $d - ( 1 + 2 * $t1 + $c1 ) * pow( $d, 3 ) / 6 + ( 5 - 2 * $c1 + 28 * $t1 - 3 * $c1 * $c1 + 8 * $ep2 + 24 * $t1 * $t1 ) * pow( $d, 5 ) / 120 ) / $cosfp;

	return array(
		'lat' => rad2deg( $lat ),
		'lng' => rad2deg( $lng ),
	);
}
