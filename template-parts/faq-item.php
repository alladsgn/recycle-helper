<?php
/**
 * Один пункт FAQ. Помечен через Schema.org FAQPage — важно для AEO (чтобы
 * ИИ-поисковики вроде ChatGPT/Perplexity могли прямо цитировать ответ).
 * Ожидает переменные $question и $answer.
 */
if ( ! isset( $question, $answer ) ) {
	return;
}
?>
<div class="rh-faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
	<h3 itemprop="name"><?php echo esc_html( $question ); ?></h3>
	<div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
		<p itemprop="text"><?php echo esc_html( $answer ); ?></p>
	</div>
</div>
