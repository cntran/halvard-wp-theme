<?php
/**
 * Flexible layout: centred lead paragraph.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_text = $args['fields']['text'] ?? '';

if ( '' === $sdbx_text ) {
	return;
}
?>
<section id="<?php echo esc_attr( sdbx_section_id( $args ) ); ?>" class="pt-section">
	<div class="container-site">
		<p class="mx-auto max-w-[73rem] text-center text-lead"><?php echo sdbx_inline( $sdbx_text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sdbx_inline(). ?></p>
	</div>
</section>
