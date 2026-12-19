<?php
/**
 * Flexible layout: text box and image. A stone box with a lead paragraph
 * beside a photo.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'] ?? array();

if ( empty( $sdbx_fields['text'] ) ) {
	return;
}
?>
<section id="<?php echo esc_attr( sdbx_section_id( $args ) ); ?>" class="pt-section">
	<div class="container-site grid grid-cols-1 lg:grid-cols-2">
		<div class="flex items-center bg-stone-10 p-[clamp(1.75rem,5vw,5.5rem)]">
			<p class="text-lead"><?php echo sdbx_inline( $sdbx_fields['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sdbx_inline(). ?></p>
		</div>
		<?php if ( ! empty( $sdbx_fields['image'] ) ) : ?>
			<?php
			echo sdbx_acf_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
				$sdbx_fields['image'],
				'sdbx-lg',
				array(
					'sizes' => '(min-width: 1024px) 50vw, 100vw',
					'class' => 'aspect-[4/3] h-full w-full object-cover',
				)
			);
			?>
		<?php endif; ?>
	</div>
</section>
