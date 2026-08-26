<?php
/**
 * 3 шага на главной — точный текст и цвета из Figma.
 */
$steps = array(
	array( 'class' => 'rh-hero-step--1', 'icon_class' => 'rh-hero-step__icon--photo', 'title' => 'Сфотографируй или опиши', 'text' => 'Камера, текст или штрих-код — как удобнее.' ),
	array( 'class' => 'rh-hero-step--2', 'icon_class' => 'rh-hero-step__icon--ai', 'title' => 'ИИ подсказывает категорию', 'text' => 'Узнаёшь, куда именно это относится — и почему.' ),
	array( 'class' => 'rh-hero-step--3', 'icon_class' => 'rh-hero-step__icon--pin', 'title' => 'Находишь пункт рядом', 'text' => 'Ближайший контейнер, автомат или пункт приёма.' ),
);
?>
<h2 class="rh-sr-only"><?php esc_html_e( 'Как пользоваться помощником переработки', 'recycle-helper' ); ?></h2>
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
