<?php
/**
 * Template Name: Bottle deposit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$deposit_steps = array(
	array(
		'title' => __( 'Find the deposit mark', 'recycle-helper' ),
		'text'  => __( 'The bottle or can label must show the deposit system mark (a “D” and a barcode).', 'recycle-helper' ),
	),
	array(
		'title' => __( 'Take it to a shop', 'recycle-helper' ),
		'text'  => __( 'Deposit machines stand at the entrance of Maxima, Rimi, IKI and other large shops.', 'recycle-helper' ),
	),
	array(
		'title' => __( 'Scan the container', 'recycle-helper' ),
		'text'  => __( 'The machine reads the barcode and accepts bottles and cans one at a time.', 'recycle-helper' ),
	),
	array(
		'title' => __( 'Take the receipt', 'recycle-helper' ),
		'text'  => __( 'Exchange the receipt for cash at the checkout or use it as a discount on your purchase.', 'recycle-helper' ),
	),
);

$condition_columns = array(
	array(
		'title' => __( 'Accepted', 'recycle-helper' ),
		'class' => 'accepts',
		'items' => array(
			__( 'PET plastic bottles (0.1–3 l) with the deposit mark', 'recycle-helper' ),
			__( 'Glass bottles with the deposit system mark', 'recycle-helper' ),
			__( 'Aluminum and tin drink cans', 'recycle-helper' ),
		),
	),
	array(
		'title' => __( 'Not accepted', 'recycle-helper' ),
		'class' => 'rejects',
		'items' => array(
			__( 'Bottles without the deposit mark', 'recycle-helper' ),
			__( 'Broken glass', 'recycle-helper' ),
			__( 'Containers bought in another country', 'recycle-helper' ),
			__( 'Badly crushed or dirty containers may not scan', 'recycle-helper' ),
		),
	),
);

$faq_items = array(
	array(
		'question' => __( 'How much is the deposit per bottle?', 'recycle-helper' ),
		'answer'   => __( 'The deposit is fixed at 10 euro cents per container, whatever its size or type. It was set in 2015 by the Ministry of Environment of Lithuania.', 'recycle-helper' ),
	),
	array(
		'question' => __( 'Can I return containers bought outside Lithuania?', 'recycle-helper' ),
		'answer'   => __( 'No, the Lithuanian deposit system only accepts containers with the local deposit mark.', 'recycle-helper' ),
	),
	array(
		'question' => __( 'What if the machine is broken or full?', 'recycle-helper' ),
		'answer'   => __( 'Try another machine nearby. You can find them on the map of collection points.', 'recycle-helper' ),
	),
);

get_header();
?>

<nav class="rh-breadcrumbs">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'recycle-helper' ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php esc_html_e( 'Bottle deposit', 'recycle-helper' ); ?></span>
</nav>

<main class="rh-bottle-deposit">
	<header class="rh-page__hero rh-bottle-deposit__hero<?php echo has_post_thumbnail() ? ' rh-bottle-deposit__hero--with-image' : ''; ?>">
		<div class="rh-bottle-deposit__hero-content">
			<h1><?php esc_html_e( 'Bottle deposit', 'recycle-helper' ); ?></h1>
			<p><?php esc_html_e( 'Lithuania has a deposit return system (DGS): you get the deposit back for marked bottles and cans at a return machine in any large shop.', 'recycle-helper' ); ?></p>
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
						'alt'     => $thumbnail_alt ? $thumbnail_alt : __( 'Bottles and cans for the deposit return machine', 'recycle-helper' ),
						'loading' => 'eager',
					)
				);
				?>
			</figure>
		<?php endif; ?>
	</header>

	<section class="rh-bottle-deposit__section" aria-labelledby="bottle-deposit-steps">
		<h2 id="bottle-deposit-steps"><?php esc_html_e( 'How it works', 'recycle-helper' ); ?></h2>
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
		<h2 id="bottle-deposit-conditions"><?php esc_html_e( 'What the machines accept', 'recycle-helper' ); ?></h2>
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
				<h2 id="bottle-deposit-map"><?php esc_html_e( 'Find a machine nearby', 'recycle-helper' ); ?></h2>
				<p><?php esc_html_e( 'See the nearest deposit return machines on the map of collection points.', 'recycle-helper' ); ?></p>
			</div>
			<a class="rh-btn rh-btn--primary" href="<?php echo esc_url( rh_localized_url( '/map/' ) ); ?>">
				<?php esc_html_e( 'Open the map →', 'recycle-helper' ); ?>
			</a>
		</div>
	</section>

	<section class="rh-bottle-deposit__section rh-bottle-deposit__section--muted" aria-labelledby="bottle-deposit-faq">
		<h2 id="bottle-deposit-faq"><?php esc_html_e( 'Deposit FAQ', 'recycle-helper' ); ?></h2>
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
			'name'     => __( 'Home', 'recycle-helper' ),
			'item'     => rh_localized_url( '/' ),
		),
		array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => __( 'Bottle deposit', 'recycle-helper' ),
			'item'     => rh_localized_url( '/bottle-deposit/' ),
		),
	),
);

$how_to_schema = array(
	'@type' => 'HowTo',
	'name'  => __( 'How to return bottles in Lithuania', 'recycle-helper' ),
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
