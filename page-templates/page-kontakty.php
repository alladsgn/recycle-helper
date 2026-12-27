<?php
/**
 * Template Name: Contacts
 *
 * The form below is markup only. Sending messages will be handled by a ready-made
 * plugin (Contact Form 7 or WPForms): writing a custom form handler from scratch
 * makes no sense, this is a solved problem.
 */

get_header();
?>

<nav class="rh-breadcrumbs">
	<a href="<?php echo esc_url( rh_localized_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'recycle-helper' ); ?></a>
	<span aria-hidden="true">→</span>
	<span class="is-current"><?php esc_html_e( 'Contacts', 'recycle-helper' ); ?></span>
</nav>

<header class="rh-page__hero">
	<h1><?php esc_html_e( 'Contacts', 'recycle-helper' ); ?></h1>
	<p><?php esc_html_e( 'Found an error, want to suggest a collection point or just get in touch? Write to us.', 'recycle-helper' ); ?></p>
</header>

<div class="rh-contact-layout">
	<div class="rh-contact-form">
		<h3><?php esc_html_e( 'Write to us', 'recycle-helper' ); ?></h3>
		<?php
		// TODO: replace with the form shortcode once Contact Form 7 / WPForms is installed, for example:
		// echo do_shortcode( '[contact-form-7 id="123" title="Contacts"]' );
		?>
	</div>

</div>

<?php
get_footer();
