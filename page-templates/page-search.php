<?php
/**
 * Template Name: Результат поиска
 */

get_header();

$result_query = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$ai_result    = $result_query && function_exists( 'rh_ai_result_get_or_create' ) ? rh_ai_result_get_or_create( $result_query ) : null;
$category     = is_array( $ai_result['category'] ?? null ) ? $ai_result['category'] : array();
$category_key = sanitize_html_class( $category['key'] ?? 'bulky' );
$category_key = $category_key ? $category_key : 'bulky';
$read_also    = ( $ai_result && function_exists( 'rh_ai_result_get_read_also_posts' ) ) ? rh_ai_result_get_read_also_posts( $category['key'] ?? '' ) : array();
?>

<nav class="rh-breadcrumbs" data-result-breadcrumbs aria-label="<?php esc_attr_e( 'Хлебные крошки', 'recycle-helper' ); ?>">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php esc_html_e( 'Главная', 'recycle-helper' ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php esc_html_e( 'Результат поиска', 'recycle-helper' ); ?></span>
</nav>

<?php if ( ! $ai_result ) : ?>
	<div class="rh-search-result">
		<div class="rh-state rh-state--empty">
			<p class="rh-state__eyebrow"><?php esc_html_e( 'Поиск', 'recycle-helper' ); ?></p>
			<h1><?php esc_html_e( 'Введите предмет в поиске', 'recycle-helper' ); ?></h1>
			<p class="rh-state__lead"><?php esc_html_e( 'Эта страница показывает результат после запроса из строки поиска.', 'recycle-helper' ); ?></p>
			<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>" class="rh-btn rh-btn--primary"><?php esc_html_e( 'Вернуться на главную', 'recycle-helper' ); ?></a>
		</div>
	</div>
<?php else : ?>
	<article class="rh-search-template rh-ai-result">
		<header class="rh-search-template__hero">
			<figure class="rh-search-template__media rh-ai-result__media rh-ai-result__media--<?php echo esc_attr( $category_key ); ?>" aria-hidden="true">
				<span>AI</span>
			</figure>

			<div class="rh-search-template__intro">
				<div class="rh-search-template__chips" aria-label="<?php esc_attr_e( 'Категории', 'recycle-helper' ); ?>">
					<?php if ( ! empty( $category['label'] ) ) : ?>
						<span class="rh-tag rh-tag--category"><?php echo esc_html( $category['label'] ); ?></span>
					<?php endif; ?>
				</div>

				<p class="rh-ai-result__notice">
					<?php echo esc_html( $ai_result['warningText'] ?? __( '🤖 Ответ ИИ, не проверен человеком. Перед поездкой уточните правила конкретного пункта приёма.', 'recycle-helper' ) ); ?>
				</p>

				<h1>
					<?php echo esc_html( $ai_result['sourceQuery'] ?? $result_query ); ?>
				</h1>
			</div>
		</header>

		<?php if ( ! empty( $ai_result['options'] ) && is_array( $ai_result['options'] ) ) : ?>
			<section class="rh-search-template__section" aria-labelledby="rh-ai-result-options">
				<h2 id="rh-ai-result-options"><?php esc_html_e( 'Куда деть', 'recycle-helper' ); ?></h2>
				<div class="rh-disposal-options">
					<?php foreach ( $ai_result['options'] as $index => $option ) : ?>
						<article class="rh-disposal-card<?php echo 0 === $index ? ' is-recommended' : ''; ?>">
							<div class="rh-disposal-card__top">
								<span class="rh-disposal-card__icon" aria-hidden="true"></span>
								<span class="rh-disposal-card__label"><?php echo esc_html( $option['badge'] ?? __( 'Вариант', 'recycle-helper' ) ); ?></span>
							</div>
							<h3><?php echo esc_html( $option['title'] ?? __( 'Способ сдачи', 'recycle-helper' ) ); ?></h3>
							<?php if ( ! empty( $option['dropoffLabel'] ) ) : ?>
								<p class="rh-ai-result__method"><?php echo esc_html( $option['dropoffLabel'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $option['text'] ) ) : ?>
								<p><?php echo esc_html( $option['text'] ); ?></p>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $read_also ) : ?>
			<section class="rh-search-template__section" aria-labelledby="rh-ai-result-read-also">
				<h2 id="rh-ai-result-read-also"><?php esc_html_e( 'Читать также', 'recycle-helper' ); ?></h2>
				<div class="rh-materials__grid">
					<?php
					foreach ( $read_also as $related_post ) {
						get_template_part( 'template-parts/material-card', null, array( 'post' => $related_post ) );
					}
					?>
				</div>
			</section>
		<?php endif; ?>
	</article>
<?php endif; ?>

<?php
get_footer();
