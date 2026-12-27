<?php
/**
 * Template Name: Container colors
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
		'title' => __( 'Yellow container', 'recycle-helper' ),
		'items' => array(
			__( 'Plastic bottle (no deposit)', 'recycle-helper' ),
			__( 'Metal can', 'recycle-helper' ),
			__( 'Tetra Pak (milk, juice)', 'recycle-helper' ),
			__( 'Yogurt pot (rinsed)', 'recycle-helper' ),
			__( 'Metal jar lid', 'recycle-helper' ),
			__( 'Plastic bag, film', 'recycle-helper' ),
			__( 'Packaging foam', 'recycle-helper' ),
		),
		'note'  => __( 'Large scrap metal does not go here: it needs a separate paid collection (EMP, Metruna) and by law cannot go in the container.', 'recycle-helper' ),
	),
	array(
		'key'   => 'green',
		'icon'  => 'garbage-can.svg',
		'title' => __( 'Green container', 'recycle-helper' ),
		'items' => array(
			__( 'Glass bottle or jar', 'recycle-helper' ),
		),
	),
	array(
		'key'   => 'blue',
		'icon'  => 'garbage-can.svg',
		'title' => __( 'Blue container', 'recycle-helper' ),
		'items' => array(
			__( 'Paper, cardboard (not laminated)', 'recycle-helper' ),
			__( 'Newspapers, magazines', 'recycle-helper' ),
		),
	),
	array(
		'key'   => 'orange',
		'icon'  => 'garbage-can.svg',
		'title' => __( 'Orange bag', 'recycle-helper' ),
		'items' => array(
			__( 'Cores, peels, food leftovers', 'recycle-helper' ),
		),
		'note'  => __( 'Tie the bag tightly and put it in the food waste container if your yard has one; if not, in the black container.', 'recycle-helper' ),
	),
	array(
		'key'   => 'black',
		'icon'  => 'garbage-can.svg',
		'title' => __( 'Black container', 'recycle-helper' ),
		'items' => array(
			__( 'Used paper napkin', 'recycle-helper' ),
			__( 'Disposable diaper', 'recycle-helper' ),
			__( 'Used toothbrush', 'recycle-helper' ),
			__( 'Greasy pizza box', 'recycle-helper' ),
			__( 'Receipt (thermal paper)', 'recycle-helper' ),
		),
	),
);

$dropoff_groups = array(
	array(
		'key'   => 'store',
		'icon'  => 'store.svg',
		'title' => __( 'Shop', 'recycle-helper' ),
		'items' => array(
			__( 'Battery, accumulator', 'recycle-helper' ),
		),
	),
	array(
		'key'   => 'network',
		'icon'  => 'map.svg',
		'title' => __( 'Separate network of points', 'recycle-helper' ),
		'items' => array(
			__( 'Old clothes', 'recycle-helper' ),
			__( 'Cooking oil (used)', 'recycle-helper' ),
		),
	),
	array(
		'key'   => 'site',
		'icon'  => 'location.svg',
		'title' => __( 'Site', 'recycle-helper' ),
		'items' => array(
			__( 'Construction debris', 'recycle-helper' ),
			__( 'Window glass, mirror', 'recycle-helper' ),
		),
	),
);

$faq_items = array(
	array(
		'question' => __( 'What if I\'m not sure which container an item goes in?', 'recycle-helper' ),
		'answer'   => __( 'Use the search on this site: take a photo of the item, describe it or scan its barcode.', 'recycle-helper' ),
	),
	array(
		'question' => __( 'Do I need to wash packaging before throwing it away?', 'recycle-helper' ),
		'answer'   => __( 'A quick rinse to remove food is enough. It doesn\'t have to be perfectly clean, but dirty packaging spoils a batch of recyclables.', 'recycle-helper' ),
	),
	array(
		'question' => __( 'What do I do with bulky waste that doesn\'t fit in a container?', 'recycle-helper' ),
		'answer'   => __( 'Furniture, mattresses and appliances don\'t go in ordinary bins. Take them to a special site or order a collection.', 'recycle-helper' ),
	),
);

get_header();
?>

<nav class="rh-breadcrumbs">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'recycle-helper' ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php esc_html_e( 'Container colors', 'recycle-helper' ); ?></span>
</nav>

<main class="rh-container-colors">
	<header class="rh-page__hero rh-container-colors__hero">
		<h1><?php esc_html_e( 'Container colors', 'recycle-helper' ); ?></h1>
		<p><?php echo esc_html( sprintf( __( '%s has five container colors. Below is a table of specific items so you don\'t have to guess what goes where.', 'recycle-helper' ), $region_name_prepositional ) ); ?></p>
	</header>

	<section class="rh-container-colors__section" aria-labelledby="container-colors-legend">
		<h2 id="container-colors-legend"><?php esc_html_e( 'Five containers', 'recycle-helper' ); ?></h2>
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
		<h2 id="container-colors-items"><?php esc_html_e( 'Where a specific item goes', 'recycle-helper' ); ?></h2>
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
			<h3><?php esc_html_e( 'Not in containers', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'These items are handed in separately: to a shop, a special network of points or a waste site.', 'recycle-helper' ); ?></p>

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
				<?php esc_html_e( 'Oil goes in the “Riebukas” containers (VASA), free of charge. Pour cooled oil into any sealed container; no need to wash it.', 'recycle-helper' ); ?>
			</p>
		</div>
	</section>

	<section class="rh-container-colors__section" aria-labelledby="container-colors-faq">
		<h2 id="container-colors-faq"><?php esc_html_e( 'Sorting FAQ', 'recycle-helper' ); ?></h2>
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
			'name'     => __( 'Home', 'recycle-helper' ),
			'item'     => rh_localized_url( '/' ),
		),
		array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => __( 'Container colors', 'recycle-helper' ),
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
