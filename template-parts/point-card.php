<?php
/**
 * Card for one map point (in the list next to the map).
 * Expects $point: an associative array with title/address/hours/distance keys.
 * Data comes from /wp-json/recycle/v1/points (see inc/rest-points.php).
 */
if ( ! isset( $point ) ) {
	return;
}
?>
<div class="rh-point-card">
	<div class="rh-point-card__row">
		<h4><?php echo esc_html( $point['title'] ); ?></h4>
		<?php if ( ! empty( $point['distance'] ) ) : ?>
			<span class="rh-point-card__distance"><?php echo esc_html( $point['distance'] ); ?></span>
		<?php endif; ?>
	</div>
	<p class="rh-point-card__address"><?php echo esc_html( $point['address'] ); ?></p>
	<?php if ( ! empty( $point['hours'] ) ) : ?>
		<span class="rh-point-card__hours"><?php echo esc_html( $point['hours'] ); ?></span>
	<?php endif; ?>
</div>
