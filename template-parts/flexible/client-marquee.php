<?php
/**
 * Flexible layout: client names scrolling sideways (js/modules/marquee.js).
 *
 * The list is in the HTML once for screen readers; a duplicate (hidden from
 * assistive tech) makes the loop seamless. A button pauses the motion, and
 * with reduced motion the names show as a static wrapped list.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'] ?? array();
$sdbx_names  = array_values( array_filter( array_map( static fn( $row ) => trim( (string) ( $row['name'] ?? '' ) ), (array) ( $sdbx_fields['names'] ?? array() ) ) ) );

if ( ! $sdbx_names ) {
	return;
}

$sdbx_id = sdbx_section_id( $args );
?>
<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="py-section text-center">
	<div class="container-site">
		<?php if ( ! empty( $sdbx_fields['heading'] ) ) : ?>
			<h2 class="text-h3 font-bold"><?php echo esc_html( $sdbx_fields['heading'] ); ?></h2>
		<?php endif; ?>
		<?php if ( ! empty( $sdbx_fields['text'] ) ) : ?>
			<p class="mt-[clamp(1rem,2vw,1.75rem)]"><?php echo sdbx_inline( $sdbx_fields['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sdbx_inline(). ?></p>
		<?php endif; ?>
	</div>

	<div class="marquee mt-[clamp(2.5rem,5vw,5.5rem)]" data-marquee>
		<div class="marquee__track">
			<?php foreach ( array( false, true ) as $sdbx_copy ) : ?>
				<ul class="flex shrink-0 flex-wrap justify-center gap-x-[clamp(3rem,7vw,7.5rem)] gap-y-4 px-[clamp(1.5rem,3.5vw,3.75rem)] text-lead motion-safe:flex-nowrap"<?php echo $sdbx_copy ? ' aria-hidden="true"' : ''; ?>>
					<?php foreach ( $sdbx_names as $sdbx_name ) : ?>
						<li class="whitespace-nowrap"><?php echo esc_html( $sdbx_name ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="container-site mt-[clamp(2rem,4vw,4rem)] flex flex-col items-center gap-6">
		<button type="button" class="hidden min-h-6 text-small underline underline-offset-4 hover:no-underline" aria-pressed="false" data-marquee-toggle aria-controls="<?php echo esc_attr( $sdbx_id ); ?>">
			<?php esc_html_e( 'Pause scrolling names', 'sdbx-theme' ); ?>
		</button>
		<?php if ( ! empty( $sdbx_fields['link'] ) ) : ?>
			<p><?php sdbx_the_arrow_link( $sdbx_fields['link'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
