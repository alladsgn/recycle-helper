<?php
/**
 * 404 page.
 */

get_header();
?>

<section class="rh-not-found" aria-labelledby="rh-not-found-title">
	<div class="rh-not-found__inner">
		<div class="rh-not-found__code" aria-hidden="true">404</div>

		<h1 id="rh-not-found-title"><?php esc_html_e( 'Page not found', 'recycle-helper' ); ?></h1>
		<p><?php esc_html_e( 'This link may be out of date or the page has moved. We can still help you find where your item goes.', 'recycle-helper' ); ?></p>

		<div class="rh-cta-row rh-not-found__actions">
			<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>" class="rh-btn rh-btn--primary">
				<span aria-hidden="true">🏠</span>
				<?php esc_html_e( 'Go to home page', 'recycle-helper' ); ?>
			</a>
			<a href="<?php echo esc_url( rh_localized_url( '/materials/' ) ); ?>" class="rh-btn rh-btn--secondary">
				<span aria-hidden="true">♻️</span>
				<?php esc_html_e( 'Where to dispose?', 'recycle-helper' ); ?>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
