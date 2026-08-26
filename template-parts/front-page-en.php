<?php
/**
 * English pitch version of the front page.
 */

get_header();

$materials_url = rh_localized_url( '/materials/' );
$map_url       = rh_localized_url( '/map/' );
$colors_url    = rh_localized_url( '/container-colors/' );
$deposit_url   = rh_localized_url( '/bottle-deposit/' );
?>

<section class="rh-hero">
	<span class="rh-hero__blob rh-hero__blob--1" aria-hidden="true"></span>
	<span class="rh-hero__blob rh-hero__blob--2" aria-hidden="true"></span>
	<div class="rh-hero__intro">
		<div class="rh-hero__copy">
			<h1 class="rh-hero__title">
				<span class="rh-hero__title-part">Not sure where to</span>
				<span class="rh-hero-word" data-hero-word-rotator data-hero-words="<?php echo esc_attr( wp_json_encode( array( 'return', 'take', 'drop off', 'give away', 'sell' ) ) ); ?>">
					<span class="rh-hero-word__text" data-hero-word-text>return</span>
					<span class="rh-hero-word__measure" data-hero-word-measure aria-hidden="true">return</span>
				</span>
				<span class="rh-hero__title-part">an item in Vilnius?</span>
			</h1>
			<p class="rh-hero__subtitle">
				Three quick ways to find the right bin, drop-off point or reuse option.
			</p>
		</div>
		<div class="rh-hero__visual" aria-hidden="true">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero.png' ) ); ?>" alt="" decoding="async" fetchpriority="high">
		</div>
	</div>

	<h2 class="rh-sr-only">How the recycling helper works</h2>
	<ol class="rh-hero-steps">
		<li class="rh-hero-step rh-hero-step--1">
			<span class="rh-hero-step__icon rh-hero-step__icon--photo"></span>
			<div class="rh-hero-step__body">
				<h3>Take a photo or describe it</h3>
				<p>Use a camera, text or barcode - whatever is easiest.</p>
			</div>
		</li>
		<li class="rh-hero-step rh-hero-step--2">
			<span class="rh-hero-step__icon rh-hero-step__icon--ai"></span>
			<div class="rh-hero-step__body">
				<h3>AI suggests the category</h3>
				<p>See what the item is and why it belongs there.</p>
			</div>
		</li>
		<li class="rh-hero-step rh-hero-step--3">
			<span class="rh-hero-step__icon rh-hero-step__icon--pin"></span>
			<div class="rh-hero-step__body">
				<h3>Find a nearby point</h3>
				<p>Open the closest container, return machine or collection point.</p>
			</div>
		</li>
	</ol>
</section>

<section class="rh-actions">
	<h2>What can you do?</h2>
	<div class="rh-actions__feature-grid">
		<button type="button" class="rh-action-card rh-action-card--featured rh-action-card--spotlight" data-search-spotlight-trigger>
			<img class="rh-action-card__image" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/2-illustration.png' ) ); ?>" alt="" loading="lazy" decoding="async">
			<h3>Ask the AI helper</h3>
			<p>Take a photo, scan a barcode or type the item name - the helper suggests what to do next.</p>
		</button>

		<article class="rh-action-card rh-action-card--compact rh-action-card--disabled" aria-label="Reuse section is in progress">
			<span class="rh-action-card__icon rh-action-card__icon--repair" aria-hidden="true">♡</span>
			<h3>Donate or repair?</h3>
			<p>Second hand, charity, repair services and reuse options.</p>
		</article>

		<a href="<?php echo esc_url( $colors_url ); ?>" class="rh-action-card rh-action-card--compact">
			<span class="rh-action-card__icon rh-action-card__icon--colors" aria-hidden="true">▤</span>
			<h3>Container colors</h3>
			<p>Yellow, green, blue, orange and black containers.</p>
		</a>

		<a href="<?php echo esc_url( $materials_url ); ?>" class="rh-action-card rh-action-card--compact">
			<span class="rh-action-card__icon rh-action-card__icon--recycle" aria-hidden="true">▱</span>
			<h3>Where should it go?</h3>
			<p>A material guide from batteries and electronics to textiles and bulky waste.</p>
		</a>

		<a href="<?php echo esc_url( $map_url ); ?>" class="rh-action-card rh-action-card--compact">
			<span class="rh-action-card__icon rh-action-card__icon--map" aria-hidden="true">⌁</span>
			<h3>Find it on the map</h3>
			<p>Containers, bulky waste sites, drop-off points and return machines near you.</p>
		</a>
	</div>
</section>

<section class="rh-seo-strip">
	<div class="rh-section-inner">
		<h2>How it works</h2>
		<p>Recycle helps people in Vilnius choose the right route for an item: recycle, donate, repair, return for deposit or take it to a verified collection point. The map combines public data with editorial checks.</p>
	</div>
</section>

<section class="rh-reuse-banner">
	<div class="rh-section-inner rh-reuse-banner__inner">
		<span class="rh-reuse-banner__icon" aria-hidden="true"></span>
		<div>
			<h2>Not everything needs to become waste</h2>
			<p>If an item still works, the helper can point people toward reuse first: donate, sell, repair or give away. If it is broken, it shows the right disposal route in Vilnius.</p>
		</div>
	</div>
</section>

<section class="rh-stats">
	<h2 class="rh-sr-only">Recycle Helper in numbers</h2>
	<dl class="rh-section-inner rh-stats__grid">
		<div class="rh-stat">
			<dt>2,500+</dt>
			<dd>points on the map</dd>
		</div>
		<div class="rh-stat">
			<dt>20+</dt>
			<dd>waste categories</dd>
		</div>
		<div class="rh-stat">
			<dt>1</dt>
			<dd>city - Vilnius</dd>
		</div>
		<div class="rh-stat">
			<dt>3 ways</dt>
			<dd>photo, barcode or text search</dd>
		</div>
	</dl>
</section>

<section class="rh-map-preview">
	<div class="rh-section-inner rh-map-preview__panel">
		<header class="rh-map-preview__header">
			<h2>Find the nearest collection point</h2>
			<h4>Explore containers, bulky waste sites, electronics points, textile containers, battery points and return machines in Vilnius.</h4>
		</header>

		<div class="rh-map-preview__filters" aria-label="Map categories">
			<span>Batteries</span>
			<span>Textiles</span>
			<span>Electronics</span>
			<span>Bulky waste</span>
			<span>Deposit</span>
			<span>Containers</span>
		</div>

		<div class="rh-map-preview__body">
			<div class="rh-map-preview__visual" aria-label="Collection point map preview">
				<span class="rh-map-pin rh-map-pin--lg" aria-hidden="true"></span>
				<span class="rh-map-pin rh-map-pin--sm rh-map-pin--one" aria-hidden="true"></span>
				<span class="rh-map-pin rh-map-pin--sm rh-map-pin--two" aria-hidden="true"></span>
				<span class="rh-map-pin rh-map-pin--sm rh-map-pin--three" aria-hidden="true"></span>
				<span class="rh-map-preview__caption">Interactive collection point map</span>
			</div>

			<aside class="rh-nearby">
				<h4>Near you</h4>
				<div class="rh-nearby__item">
					<span>
						<strong>Electronics drop-off point</strong>
						<small>EMP</small>
					</span>
					<em>1.2 km</em>
				</div>
				<div class="rh-nearby__item">
					<span>
						<strong>Textile container</strong>
						<small>Humana</small>
					</span>
					<em>850 m</em>
				</div>
				<div class="rh-nearby__item">
					<span>
						<strong>Deposit return machine</strong>
						<small>Deposit</small>
					</span>
					<em>400 m</em>
				</div>
				<a href="<?php echo esc_url( $map_url ); ?>">Show all →</a>
			</aside>
		</div>

		<a href="<?php echo esc_url( $map_url ); ?>" class="rh-map-preview__button">
			<span>Open the map</span>
		</a>
	</div>
</section>

<section class="rh-containers">
	<div class="rh-section-inner">
		<h2>Separate collection containers</h2>
		<div class="rh-containers__grid">
			<a href="<?php echo esc_url( $colors_url ); ?>" class="rh-container-card rh-container-card--yellow">
				<span class="rh-container-card__icon rh-container-card__icon--yellow" aria-hidden="true"></span>
				<h3>Yellow container</h3>
				<p>Plastic, metal, cartons and packaging foam</p>
			</a>
			<a href="<?php echo esc_url( $colors_url ); ?>" class="rh-container-card rh-container-card--green">
				<span class="rh-container-card__icon rh-container-card__icon--green" aria-hidden="true"></span>
				<h3>Green container</h3>
				<p>Glass bottles and jars without a deposit mark</p>
			</a>
			<a href="<?php echo esc_url( $colors_url ); ?>" class="rh-container-card rh-container-card--blue">
				<span class="rh-container-card__icon rh-container-card__icon--blue" aria-hidden="true"></span>
				<h3>Blue container</h3>
				<p>Paper and cardboard without food residue</p>
			</a>
			<a href="<?php echo esc_url( $colors_url ); ?>" class="rh-container-card rh-container-card--orange">
				<span class="rh-container-card__icon rh-container-card__icon--orange" aria-hidden="true"></span>
				<h3>Orange bag</h3>
				<p>Food waste where this collection is available</p>
			</a>
			<a href="<?php echo esc_url( $colors_url ); ?>" class="rh-container-card rh-container-card--black">
				<span class="rh-container-card__icon rh-container-card__icon--black" aria-hidden="true"></span>
				<h3>Black container</h3>
				<p>Mixed household waste that cannot be recycled</p>
			</a>
		</div>
	</div>
</section>

<section class="rh-where-to-recycle">
	<h2>Where to drop off in Vilnius</h2>
	<div class="rh-recycle-grid">
		<?php
		$recycle_items = array(
			array( 'icon' => '📦', 'title' => 'Batteries and accumulators', 'desc' => 'Shops and verified drop-off points' ),
			array( 'icon' => '💡', 'title' => 'Light bulbs and lamps', 'desc' => 'Retailers and special collection points' ),
			array( 'icon' => '🔌', 'title' => 'Old phone or laptop', 'desc' => 'Electronics points and appliance stores' ),
			array( 'icon' => '👕', 'title' => 'Clothes and textiles', 'desc' => 'Textile containers and reuse options' ),
			array( 'icon' => '🚚', 'title' => 'Mattress or furniture', 'desc' => 'Bulky waste sites in Vilnius' ),
			array( 'icon' => '🥤', 'title' => 'Deposit bottle or can', 'desc' => 'Return machine' ),
		);
		foreach ( $recycle_items as $item ) :
			?>
			<a href="<?php echo esc_url( $materials_url ); ?>" class="rh-recycle-row">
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
		<h2>Common questions</h2>
		<div class="rh-faq__list">
			<?php
			$faqs = array(
				array(
					'question' => 'Where can I recycle batteries in Vilnius?',
					'answer'   => 'Use the map and choose Batteries. It shows verified drop-off points from the current Recycle database.',
				),
				array(
					'question' => 'Where can I take electronics?',
					'answer'   => 'Small electronics can often be taken to electronics collection points or participating stores. The map keeps these points separate from general containers.',
				),
				array(
					'question' => 'Do I need to wash packaging before sorting?',
					'answer'   => 'Remove food and liquid residue. Packaging should not contaminate other materials in the container.',
				),
				array(
					'question' => 'Where should bulky waste go?',
					'answer'   => 'Furniture, mattresses and other large items should go to bulky waste collection sites, not to ordinary street containers.',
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
