<?php
/**
 * The three steps on the home page: exact text and colors from Figma.
 */
$steps = array(
	array( 'class' => 'rh-hero-step--1', 'icon_class' => 'rh-hero-step__icon--photo', 'title' => __( 'Take a photo or describe it', 'recycle-helper' ), 'text' => __( 'Camera, text or barcode, whichever suits you.', 'recycle-helper' ) ),
	array( 'class' => 'rh-hero-step--2', 'icon_class' => 'rh-hero-step__icon--ai', 'title' => __( 'The AI suggests a category', 'recycle-helper' ), 'text' => __( 'You learn exactly where it belongs, and why.', 'recycle-helper' ) ),
	array( 'class' => 'rh-hero-step--3', 'icon_class' => 'rh-hero-step__icon--pin', 'title' => __( 'You find a point nearby', 'recycle-helper' ), 'text' => __( 'The nearest container, machine or collection point.', 'recycle-helper' ) ),
);
?>
<h2 class="rh-sr-only"><?php esc_html_e( 'How to use the recycling assistant', 'recycle-helper' ); ?></h2>
<ol class="rh-hero-steps">
	<?php foreach ( $steps as $step ) : ?>
		<li class="rh-hero-step <?php echo esc_attr( $step['class'] ); ?>">
			<span class="rh-hero-step__icon <?php echo esc_attr( $step['icon_class'] ); ?>"></span>
			<div class="rh-hero-step__body">
				<h3><?php echo esc_html( $step['title'] ); ?></h3>
				<p><?php echo esc_html( $step['text'] ); ?></p>
			</div>
		</li>
	<?php endforeach; ?>
</ol>
