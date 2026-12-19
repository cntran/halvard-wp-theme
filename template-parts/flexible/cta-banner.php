<?php
/**
 * Flexible layout: call to action, banner. Centred heading, text and link
 * on a stone band.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'] ?? array();

if ( empty( $sdbx_fields['heading'] ) ) {
	return;
}
?>
<section id="<?php echo esc_attr( sdbx_section_id( $args ) ); ?>" class="bg-stone-20 py-section text-center">
	<div class="container-site">
		<h2 class="text-h3 font-bold"><?php echo esc_html( $sdbx_fields['heading'] ); ?></h2>
		<?php if ( ! empty( $sdbx_fields['text'] ) ) : ?>
			<p class="mx-auto mt-[clamp(1.25rem,2.3vw,2.5rem)] max-w-[47.5rem]"><?php echo sdbx_inline( $sdbx_fields['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sdbx_inline(). ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $sdbx_fields['link'] ) ) : ?>
			<p class="mt-[clamp(1.25rem,2.3vw,2.5rem)]"><?php sdbx_the_arrow_link( $sdbx_fields['link'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
