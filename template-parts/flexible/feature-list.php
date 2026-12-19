<?php
/**
 * Flexible layout: feature list. Optional heading and intro, then rows of
 * title | text separated by copper rules. Ink or white background.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields  = $args['fields'] ?? array();
$sdbx_items   = array_filter( (array) ( $sdbx_fields['items'] ?? array() ), static fn( $item ) => ! empty( $item['title'] ) );
$sdbx_heading = $sdbx_fields['heading'] ?? '';
$sdbx_intro   = $sdbx_fields['intro'] ?? '';
$sdbx_navy    = 'white' !== ( $sdbx_fields['background'] ?? 'ink' );

if ( ! $sdbx_items && '' === $sdbx_intro ) {
	return;
}
?>
<section id="<?php echo esc_attr( sdbx_section_id( $args ) ); ?>" class="<?php echo esc_attr( $sdbx_navy ? 'bg-ink py-section text-white' : 'py-section' ); ?>">
	<div class="container-site">
		<div class="mx-auto max-w-[88.2rem]">
			<?php if ( '' !== $sdbx_heading ) : ?>
				<h2 class="text-h2 font-bold"><?php echo esc_html( $sdbx_heading ); ?></h2>
			<?php endif; ?>

			<?php if ( '' !== $sdbx_intro ) : ?>
				<p class="<?php echo esc_attr( '' !== $sdbx_heading ? 'mt-8 max-w-[73rem] text-lead' : 'mx-auto max-w-[70rem] text-lead' ); ?>"><?php echo sdbx_inline( $sdbx_intro ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sdbx_inline(). ?></p>
			<?php endif; ?>

			<?php if ( $sdbx_items ) : ?>
				<ul class="<?php echo esc_attr( '' !== $sdbx_heading ? 'mt-[clamp(2.5rem,5vw,5rem)] border-t-2 border-copper' : 'mt-[clamp(2.5rem,5vw,5rem)]' ); ?>">
					<?php foreach ( $sdbx_items as $sdbx_item ) : ?>
						<li class="grid gap-4 border-b-2 border-copper py-[clamp(1.75rem,3.5vw,3.5rem)] lg:grid-cols-[minmax(0,26rem)_minmax(0,1fr)] lg:gap-12">
							<?php $sdbx_tag = '' !== $sdbx_heading ? 'h3' : 'h2'; ?>
							<<?php echo esc_html( $sdbx_tag ); ?> class="text-lead"><?php echo esc_html( $sdbx_item['title'] ); ?></<?php echo esc_html( $sdbx_tag ); ?>>
							<?php if ( ! empty( $sdbx_item['text'] ) ) : ?>
								<p class="max-w-[60rem]"><?php echo sdbx_inline( $sdbx_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sdbx_inline(). ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>
