<?php
/**
 * Flexible layout: two-column text. Lead paragraph left, body text right.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'] ?? array();

if ( empty( $sdbx_fields['lead'] ) && empty( $sdbx_fields['text'] ) ) {
	return;
}
?>
<section id="<?php echo esc_attr( sdbx_section_id( $args ) ); ?>" class="py-section">
	<div class="container-site grid grid-cols-1 gap-8 lg:grid-cols-2 lg:gap-[clamp(3rem,6vw,6.5rem)]">
		<?php if ( ! empty( $sdbx_fields['lead'] ) ) : ?>
			<p class="text-lead"><?php echo sdbx_inline( $sdbx_fields['lead'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sdbx_inline(). ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $sdbx_fields['text'] ) ) : ?>
			<div class="wysiwyg"><?php echo wp_kses_post( $sdbx_fields['text'] ); ?></div>
		<?php endif; ?>
	</div>
</section>
