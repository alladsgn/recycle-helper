<?php
/**
 * Template Name: Сдать бутылки
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$deposit_steps = array(
	array(
		'title' => __( 'Найдите значок депозита', 'recycle-helper' ),
		'text'  => __( 'На этикетке бутылки или банки должен быть знак депозитной системы («D» + штрихкод).', 'recycle-helper' ),
	),
	array(
		'title' => __( 'Отнесите в магазин', 'recycle-helper' ),
		'text'  => __( 'Тароматы стоят у входа в Maxima, Rimi, IKI и других крупных магазинах.', 'recycle-helper' ),
	),
	array(
		'title' => __( 'Отсканируйте тару', 'recycle-helper' ),
		'text'  => __( 'Автомат считает штрихкод и примет бутылку или банку по одной штуке.', 'recycle-helper' ),
	),
	array(
		'title' => __( 'Заберите чек', 'recycle-helper' ),
		'text'  => __( 'Обменяйте чек на деньги на кассе или используйте как скидку при покупке.', 'recycle-helper' ),
	),
);

$condition_columns = array(
	array(
		'title' => __( 'Принимают', 'recycle-helper' ),
		'class' => 'accepts',
		'items' => array(
			__( 'Пластиковые бутылки PET (0,1–3 л) с депозитным знаком', 'recycle-helper' ),
			__( 'Стеклянные бутылки со знаком депозитной системы', 'recycle-helper' ),
			__( 'Алюминиевые и жестяные банки из-под напитков', 'recycle-helper' ),
		),
	),
	array(
		'title' => __( 'Не принимают', 'recycle-helper' ),
		'class' => 'rejects',
		'items' => array(
			__( 'Бутылки без депозитного знака', 'recycle-helper' ),
			__( 'Разбитое стекло', 'recycle-helper' ),
			__( 'Тара, купленная в другой стране', 'recycle-helper' ),
			__( 'Сильно мятая или грязная тара — может не отсканироваться', 'recycle-helper' ),
		),
	),
);

$faq_items = array(
	array(
		'question' => __( 'Сколько стоит залог за бутылку?', 'recycle-helper' ),
		'answer'   => __( 'Залог фиксированный — 10 евроцентов за единицу тары, независимо от объёма и типа упаковки. Установлен в 2015 году министерством охраны окружающей среды Литвы.', 'recycle-helper' ),
	),
	array(
		'question' => __( 'Можно ли сдать тару, купленную не в Литве?', 'recycle-helper' ),
		'answer'   => __( 'Нет, депозитная система Литвы принимает только тару с местным депозитным знаком.', 'recycle-helper' ),
	),
	array(
		'question' => __( 'Что делать, если автомат неисправен или переполнен?', 'recycle-helper' ),
		'answer'   => __( 'Попробуйте другой автомат поблизости — их список есть на карте пунктов приёма.', 'recycle-helper' ),
	),
);

get_header();
?>

<nav class="rh-breadcrumbs">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php esc_html_e( 'Главная', 'recycle-helper' ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php esc_html_e( 'Сдать бутылки', 'recycle-helper' ); ?></span>
</nav>

<main class="rh-bottle-deposit">
	<header class="rh-page__hero rh-bottle-deposit__hero<?php echo has_post_thumbnail() ? ' rh-bottle-deposit__hero--with-image' : ''; ?>">
		<div class="rh-bottle-deposit__hero-content">
			<h1><?php esc_html_e( 'Сдать бутылки', 'recycle-helper' ); ?></h1>
			<p><?php esc_html_e( 'В Литве действует депозитная система (DGS): за бутылки и банки с маркировкой можно вернуть залог в таромате в любом крупном магазине.', 'recycle-helper' ); ?></p>
		</div>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="rh-bottle-deposit__hero-media">
				<?php
				$thumbnail_id  = get_post_thumbnail_id();
				$thumbnail_alt = trim( (string) get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true ) );

				the_post_thumbnail(
					'large',
					array(
						'class'   => 'rh-bottle-deposit__hero-image',
						'alt'     => $thumbnail_alt ? $thumbnail_alt : __( 'Бутылки и банки для сдачи в депозитный автомат', 'recycle-helper' ),
						'loading' => 'eager',
					)
				);
				?>
			</figure>
		<?php endif; ?>
	</header>

	<section class="rh-bottle-deposit__section" aria-labelledby="bottle-deposit-steps">
		<h2 id="bottle-deposit-steps"><?php esc_html_e( 'Как это работает', 'recycle-helper' ); ?></h2>
		<ol class="rh-bottle-deposit__steps">
			<?php foreach ( $deposit_steps as $index => $step ) : ?>
				<li class="rh-bottle-deposit__step">
					<span class="rh-bottle-deposit__step-number"><?php echo esc_html( (string) ( $index + 1 ) ); ?></span>
					<h3><?php echo esc_html( $step['title'] ); ?></h3>
					<p><?php echo esc_html( $step['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<section class="rh-bottle-deposit__section" aria-labelledby="bottle-deposit-conditions">
		<h2 id="bottle-deposit-conditions"><?php esc_html_e( 'Что принимают автоматы', 'recycle-helper' ); ?></h2>
		<div class="rh-bottle-deposit__conditions">
			<?php foreach ( $condition_columns as $column ) : ?>
				<article class="rh-condition-card rh-bottle-deposit__condition rh-bottle-deposit__condition--<?php echo esc_attr( $column['class'] ); ?>">
					<h3><?php echo esc_html( $column['title'] ); ?></h3>
					<ul>
						<?php foreach ( $column['items'] as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="rh-bottle-deposit__section" aria-labelledby="bottle-deposit-map">
		<div class="rh-bottle-deposit__map-teaser">
			<div>
				<h2 id="bottle-deposit-map"><?php esc_html_e( 'Найти автомат рядом', 'recycle-helper' ); ?></h2>
				<p><?php esc_html_e( 'Посмотрите ближайшие таромат-автоматы на карте пунктов приёма.', 'recycle-helper' ); ?></p>
			</div>
			<a class="rh-btn rh-btn--primary" href="<?php echo esc_url( rh_localized_url( '/map/' ) ); ?>">
				<?php esc_html_e( 'Открыть карту →', 'recycle-helper' ); ?>
			</a>
		</div>
	</section>

	<section class="rh-bottle-deposit__section rh-bottle-deposit__section--muted" aria-labelledby="bottle-deposit-faq">
		<h2 id="bottle-deposit-faq"><?php esc_html_e( 'Частые вопросы про депозит', 'recycle-helper' ); ?></h2>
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
			'name'     => __( 'Сдать бутылки', 'recycle-helper' ),
			'item'     => rh_localized_url( '/bottle-deposit/' ),
		),
	),
);

$how_to_schema = array(
	'@type' => 'HowTo',
	'name'  => __( 'Как сдать бутылки в Литве', 'recycle-helper' ),
	'step'  => array_map(
		static function ( $step, $index ) {
			return array(
				'@type'    => 'HowToStep',
				'position' => $index + 1,
				'name'     => wp_strip_all_tags( $step['title'] ),
				'text'     => wp_strip_all_tags( $step['text'] ),
			);
		},
		$deposit_steps,
		array_keys( $deposit_steps )
	),
);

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

$structured_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		$breadcrumb_schema,
		$how_to_schema,
		$faq_schema,
	),
);
?>
<script type="application/ld+json">
<?php echo wp_json_encode( $structured_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?>
</script>

<?php
get_footer();
