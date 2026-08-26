<?php
/**
 * Шаблон одного материала — «Статья» из Figma (Пластик, Бумага, Стекло, Батарейки...).
 * Поля tldr / tip / container_color ожидаются из ACF (inc/acf-fields.php).
 * Пока плагин ACF не установлен — get_field() тихо вернёт пустую строку, ошибки не будет.
 */

get_header();

while ( have_posts() ) :
	the_post();
	$post_id          = get_the_ID();
	$categories       = get_the_terms( get_the_ID(), 'material_category' );
	$article_content  = apply_filters( 'the_content', get_the_content() );
	$article_tldr     = function_exists( 'get_field' ) ? get_field( 'tldr' ) : '';
	$article_tip      = function_exists( 'get_field' ) ? get_field( 'tip' ) : '';
	$article_headings = array();
	$heading_count    = 0;

	$article_content = preg_replace_callback(
		'/<h2([^>]*)>(.*?)<\/h2>/is',
		static function ( $matches ) use ( &$article_headings, &$heading_count ) {
			$heading_count++;
			$attributes   = $matches[1];
			$heading_html = $matches[2];
			$heading_text = trim( wp_strip_all_tags( $heading_html ) );

			if ( '' === $heading_text ) {
				return $matches[0];
			}

			if ( preg_match( '/\sid=(["\'])(.*?)\1/i', $attributes, $id_match ) ) {
				$heading_id = $id_match[2];
			} else {
				$heading_id = sanitize_title( $heading_text ) . '-' . $heading_count;
				$attributes .= ' id="' . esc_attr( $heading_id ) . '"';
			}

			$article_headings[] = array(
				'id'    => $heading_id,
				'title' => $heading_text,
			);

			return '<h2' . $attributes . '>' . $heading_html . '</h2>';
		},
		$article_content
	);

	$article_lead = get_the_excerpt();

	if ( ! has_excerpt() && preg_match( '/<p[^>]*>(.*?)<\/p>/is', $article_content, $lead_match ) ) {
		$article_lead    = trim( wp_strip_all_tags( $lead_match[1] ) );
		$article_content = preg_replace( '/<p[^>]*>.*?<\/p>/is', '', $article_content, 1 );
	}

	if ( ! $article_lead ) {
		$article_plain_text = wp_strip_all_tags( $article_content );
		$article_lead = wp_trim_words( $article_plain_text, 34, '…' );
	}

	$article_plain_text = trim( $article_lead . ' ' . wp_strip_all_tags( $article_content ) );
	$article_words      = array();
	$article_word_count = preg_match_all( '/[\p{L}\p{N}]+/u', $article_plain_text, $article_words );
	$reading_minutes    = max( 1, round( $article_word_count / 200 ) );
	$breadcrumbs        = array(
		array(
			'name' => __( 'Главная', 'recycle-helper' ),
			'url'  => rh_localized_url( '/' ),
		),
		array(
			'name' => __( 'Куда выбросить?', 'recycle-helper' ),
			'url'  => get_post_type_archive_link( 'material' ),
		),
		array(
			'name' => get_the_title(),
			'url'  => get_permalink(),
		),
	);
	?>

	<nav class="rh-breadcrumbs" aria-label="<?php esc_attr_e( 'Хлебные крошки', 'recycle-helper' ); ?>">
		<a href="<?php echo esc_url( $breadcrumbs[0]['url'] ); ?>"><?php echo esc_html( $breadcrumbs[0]['name'] ); ?></a>
		<span aria-hidden="true">→</span>
		<a href="<?php echo esc_url( $breadcrumbs[1]['url'] ); ?>"><?php echo esc_html( $breadcrumbs[1]['name'] ); ?></a>
		<span aria-hidden="true">→</span>
		<span class="is-current"><?php echo esc_html( $breadcrumbs[2]['name'] ); ?></span>
	</nav>

	<article class="rh-article">
		<header class="rh-article__hero<?php echo has_post_thumbnail() ? ' rh-article__hero--with-image' : ''; ?>">
			<div class="rh-article__hero-content">
				<h1><?php the_title(); ?></h1>
				<?php if ( $article_lead ) : ?>
					<p class="rh-article__lead"><?php echo esc_html( $article_lead ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="rh-article__hero-media">
					<?php
					the_post_thumbnail(
						'large',
						array(
							'class'   => 'rh-article__hero-image',
							'loading' => 'eager',
						)
					);
					?>
				</figure>
			<?php endif; ?>
		</header>

		<div class="rh-article__meta">
			<span class="rh-article__meta-item"><?php echo esc_html( sprintf( __( '📅 Обновлено: %s', 'recycle-helper' ), get_the_modified_date() ) ); ?></span>
			<span class="rh-article__meta-item"><?php echo esc_html( sprintf( __( '⏱️ %d минут чтения', 'recycle-helper' ), $reading_minutes ) ); ?></span>
			<span class="rh-article__meta-badge"><?php esc_html_e( '✓ Подготовлено редакцией', 'recycle-helper' ); ?></span>
		</div>

		<div class="rh-article__layout">
			<div class="rh-article__body">
				<?php if ( $article_tldr ) : ?>
					<section class="rh-tldr" aria-labelledby="rh-article-summary-title">
						<h2 id="rh-article-summary-title">⚡ <?php esc_html_e( 'Коротко: главное', 'recycle-helper' ); ?></h2>
						<?php echo wp_kses_post( $article_tldr ); ?>
					</section>
				<?php endif; ?>

				<?php echo $article_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

				<?php if ( $article_tip ) : ?>
					<div class="rh-tip">
						<span aria-hidden="true">💡</span>
						<div><?php echo wp_kses_post( $article_tip ); ?></div>
					</div>
				<?php endif; ?>

				<?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
					<nav class="rh-article-tags" aria-label="<?php esc_attr_e( 'Теги материала', 'recycle-helper' ); ?>">
						<?php foreach ( $categories as $category ) : ?>
							<?php $category_key = function_exists( 'rh_get_material_category_key' ) ? rh_get_material_category_key( $category ) : $category->slug; ?>
							<?php $category_url = $category_key ? add_query_arg( 'category', $category_key, get_post_type_archive_link( 'material' ) ) : get_post_type_archive_link( 'material' ); ?>
							<a class="rh-tag rh-tag--link" href="<?php echo esc_url( $category_url ); ?>">
								<?php echo esc_html( $category->name ); ?>
							</a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
			</div>

			<aside class="rh-article__sidebar">
				<button type="button" class="rh-action-card rh-action-card--featured rh-action-card--spotlight" data-search-spotlight-trigger>
					<img class="rh-action-card__image" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/2-illustration.png' ) ); ?>" alt="" loading="lazy" decoding="async">
					<h3><?php esc_html_e( 'Спроси у AI-помощника', 'recycle-helper' ); ?></h3>
					<p><?php esc_html_e( 'Сфотографируй вещь, штрих-код, или напиши — AI подскажет, куда деть вещь.', 'recycle-helper' ); ?></p>
					<span class="rh-action-card__link">
						<?php esc_html_e( 'Перейти к поиску →', 'recycle-helper' ); ?>
					</span>
				</button>

				<?php if ( ! empty( $article_headings ) ) : ?>
					<nav class="rh-article-toc" aria-label="<?php esc_attr_e( 'Содержание статьи', 'recycle-helper' ); ?>">
						<h3><?php esc_html_e( 'Содержание', 'recycle-helper' ); ?></h3>
						<ol>
							<?php foreach ( $article_headings as $heading ) : ?>
								<li>
									<a href="#<?php echo esc_attr( $heading['id'] ); ?>"><?php echo esc_html( $heading['title'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ol>
					</nav>
				<?php endif; ?>
			</aside>
		</div>

		<?php
		$related_posts = array();
		$related_ids   = array( get_the_ID() );
		$category_ids  = ( $categories && ! is_wp_error( $categories ) ) ? wp_list_pluck( $categories, 'term_id' ) : array();

		if ( $category_ids ) {
			$related_by_category = get_posts(
				array(
					'post_type'        => 'material',
					'post_status'      => 'publish',
					'posts_per_page'   => 3,
					'post__not_in'     => $related_ids,
					'suppress_filters' => false,
					'tax_query'        => array(
						array(
							'taxonomy' => 'material_category',
							'field'    => 'term_id',
							'terms'    => $category_ids,
						),
					),
				)
			);

			$related_posts = array_merge( $related_posts, $related_by_category );
			$related_ids   = array_merge( $related_ids, wp_list_pluck( $related_by_category, 'ID' ) );
		}

		if ( count( $related_posts ) < 3 ) {
			$related_latest = get_posts(
				array(
					'post_type'        => 'material',
					'post_status'      => 'publish',
					'posts_per_page'   => 3 - count( $related_posts ),
					'post__not_in'     => $related_ids,
					'suppress_filters' => false,
				)
			);

			$related_posts = array_merge( $related_posts, $related_latest );
		}

		if ( $related_posts ) :
			?>
			<section class="rh-related">
				<h2><?php esc_html_e( 'Читайте также', 'recycle-helper' ); ?></h2>
				<div class="rh-related__grid">
					<?php foreach ( $related_posts as $related_post ) : ?>
						<?php get_template_part( 'template-parts/material-card', null, array( 'post' => $related_post ) ); ?>
					<?php endforeach; ?>
				</div>
			</section>
			<?php
		endif;
		?>
	</article>

	<?php
	rh_print_json_ld_graph(
		array(
			rh_get_post_article_schema( $post_id ),
			rh_get_breadcrumb_schema( $breadcrumbs ),
		)
	);
	?>

<?php endwhile; ?>

<?php
get_footer();
