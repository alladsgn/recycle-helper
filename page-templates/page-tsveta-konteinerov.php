<?php
/**
 * Template Name: Цвета контейнеров
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$colors_icon_base = RH_THEME_URI . '/assets/img/colors/';
$containers       = rh_get_container_color_cards();
$region_name_prepositional = rh_get_region_value( 'region_name_prepositional' );

$container_item_groups = array(
	array(
		'key'   => 'yellow',
		'icon'  => 'garbage-can.svg',
		'title' => __( 'Жёлтый контейнер', 'recycle-helper' ),
		'items' => array(
			__( 'Пластиковая бутылка (без залога)', 'recycle-helper' ),
			__( 'Металлическая банка', 'recycle-helper' ),
			__( 'Тетрапак (молоко, сок)', 'recycle-helper' ),
			__( 'Йогуртовая баночка (ополоснутая)', 'recycle-helper' ),
			__( 'Металлическая крышка от банки', 'recycle-helper' ),
			__( 'Полиэтиленовый пакет, плёнка', 'recycle-helper' ),
			__( 'Упаковочный пенопласт', 'recycle-helper' ),
		),
		'note'  => __( 'Крупный металлолом сюда не кладут — платный отдельный вывоз (EMP, Metruna), по закону в контейнер нельзя.', 'recycle-helper' ),
	),
	array(
		'key'   => 'green',
		'icon'  => 'garbage-can.svg',
		'title' => __( 'Зелёный контейнер', 'recycle-helper' ),
		'items' => array(
			__( 'Стеклянная бутылка или банка', 'recycle-helper' ),
		),
	),
	array(
		'key'   => 'blue',
		'icon'  => 'garbage-can.svg',
		'title' => __( 'Синий контейнер', 'recycle-helper' ),
		'items' => array(
			__( 'Бумага, картон (без ламинации)', 'recycle-helper' ),
			__( 'Газеты, журналы', 'recycle-helper' ),
		),
	),
	array(
		'key'   => 'orange',
		'icon'  => 'garbage-can.svg',
		'title' => __( 'Оранжевый пакет', 'recycle-helper' ),
		'items' => array(
			__( 'Огрызки, кожура, остатки еды', 'recycle-helper' ),
		),
		'note'  => __( 'Пакет плотно завяжите и выбросите в контейнер для пищевых отходов, если он есть во дворе — если нет, в чёрный контейнер.', 'recycle-helper' ),
	),
	array(
		'key'   => 'black',
		'icon'  => 'garbage-can.svg',
		'title' => __( 'Чёрный контейнер', 'recycle-helper' ),
		'items' => array(
			__( 'Использованная бумажная салфетка', 'recycle-helper' ),
			__( 'Одноразовый подгузник', 'recycle-helper' ),
			__( 'Использованная зубная щётка', 'recycle-helper' ),
			__( 'Жирная коробка от пиццы', 'recycle-helper' ),
			__( 'Чек, квитанция (термобумага)', 'recycle-helper' ),
		),
	),
);

$dropoff_groups = array(
	array(
		'key'   => 'store',
		'icon'  => 'store.svg',
		'title' => __( 'Магазин', 'recycle-helper' ),
		'items' => array(
			__( 'Батарейка, аккумулятор', 'recycle-helper' ),
		),
	),
	array(
		'key'   => 'network',
		'icon'  => 'map.svg',
		'title' => __( 'Отдельная сеть точек', 'recycle-helper' ),
		'items' => array(
			__( 'Старая одежда', 'recycle-helper' ),
			__( 'Пищевое масло (использованное)', 'recycle-helper' ),
		),
	),
	array(
		'key'   => 'site',
		'icon'  => 'location.svg',
		'title' => __( 'Площадка', 'recycle-helper' ),
		'items' => array(
			__( 'Строительный мусор', 'recycle-helper' ),
			__( 'Оконное стекло, зеркало', 'recycle-helper' ),
		),
	),
);

$faq_items = array(
	array(
		'question' => __( 'Что делать, если не уверен, в какой контейнер класть предмет?', 'recycle-helper' ),
		'answer'   => __( 'Используйте поиск на этом сайте — сфотографируйте предмет, опишите словами или отсканируйте штрих-код.', 'recycle-helper' ),
	),
	array(
		'question' => __( 'Нужно ли мыть упаковку перед тем, как выбросить?', 'recycle-helper' ),
		'answer'   => __( 'Достаточно ополоснуть от остатков еды — идеальная чистота не требуется, но грязная упаковка портит партию вторсырья.', 'recycle-helper' ),
	),
	array(
		'question' => __( 'Что делать с крупногабаритным мусором, который не влезает в контейнер?', 'recycle-helper' ),
		'answer'   => __( 'Мебель, матрасы и технику в обычные баки не кладут — сдавайте на специальных площадках или закажите вывоз.', 'recycle-helper' ),
	),
);

get_header();
?>

<nav class="rh-breadcrumbs">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php esc_html_e( 'Главная', 'recycle-helper' ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php esc_html_e( 'Цвета контейнеров', 'recycle-helper' ); ?></span>
</nav>

<main class="rh-container-colors">
	<header class="rh-page__hero rh-container-colors__hero">
		<h1><?php esc_html_e( 'Цвета контейнеров', 'recycle-helper' ); ?></h1>
		<p><?php echo esc_html( sprintf( __( 'В %s пять цветов контейнеров. Ниже — таблица конкретных предметов, чтобы не гадать, куда что класть.', 'recycle-helper' ), $region_name_prepositional ) ); ?></p>
	</header>

	<section class="rh-container-colors__section" aria-labelledby="container-colors-legend">
		<h2 id="container-colors-legend"><?php esc_html_e( 'Пять контейнеров', 'recycle-helper' ); ?></h2>
		<div class="rh-containers__grid rh-container-colors__container-grid">
			<?php foreach ( $containers as $container ) : ?>
				<article class="rh-container-card <?php echo esc_attr( $container['class'] ); ?>">
					<span class="rh-container-card__icon <?php echo esc_attr( $container['icon_class'] ); ?>" aria-hidden="true"></span>
					<h3><?php echo esc_html( $container['title'] ); ?></h3>
					<p><?php echo esc_html( $container['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="rh-container-colors__section rh-container-colors__section--muted" aria-labelledby="container-colors-items">
		<h2 id="container-colors-items"><?php esc_html_e( 'Куда класть конкретный предмет', 'recycle-helper' ); ?></h2>
		<div class="rh-container-colors__groups">
			<?php foreach ( $container_item_groups as $group ) : ?>
				<article class="rh-container-colors__group rh-container-colors__group--<?php echo esc_attr( $group['key'] ); ?>">
					<div class="rh-container-colors__group-heading">
						<span class="rh-container-colors__icon <?php echo 'garbage-can.svg' === $group['icon'] ? 'rh-container-colors__icon--can' : ''; ?>" aria-hidden="true">
							<img src="<?php echo esc_url( $colors_icon_base . $group['icon'] ); ?>" alt="">
						</span>
						<h3><?php echo esc_html( $group['title'] ); ?></h3>
					</div>

					<ul class="rh-container-colors__chips" aria-label="<?php echo esc_attr( $group['title'] ); ?>">
						<?php foreach ( $group['items'] as $item ) : ?>
							<li class="rh-tag rh-container-colors__chip"><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>

					<?php if ( ! empty( $group['note'] ) ) : ?>
						<p class="rh-container-colors__note"><?php echo esc_html( $group['note'] ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="rh-container-colors__dropoff">
			<h3><?php esc_html_e( 'Не в контейнеры', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Эти вещи сдают отдельно: в магазин, специальную сеть точек или на площадку.', 'recycle-helper' ); ?></p>

			<div class="rh-container-colors__groups rh-container-colors__groups--dropoff">
				<?php foreach ( $dropoff_groups as $group ) : ?>
					<article class="rh-container-colors__group rh-container-colors__group--dropoff rh-container-colors__group--<?php echo esc_attr( $group['key'] ); ?>">
						<div class="rh-container-colors__group-heading">
							<span class="rh-container-colors__icon" aria-hidden="true">
								<img src="<?php echo esc_url( $colors_icon_base . $group['icon'] ); ?>" alt="">
							</span>
							<h3><?php echo esc_html( $group['title'] ); ?></h3>
						</div>

						<ul class="rh-container-colors__chips" aria-label="<?php echo esc_attr( $group['title'] ); ?>">
							<?php foreach ( $group['items'] as $item ) : ?>
								<li class="rh-tag rh-container-colors__chip"><?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>

						<?php if ( ! empty( $group['note'] ) ) : ?>
							<p class="rh-container-colors__note"><?php echo esc_html( $group['note'] ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>

			<p class="rh-container-colors__footnote">
				<?php esc_html_e( 'Масло — в контейнеры сети «Riebukas» (VASA), бесплатно. Остывшее масло — в любую герметично закрытую ёмкость, мыть не нужно.', 'recycle-helper' ); ?>
			</p>
		</div>
	</section>

	<section class="rh-container-colors__section" aria-labelledby="container-colors-faq">
		<h2 id="container-colors-faq"><?php esc_html_e( 'Частые вопросы про сортировку', 'recycle-helper' ); ?></h2>
		<div class="rh-faq-list">
			<?php foreach ( $faq_items as $faq_item ) : ?>
				<article>
					<h3><?php echo esc_html( $faq_item['question'] ); ?></h3>
					<p><?php echo esc_html( $faq_item['answer'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
</main>

<?php
$faq_schema = array(
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		static function ( $faq_item ) {
			return array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $faq_item['question'] ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => wp_strip_all_tags( $faq_item['answer'] ),
				),
			);
		},
		$faq_items
	),
);

$breadcrumb_schema = array(
	'@type'           => 'BreadcrumbList',
	'itemListElement' => array(
		array(
			'@type'    => 'ListItem',
			'position' => 1,
			'name'     => __( 'Главная', 'recycle-helper' ),
			'item'     => rh_localized_url( '/' ),
		),
		array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => __( 'Цвета контейнеров', 'recycle-helper' ),
			'item'     => rh_localized_url( '/container-colors/' ),
		),
	),
);

$structured_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		$breadcrumb_schema,
		$faq_schema,
	),
);
?>
<script type="application/ld+json">
<?php echo wp_json_encode( $structured_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>
</script>

<?php
get_footer();
