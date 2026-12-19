<?php
/**
 * Flexible layout: text and accordion. Heading, text, link and photo on the
 * left; stone boxes that expand on the right.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'] ?? array();
$sdbx_items  = array_filter( (array) ( $sdbx_fields['items'] ?? array() ), static fn( $item ) => ! empty( $item['title'] ) );
$sdbx_id     = sdbx_section_id( $args );
?>
<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="py-section">
	<div class="container-site grid grid-cols-1 gap-12 lg:grid-cols-[minmax(0,40fr)_minmax(0,60fr)] lg:gap-[clamp(3rem,6vw,6.5rem)]">
		<div>
			<?php if ( ! empty( $sdbx_fields['heading'] ) ) : ?>
				<h2 class="text-h3 font-bold"><?php echo esc_html( $sdbx_fields['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $sdbx_fields['text'] ) ) : ?>
				<p class="mt-[clamp(1.25rem,2.4vw,2.5rem)]"><?php echo sdbx_inline( $sdbx_fields['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sdbx_inline(). ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $sdbx_fields['link'] ) ) : ?>
				<p class="mt-[clamp(1.25rem,2.4vw,2.5rem)]"><?php sdbx_the_arrow_link( $sdbx_fields['link'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $sdbx_fields['image'] ) ) : ?>
				<div class="mt-[clamp(2rem,4vw,4.5rem)]">
					<?php
					echo sdbx_acf_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
						$sdbx_fields['image'],
						'sdbx-lg',
						array(
							'sizes' => '(min-width: 1024px) 40vw, 100vw',
							'class' => 'aspect-[4/3] w-full object-cover',
						)
					);
					?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $sdbx_items ) : ?>
			<ul class="space-y-[0.625rem]">
				<?php foreach ( array_values( $sdbx_items ) as $sdbx_i => $sdbx_item ) : ?>
					<li class="bg-stone-10 px-[clamp(1.25rem,2.6vw,2.75rem)] py-[clamp(1.25rem,2vw,2.25rem)]">
						<?php
						get_template_part(
							'template-parts/components/accordion',
							null,
							array(
								'id'          => $sdbx_id . '-' . ( $sdbx_i + 1 ),
								'title'       => $sdbx_item['title'],
								'content'     => $sdbx_item['content'] ?? '',
								'title_class' => 'text-lead',
								'panel_class' => 'pt-6',
							)
						);
						?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
