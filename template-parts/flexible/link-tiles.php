<?php
/**
 * Flexible layout: link tiles. A heading on ink, then full-width photo
 * tiles. Hover or focus darkens the tile (and swaps to the hover image) and
 * reveals the text and link; on phones and touch screens they always show.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'] ?? array();
$sdbx_tiles  = array_filter(
	(array) ( $sdbx_fields['tiles'] ?? array() ),
	static fn( $tile ) => ! empty( $tile['title'] ) && sdbx_normalize_link( $tile['link'] ?? null )
);

if ( ! $sdbx_tiles ) {
	return;
}

$sdbx_heading = $sdbx_fields['heading'] ?? '';
$sdbx_cols    = min( count( $sdbx_tiles ), 3 );
$sdbx_grid    = array(
	1 => 'md:grid-cols-1',
	2 => 'md:grid-cols-2',
	3 => 'md:grid-cols-3',
);
// Shown always on phones and touch screens; on hover/focus elsewhere.
$sdbx_reveal = 'md:opacity-0 md:transition-opacity md:group-hover:opacity-100 md:group-focus-within:opacity-100 [@media(hover:none)]:opacity-100';
?>
<section id="<?php echo esc_attr( sdbx_section_id( $args ) ); ?>" class="bg-white">
	<?php if ( '' !== $sdbx_heading ) : ?>
		<div class="bg-ink pb-[clamp(2.5rem,4vw,4.25rem)] pt-[clamp(1rem,2vw,2rem)]">
			<h2 class="container-site text-center text-h3 font-bold text-copper"><?php echo esc_html( $sdbx_heading ); ?></h2>
		</div>
	<?php endif; ?>

	<ul class="<?php echo esc_attr( 'relative grid gap-[0.625rem] before:absolute before:inset-x-0 before:top-0 before:hidden before:h-1/2 before:bg-ink before:content-[\'\'] md:before:block ' . $sdbx_grid[ $sdbx_cols ] ); ?>">
		<?php foreach ( $sdbx_tiles as $sdbx_tile ) : ?>
			<?php $sdbx_hover = $sdbx_tile['hover_image'] ?? 0; ?>
			<li class="group relative isolate flex aspect-[4/3] flex-col overflow-hidden bg-ink p-[clamp(1.5rem,2.9vw,3rem)] text-white md:aspect-[565/710]">
				<?php
				echo sdbx_acf_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
					$sdbx_tile['image'] ?? 0,
					'sdbx-lg',
					array(
						'sizes' => '(min-width: 768px) 33vw, 100vw',
						'class' => 'absolute inset-0 -z-10 h-full w-full object-cover',
						'alt'   => '',
					)
				);
				if ( $sdbx_hover ) {
					echo sdbx_acf_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
						$sdbx_hover,
						'sdbx-lg',
						array(
							'sizes' => '(min-width: 768px) 33vw, 100vw',
							'class' => 'absolute inset-0 -z-10 h-full w-full object-cover opacity-0 transition-opacity group-focus-within:opacity-100 group-hover:opacity-100',
							'alt'   => '',
						)
					);
				}
				?>
				<span class="absolute inset-x-0 top-0 -z-10 h-1/2 bg-gradient-to-b from-ink/70 to-transparent" aria-hidden="true"></span>
				<span class="<?php echo esc_attr( 'absolute inset-0 -z-10 bg-ink/80 ' . $sdbx_reveal ); ?>" aria-hidden="true"></span>

				<h3 class="text-h3 font-bold"><?php echo esc_html( $sdbx_tile['title'] ); ?></h3>
				<?php if ( ! empty( $sdbx_tile['text'] ) ) : ?>
					<p class="<?php echo esc_attr( 'mt-[clamp(1rem,2vw,2rem)] max-w-[28rem] text-lead ' . $sdbx_reveal ); ?>"><?php echo esc_html( $sdbx_tile['text'] ); ?></p>
				<?php endif; ?>
				<p class="<?php echo esc_attr( 'mt-auto pt-6 ' . $sdbx_reveal ); ?>">
					<?php sdbx_the_arrow_link( $sdbx_tile['link'], 'after:absolute after:inset-0 after:content-[\'\']', __( 'Learn More', 'sdbx-theme' ), $sdbx_tile['title'] ); ?>
				</p>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
