<?php
/**
 * Главная страница — основные секции из Figma.
 */

if ( function_exists( 'rh_get_current_language_slug' ) && 'en' === rh_get_current_language_slug() ) {
	require RH_THEME_DIR . '/template-parts/front-page-en.php';
	return;
}

get_header();

$region_name                  = rh_get_region_value( 'region_name' );
$region_name_prepositional    = rh_get_region_value( 'region_name_prepositional' );
$region_in                    = rh_get_region_value( 'region_in' );
?>

<section class="rh-hero">
	<span class="rh-hero__blob rh-hero__blob--1" aria-hidden="true"></span>
	<span class="rh-hero__blob rh-hero__blob--2" aria-hidden="true"></span>
	<div class="rh-hero__intro">
		<div class="rh-hero__copy">
			<h1 class="rh-hero__title">
				<span class="rh-hero__title-part"><?php esc_html_e( 'Не знаешь, куда', 'recycle-helper' ); ?></span>
				<span class="rh-hero-word" data-hero-word-rotator data-hero-words="<?php echo esc_attr( wp_json_encode( array( __( 'деть', 'recycle-helper' ), __( 'сдать', 'recycle-helper' ), __( 'продать', 'recycle-helper' ), __( 'отдать', 'recycle-helper' ), __( 'вернуть', 'recycle-helper' ) ) ) ); ?>">
					<span class="rh-hero-word__text" data-hero-word-text><?php esc_html_e( 'деть', 'recycle-helper' ); ?></span>
					<span class="rh-hero-word__measure" data-hero-word-measure aria-hidden="true"><?php esc_html_e( 'деть', 'recycle-helper' ); ?></span>
				</span>
				<span class="rh-hero__title-part"><?php echo esc_html( sprintf( __( 'вещь %s?', 'recycle-helper' ), $region_in ) ); ?></span>
			</h1>
			<p class="rh-hero__subtitle">
				<?php esc_html_e( 'Всего три шага — и вы точно будете знать, что делать с любой вещью.', 'recycle-helper' ); ?>
			</p>
		</div>
		<div class="rh-hero__visual" aria-hidden="true">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero-helper.webp' ) ); ?>" alt="" width="1328" height="910" decoding="async" fetchpriority="high">
		</div>
	</div>
	<?php get_template_part( 'template-parts/hero-steps' ); ?>
</section>

<section class="rh-actions">
	<h2><?php esc_html_e( 'Что ты можешь сделать?', 'recycle-helper' ); ?></h2>
	<div class="rh-actions__feature-grid">
		<button type="button" class="rh-action-card rh-action-card--featured rh-action-card--spotlight" data-search-spotlight-trigger>
			<img class="rh-action-card__image" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/2-illustration.png' ) ); ?>" alt="" loading="lazy" decoding="async">
			<h3><?php esc_html_e( 'Спроси у AI-помощника', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Сфотографируй вещь, штрих-код, или напиши — AI подскажет, куда деть вещь.', 'recycle-helper' ); ?></p>
		</button>

		<article class="rh-action-card rh-action-card--compact rh-action-card--disabled" aria-label="<?php esc_attr_e( 'Раздел про повторное использование пока готовится', 'recycle-helper' ); ?>">
			<span class="rh-action-card__icon rh-action-card__icon--repair" aria-hidden="true">♡</span>
			<h3><?php esc_html_e( 'Можно ли отдать или починить?', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Second hand, благотворительность, ремонтные мастерские, повторное использование.', 'recycle-helper' ); ?></p>
		</article>

		<a href="<?php echo esc_url( rh_localized_url( '/container-colors/' ) ); ?>" class="rh-action-card rh-action-card--compact">
			<span class="rh-action-card__icon rh-action-card__icon--colors" aria-hidden="true">▤</span>
			<h3><?php esc_html_e( 'Цвета контейнеров', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Жёлтый, зелёный, синий, оранжевый и чёрный контейнеры.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/materials/' ) ); ?>" class="rh-action-card rh-action-card--compact">
			<span class="rh-action-card__icon rh-action-card__icon--recycle" aria-hidden="true">▱</span>
			<h3><?php esc_html_e( 'Куда деть вещь?', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Полный каталог материалов — от батареек до старой мебели. Ищите по названию или фильтруйте по категории.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/map/' ) ); ?>" class="rh-action-card rh-action-card--compact">
			<span class="rh-action-card__icon rh-action-card__icon--map" aria-hidden="true">⌁</span>
			<h3><?php esc_html_e( 'Найти на карте', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Ближайшие контейнеры, площадки, пункты сбора и автоматы.', 'recycle-helper' ); ?></p>
		</a>
	</div>

	<div class="rh-actions__grid rh-actions__grid--legacy" hidden aria-hidden="true">

		<a href="<?php echo esc_url( rh_localized_url( '/about/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--repair" aria-hidden="true">🤝</span>
			<h3><?php esc_html_e( 'Можно ли отдать или починить?', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Second hand, благотворительность, ремонтные мастерские, повторное использование.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/materials/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--recycle" aria-hidden="true">♻️</span>
			<h3><?php esc_html_e( 'Где сдать на переработку?', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Пункты приёма, контейнеры, площадки крупногабаритных отходов, одежда, техника.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/materials/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--dispose" aria-hidden="true">🗑️</span>
			<h3><?php esc_html_e( 'Куда выбросить?', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Электроника, батарейки, лампочки, лекарства, краски, шины, крупные вещи.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/bottle-deposit/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--bottles" aria-hidden="true">🥤</span>
			<h3><?php esc_html_e( 'Сдать бутылки', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Депозитные тароматы и ближайшие точки возврата.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/container-colors/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--colors" aria-hidden="true">🎨</span>
			<h3><?php esc_html_e( 'Цвета контейнеров', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Жёлтый, зелёный, синий, оранжевый и смешанный контейнеры.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/map/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--map" aria-hidden="true">📍</span>
			<h3><?php esc_html_e( 'Найти на карте', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Ближайшие контейнеры, площадки, пункты сбора и автоматы.', 'recycle-helper' ); ?></p>
		</a>

	</div>
</section>

<section class="rh-seo-strip">
	<div class="rh-section-inner">
		<h2><?php esc_html_e( 'Как это работает', 'recycle-helper' ); ?></h2>
		<p><?php echo esc_html( sprintf( __( 'Помогаем найти площадки крупногабаритных отходов, депозитные автоматы, пункты приёма электроники, батареек, одежды и других отходов %s. AI-помощник подскажет, в какой контейнер выбросить, куда отвезти или как сдать на переработку.', 'recycle-helper' ), $region_in ) ); ?></p>
	</div>
</section>

<section class="rh-reuse-banner">
	<div class="rh-section-inner rh-reuse-banner__inner">
		<span class="rh-reuse-banner__icon" aria-hidden="true"></span>
		<div>
			<h2><?php esc_html_e( 'Не всё нужно выбрасывать', 'recycle-helper' ); ?></h2>
			<p><?php echo esc_html( sprintf( __( 'Если вещь ещё работает, AI сначала предложит варианты повторного использования: отдать, продать, починить или сдать в благотворительный пункт. Если вещь сломана — покажет правильный способ утилизации %s.', 'recycle-helper' ), $region_in ) ); ?></p>
		</div>
	</div>
</section>

<section class="rh-stats">
	<h2 class="rh-sr-only"><?php esc_html_e( 'Recycle Helper в цифрах', 'recycle-helper' ); ?></h2>
	<dl class="rh-section-inner rh-stats__grid">
		<?php
		$stats = array(
			array( 'value' => '2 500+', 'label' => __( 'точек на карте', 'recycle-helper' ) ),
			array( 'value' => '20+', 'label' => __( 'категорий отходов', 'recycle-helper' ) ),
			array( 'value' => '1', 'label' => sprintf( __( 'город — %s', 'recycle-helper' ), $region_name ) ),
			array( 'value' => __( '3 способа', 'recycle-helper' ), 'label' => __( 'узнать куда выбросить: фото, штрих-код, текст', 'recycle-helper' ) ),
		);
		foreach ( $stats as $stat ) :
			?>
			<div class="rh-stat">
				<dt><?php echo esc_html( $stat['value'] ); ?></dt>
				<dd><?php echo esc_html( $stat['label'] ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
</section>

<section class="rh-map-preview">
	<div class="rh-section-inner rh-map-preview__panel">
		<header class="rh-map-preview__header">
			<h2><?php esc_html_e( 'Найди ближайший пункт на карте', 'recycle-helper' ); ?></h2>
			<h4><?php echo esc_html( sprintf( __( 'Покажем контейнеры, площадки крупногабаритных отходов, пункты приёма электроники, одежды, батареек и тароматы %s.', 'recycle-helper' ), $region_in ) ); ?></h4>
		</header>

		<?php
		get_template_part(
			'template-parts/map/map-component',
			null,
			array(
				'mode'                   => 'home',
				'default_material'       => 'all',
				'default_category'       => 'all',
				'show_material_filters'  => true,
				'show_point_type_filter' => false,
				'lock_material'          => false,
			)
		);
		?>

		<a href="<?php echo esc_url( rh_localized_url( '/map/' ) ); ?>" class="rh-map-preview__button">
			<span><?php esc_html_e( 'Открыть карту', 'recycle-helper' ); ?></span>
		</a>
	</div>
</section>

<section class="rh-containers">
	<div class="rh-section-inner">
		<h2><?php esc_html_e( 'Контейнеры для раздельного сбора', 'recycle-helper' ); ?></h2>
		<div class="rh-containers__grid">
			<?php
			$containers = rh_get_container_color_cards();
			foreach ( $containers as $container ) :
				?>
				<a href="<?php echo esc_url( rh_localized_url( '/container-colors/' ) ); ?>" class="rh-container-card <?php echo esc_attr( $container['class'] ); ?>">
					<span class="rh-container-card__icon <?php echo esc_attr( $container['icon_class'] ); ?>" aria-hidden="true"></span>
					<h3><?php echo esc_html( $container['title'] ); ?></h3>
					<p><?php echo esc_html( $container['text'] ); ?></p>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="rh-where-to-recycle">
	<h2><?php echo esc_html( sprintf( __( 'Куда сдать %s', 'recycle-helper' ), $region_in ) ); ?></h2>
	<div class="rh-recycle-grid">
		<?php
		$recycle_items = array(
			array( 'icon' => '📦', 'title' => __( 'Батарейки и аккумуляторы', 'recycle-helper' ), 'desc' => __( 'Магазины, пункты EMP', 'recycle-helper' ) ),
			array( 'icon' => '📦', 'title' => __( 'Лампочки и светильники', 'recycle-helper' ), 'desc' => __( 'Магазины, где продаются лампочки', 'recycle-helper' ) ),
			array( 'icon' => '📦', 'title' => __( 'Старый телефон или ноутбук', 'recycle-helper' ), 'desc' => __( 'Пункты EMP, магазины техники', 'recycle-helper' ) ),
			array( 'icon' => '👕', 'title' => __( 'Одежда и текстиль', 'recycle-helper' ), 'desc' => 'Humana, Ecoservice' ),
			array( 'icon' => '🚚', 'title' => __( 'Матрас и мебель', 'recycle-helper' ), 'desc' => sprintf( __( 'Площадки крупногабаритных отходов %s', 'recycle-helper' ), $region_in ) ),
			array( 'icon' => '🥤', 'title' => __( 'Пластиковая бутылка с залогом', 'recycle-helper' ), 'desc' => __( 'Таромат', 'recycle-helper' ) ),
		);
		foreach ( $recycle_items as $item ) :
			?>
			<a href="<?php echo esc_url( rh_localized_url( '/materials/' ) ); ?>" class="rh-recycle-row">
				<span class="rh-recycle-row__icon" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></span>
				<span class="rh-recycle-row__text">
					<h4><?php echo esc_html( $item['title'] ); ?></h4>
					<p><?php echo esc_html( $item['desc'] ); ?></p>
				</span>
				<span class="rh-recycle-row__arrow" aria-hidden="true">›</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="rh-faq" itemscope itemtype="https://schema.org/FAQPage">
	<div class="rh-section-inner">
		<h2><?php esc_html_e( 'Частые вопросы', 'recycle-helper' ); ?></h2>
		<div class="rh-faq__list">
			<?php
			$faqs = array(
				array(
					'question' => sprintf( __( 'Как сдать депозитные бутылки через таромат %s?', 'recycle-helper' ), $region_in ),
					'answer'   => sprintf( __( 'На бутылках и банках с депозитным знаком есть залог. В %s сдайте такую упаковку в таромат, получите чек и используйте его на кассе магазина.', 'recycle-helper' ), $region_name_prepositional ),
				),
				array(
					'question' => sprintf( __( 'Куда сдать электронику и батарейки %s?', 'recycle-helper' ), $region_in ),
					'answer'   => sprintf( __( 'В %s батарейки часто принимают супермаркеты и пункты EMP. Электронику лучше сдавать в специализированные пункты приёма или магазины техники.', 'recycle-helper' ), $region_name_prepositional ),
				),
				array(
					'question' => __( 'Нужно ли мыть упаковку перед сортировкой?', 'recycle-helper' ),
					'answer'   => __( 'Достаточно удалить остатки еды и жидкости. Упаковка не должна пачкать другие отходы в контейнере.', 'recycle-helper' ),
				),
				array(
					'question' => sprintf( __( 'Куда выбросить крупногабаритные отходы %s?', 'recycle-helper' ), $region_in ),
					'answer'   => sprintf( __( 'Матрасы, мебель и крупные вещи %s отвозят на площадки крупногабаритных отходов или заказывают вывоз.', 'recycle-helper' ), $region_in ),
				),
				array(
					'question' => sprintf( __( 'Где находятся площадки крупногабаритных отходов %s?', 'recycle-helper' ), $region_in ),
					'answer'   => __( 'Откройте карту и выберите категорию крупных вещей. Мы покажем ближайшие площадки и основные данные по ним.', 'recycle-helper' ),
				),
				array(
					'question' => __( 'Куда выбросить старый матрас или мебель?', 'recycle-helper' ),
					'answer'   => __( 'Если вещь пригодна к использованию, сначала попробуйте отдать или продать её. Если нет — отвезите на площадку крупногабаритных отходов.', 'recycle-helper' ),
				),
				array(
					'question' => __( 'Что можно бросать в жёлтый контейнер?', 'recycle-helper' ),
					'answer'   => __( 'В жёлтый контейнер обычно идут пластиковая, металлическая и комбинированная упаковка без остатков еды и жидкости.', 'recycle-helper' ),
				),
				array(
					'question' => __( 'Где ближайший депозитный автомат для бутылок?', 'recycle-helper' ),
					'answer'   => __( 'Откройте карту и выберите «Тароматы». Автоматы чаще всего находятся рядом с супермаркетами.', 'recycle-helper' ),
				),
			);
			foreach ( $faqs as $index => $faq ) :
				?>
				<details class="rh-faq-item" <?php echo 0 === $index ? 'open' : ''; ?> itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
					<summary>
						<h3 itemprop="name"><?php echo esc_html( $faq['question'] ); ?></h3>
					</summary>
					<div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
						<p itemprop="text"><?php echo esc_html( $faq['answer'] ); ?></p>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
