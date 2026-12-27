<?php
/**
 * Home page: the main sections from the Figma design.
 */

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
				<span class="rh-hero__title-part"><?php esc_html_e( 'Not sure where to', 'recycle-helper' ); ?></span>
				<span class="rh-hero-word" data-hero-word-rotator data-hero-words="<?php echo esc_attr( wp_json_encode( array( __( 'take', 'recycle-helper' ), __( 'drop off', 'recycle-helper' ), __( 'sell', 'recycle-helper' ), __( 'give away', 'recycle-helper' ), __( 'return', 'recycle-helper' ) ) ) ); ?>">
					<span class="rh-hero-word__text" data-hero-word-text><?php esc_html_e( 'take', 'recycle-helper' ); ?></span>
					<span class="rh-hero-word__measure" data-hero-word-measure aria-hidden="true"><?php esc_html_e( 'take', 'recycle-helper' ); ?></span>
				</span>
				<span class="rh-hero__title-part"><?php echo esc_html( sprintf( __( 'an item %s?', 'recycle-helper' ), $region_in ) ); ?></span>
			</h1>
			<p class="rh-hero__subtitle">
				<?php esc_html_e( 'Just three steps and you will know exactly what to do with any item.', 'recycle-helper' ); ?>
			</p>
		</div>
		<div class="rh-hero__visual" aria-hidden="true">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero-helper.webp' ) ); ?>" alt="" width="1328" height="910" decoding="async" fetchpriority="high">
		</div>
	</div>
	<?php get_template_part( 'template-parts/hero-steps' ); ?>
</section>

<section class="rh-actions">
	<h2><?php esc_html_e( 'What can you do?', 'recycle-helper' ); ?></h2>
	<div class="rh-actions__feature-grid">
		<button type="button" class="rh-action-card rh-action-card--featured rh-action-card--spotlight" data-search-spotlight-trigger>
			<img class="rh-action-card__image" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/2-illustration.png' ) ); ?>" alt="" loading="lazy" decoding="async">
			<h3><?php esc_html_e( 'Ask the AI assistant', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Take a photo of the item or its barcode, or type its name, and the AI will tell you where it goes.', 'recycle-helper' ); ?></p>
		</button>

		<article class="rh-action-card rh-action-card--compact rh-action-card--disabled" data-soon-label="<?php esc_attr_e( 'Soon', 'recycle-helper' ); ?>" aria-label="<?php esc_attr_e( 'The reuse section is coming soon', 'recycle-helper' ); ?>">
			<span class="rh-action-card__icon rh-action-card__icon--repair" aria-hidden="true">♡</span>
			<h3><?php esc_html_e( 'Can it be given away or repaired?', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Second hand, charity, repair shops and reuse.', 'recycle-helper' ); ?></p>
		</article>

		<a href="<?php echo esc_url( rh_localized_url( '/container-colors/' ) ); ?>" class="rh-action-card rh-action-card--compact">
			<span class="rh-action-card__icon rh-action-card__icon--colors" aria-hidden="true">▤</span>
			<h3><?php esc_html_e( 'Container colors', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Yellow, green, blue, orange and black containers.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/materials/' ) ); ?>" class="rh-action-card rh-action-card--compact">
			<span class="rh-action-card__icon rh-action-card__icon--recycle" aria-hidden="true">▱</span>
			<h3><?php esc_html_e( 'Where does this item go?', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'The full catalog of materials, from batteries to old furniture. Search by name or filter by category.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/map/' ) ); ?>" class="rh-action-card rh-action-card--compact">
			<span class="rh-action-card__icon rh-action-card__icon--map" aria-hidden="true">⌁</span>
			<h3><?php esc_html_e( 'Find on the map', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'The nearest containers, waste sites, collection points and machines.', 'recycle-helper' ); ?></p>
		</a>
	</div>

	<div class="rh-actions__grid rh-actions__grid--legacy" hidden aria-hidden="true">

		<a href="<?php echo esc_url( rh_localized_url( '/about/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--repair" aria-hidden="true">🤝</span>
			<h3><?php esc_html_e( 'Can it be given away or repaired?', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Second hand, charity, repair shops and reuse.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/materials/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--recycle" aria-hidden="true">♻️</span>
			<h3><?php esc_html_e( 'Where can I recycle it?', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Collection points, containers, bulky waste sites, clothes and appliances.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/materials/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--dispose" aria-hidden="true">🗑️</span>
			<h3><?php esc_html_e( 'Where to dispose?', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Electronics, batteries, light bulbs, medicines, paint, tires and large items.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/bottle-deposit/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--bottles" aria-hidden="true">🥤</span>
			<h3><?php esc_html_e( 'Bottle deposit', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Deposit return machines and the nearest return points.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/container-colors/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--colors" aria-hidden="true">🎨</span>
			<h3><?php esc_html_e( 'Container colors', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'Yellow, green, blue, orange and mixed waste containers.', 'recycle-helper' ); ?></p>
		</a>

		<a href="<?php echo esc_url( rh_localized_url( '/map/' ) ); ?>" class="rh-action-card">
			<span class="rh-action-card__icon rh-action-card__icon--map" aria-hidden="true">📍</span>
			<h3><?php esc_html_e( 'Find on the map', 'recycle-helper' ); ?></h3>
			<p><?php esc_html_e( 'The nearest containers, waste sites, collection points and machines.', 'recycle-helper' ); ?></p>
		</a>

	</div>
</section>

<section class="rh-seo-strip">
	<div class="rh-section-inner">
		<h2><?php esc_html_e( 'How it works', 'recycle-helper' ); ?></h2>
		<p><?php echo esc_html( sprintf( __( 'We help you find bulky waste sites, deposit return machines and collection points for electronics, batteries, clothes and other waste %s. The AI assistant tells you which container to use, where to take an item or how to recycle it.', 'recycle-helper' ), $region_in ) ); ?></p>
	</div>
</section>

<section class="rh-reuse-banner">
	<div class="rh-section-inner rh-reuse-banner__inner">
		<span class="rh-reuse-banner__icon" aria-hidden="true"></span>
		<div>
			<h2><?php esc_html_e( 'Not everything has to be thrown away', 'recycle-helper' ); ?></h2>
			<p><?php echo esc_html( sprintf( __( 'If an item still works, the AI first suggests ways to reuse it: give it away, sell it, repair it or donate it to charity. If it is broken, it shows the right way to dispose of it %s.', 'recycle-helper' ), $region_in ) ); ?></p>
		</div>
	</div>
</section>

<section class="rh-stats">
	<h2 class="rh-sr-only"><?php esc_html_e( 'Recycle Helper in numbers', 'recycle-helper' ); ?></h2>
	<dl class="rh-section-inner rh-stats__grid">
		<?php
		$stats = array(
			array( 'value' => '2 500+', 'label' => __( 'points on the map', 'recycle-helper' ) ),
			array( 'value' => '20+', 'label' => __( 'waste categories', 'recycle-helper' ) ),
			array( 'value' => '1', 'label' => sprintf( __( 'city: %s', 'recycle-helper' ), $region_name ) ),
			array( 'value' => __( '3 ways', 'recycle-helper' ), 'label' => __( 'to find where it goes: photo, barcode, text', 'recycle-helper' ) ),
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
			<h2><?php esc_html_e( 'Find the nearest point on the map', 'recycle-helper' ); ?></h2>
			<h4><?php echo esc_html( sprintf( __( 'We show containers, bulky waste sites, collection points for electronics, clothes and batteries, and deposit return machines %s.', 'recycle-helper' ), $region_in ) ); ?></h4>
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
			<span><?php esc_html_e( 'Open the map', 'recycle-helper' ); ?></span>
		</a>
	</div>
</section>

<section class="rh-containers">
	<div class="rh-section-inner">
		<h2><?php esc_html_e( 'Containers for separate collection', 'recycle-helper' ); ?></h2>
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
	<h2><?php echo esc_html( sprintf( __( 'Where to take %s', 'recycle-helper' ), $region_in ) ); ?></h2>
	<div class="rh-recycle-grid">
		<?php
		$recycle_items = array(
			array( 'icon' => '📦', 'title' => __( 'Batteries and accumulators', 'recycle-helper' ), 'desc' => __( 'Shops, EMP points', 'recycle-helper' ) ),
			array( 'icon' => '📦', 'title' => __( 'Light bulbs and lamps', 'recycle-helper' ), 'desc' => __( 'Shops that sell light bulbs', 'recycle-helper' ) ),
			array( 'icon' => '📦', 'title' => __( 'Old phone or laptop', 'recycle-helper' ), 'desc' => __( 'EMP points, electronics shops', 'recycle-helper' ) ),
			array( 'icon' => '👕', 'title' => __( 'Clothes and textiles', 'recycle-helper' ), 'desc' => 'Humana, Ecoservice' ),
			array( 'icon' => '🚚', 'title' => __( 'Mattress and furniture', 'recycle-helper' ), 'desc' => sprintf( __( 'Bulky waste sites %s', 'recycle-helper' ), $region_in ) ),
			array( 'icon' => '🥤', 'title' => __( 'Plastic bottle with deposit', 'recycle-helper' ), 'desc' => __( 'Deposit machine', 'recycle-helper' ) ),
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
		<h2><?php esc_html_e( 'Frequently asked questions', 'recycle-helper' ); ?></h2>
		<div class="rh-faq__list">
			<?php
			$faqs = array(
				array(
					'question' => sprintf( __( 'How do I return deposit bottles to a return machine %s?', 'recycle-helper' ), $region_in ),
					'answer'   => sprintf( __( 'Bottles and cans with the deposit mark carry a deposit. In %s, return them to a deposit machine, get a receipt and use it at the shop checkout.', 'recycle-helper' ), $region_name_prepositional ),
				),
				array(
					'question' => sprintf( __( 'Where can I take electronics and batteries %s?', 'recycle-helper' ), $region_in ),
					'answer'   => sprintf( __( 'In %s, batteries are usually accepted by supermarkets and EMP points. Electronics are best taken to specialized collection points or electronics shops.', 'recycle-helper' ), $region_name_prepositional ),
				),
				array(
					'question' => __( 'Do I need to wash packaging before sorting?', 'recycle-helper' ),
					'answer'   => __( 'Just remove food and liquid leftovers. Packaging shouldn\'t dirty other waste in the container.', 'recycle-helper' ),
				),
				array(
					'question' => sprintf( __( 'Where can I dispose of bulky waste %s?', 'recycle-helper' ), $region_in ),
					'answer'   => sprintf( __( 'Mattresses, furniture and other large items %s go to bulky waste sites, or you can order a collection.', 'recycle-helper' ), $region_in ),
				),
				array(
					'question' => sprintf( __( 'Where are the bulky waste sites %s?', 'recycle-helper' ), $region_in ),
					'answer'   => __( 'Open the map and choose the bulky items category. We\'ll show the nearest sites and their key details.', 'recycle-helper' ),
				),
				array(
					'question' => __( 'Where can I get rid of an old mattress or furniture?', 'recycle-helper' ),
					'answer'   => __( 'If the item can still be used, try giving it away or selling it first. If not, take it to a bulky waste site.', 'recycle-helper' ),
				),
				array(
					'question' => __( 'What can go in the yellow container?', 'recycle-helper' ),
					'answer'   => __( 'The yellow container is usually for plastic, metal and composite packaging without food or liquid leftovers.', 'recycle-helper' ),
				),
				array(
					'question' => __( 'Where is the nearest bottle deposit machine?', 'recycle-helper' ),
					'answer'   => __( 'Open the map and choose “Deposit machines”. They are usually near supermarkets.', 'recycle-helper' ),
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
