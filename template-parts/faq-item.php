<?php
/**
 * One FAQ item. Marked up with Schema.org FAQPage, which matters for AEO
 * (so AI search engines such as ChatGPT or Perplexity can quote the answer directly).
 * Expects the $question and $answer variables.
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
