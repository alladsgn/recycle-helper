<?php
/**
 * 404 page.
 */

get_header();
?>

<section class="rh-not-found" aria-labelledby="rh-not-found-title">
	<div class="rh-not-found__inner">
		<div class="rh-not-found__code" aria-hidden="true">404</div>

		<h1 id="rh-not-found-title"><?php esc_html_e( 'Страница не найдена', 'recycle-helper' ); ?></h1>
		<p><?php esc_html_e( 'Похоже, эта ссылка устарела или страница переехала. Но мы всё равно поможем найти то, куда деть вашу вещь.', 'recycle-helper' ); ?></p>

		<div class="rh-cta-row rh-not-found__actions">
			<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>" class="rh-btn rh-btn--primary">
				<span aria-hidden="true">🏠</span>
				<?php esc_html_e( 'На главную', 'recycle-helper' ); ?>
			</a>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'material' ) ); ?>" class="rh-btn rh-btn--secondary">
				<span aria-hidden="true">♻️</span>
				<?php esc_html_e( 'Куда выбросить?', 'recycle-helper' ); ?>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
