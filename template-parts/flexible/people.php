<?php
/**
 * Flexible layout: people. Ink band with heading and text; portrait cards
 * hang below its bottom edge. With a bio link, hover/focus shows "Read Bio".
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'] ?? array();
$sdbx_people = array_filter( (array) ( $sdbx_fields['people'] ?? array() ), static fn( $p ) => ! empty( $p['name'] ) );
?>
<section id="<?php echo esc_attr( sdbx_section_id( $args ) ); ?>" class="relative">
	<div class="bg-ink pb-[clamp(10rem,22vw,22rem)] pt-section text-white">
		<div class="container-site grid grid-cols-1 gap-6 lg:grid-cols-2 lg:gap-[clamp(3rem,6vw,6.5rem)]">
			<?php if ( ! empty( $sdbx_fields['heading'] ) ) : ?>
				<h2 class="text-h2 font-bold"><?php echo esc_html( $sdbx_fields['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $sdbx_fields['text'] ) ) : ?>
				<div class="wysiwyg"><?php echo wp_kses_post( $sdbx_fields['text'] ); ?></div>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $sdbx_people ) : ?>
		<div class="container-site relative -mt-[clamp(8rem,19vw,19rem)] grid grid-cols-1 pb-section lg:grid-cols-2 lg:gap-[clamp(3rem,6vw,6.5rem)]">
			<ul class="grid grid-cols-1 gap-[clamp(0.75rem,1.2vw,1.25rem)] min-[480px]:grid-cols-2 lg:col-start-2">
				<?php foreach ( $sdbx_people as $sdbx_person ) : ?>
					<?php $sdbx_link = sdbx_normalize_link( $sdbx_person['link'] ?? null ); ?>
					<li class="group relative grid overflow-hidden border-2 border-copper bg-ink text-white">
						<?php
						echo sdbx_acf_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
							$sdbx_person['photo'] ?? 0,
							'sdbx-md',
							array(
								'sizes' => '(min-width: 1024px) 25vw, (min-width: 480px) 50vw, 100vw',
								'class' => '[grid-area:1/1] aspect-[3/4] w-full object-cover object-top',
								'alt'   => '',
							)
						);
						?>
						<span class="pointer-events-none absolute inset-x-0 top-0 h-1/3 bg-gradient-to-b from-ink/80 to-transparent" aria-hidden="true"></span>
						<?php // Grid item, not positioned: the link's ::after covers the whole card, and z-10 keeps the name above the overlay. ?>
						<h3 class="z-10 self-start p-[clamp(1rem,1.6vw,1.75rem)] text-small font-bold [grid-area:1/1]">
							<?php if ( $sdbx_link ) : ?>
								<a <?php echo sdbx_link_attributes( $sdbx_link, 'after:absolute after:inset-0 after:content-[\'\']' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $sdbx_person['name'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $sdbx_person['name'] ); ?>
							<?php endif; ?>
						</h3>
						<?php if ( $sdbx_link ) : ?>
							<span class="pointer-events-none absolute inset-0 flex items-end bg-ink/80 p-[clamp(1rem,1.6vw,1.75rem)] opacity-0 transition-opacity group-focus-within:opacity-100 group-hover:opacity-100" aria-hidden="true">
								<span class="link-arrow text-small"><?php esc_html_e( 'Read Bio', 'sdbx-theme' ); ?><?php sdbx_the_icon( 'arrow-cta', 'link-arrow__icon' ); ?></span>
							</span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
</section>
