<?php
/**
 * Flexible layout: accordion list. Items separated by rules; items with
 * content expand.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_items = array_filter( (array) ( $args['fields']['items'] ?? array() ), static fn( $item ) => ! empty( $item['title'] ) );

if ( ! $sdbx_items ) {
	return;
}

$sdbx_id = sdbx_section_id( $args );
?>
<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="py-section">
	<div class="container-site">
		<ul>
			<?php foreach ( array_values( $sdbx_items ) as $sdbx_i => $sdbx_item ) : ?>
				<li class="border-b-2 border-copper px-[clamp(1rem,2vw,2rem)] py-[clamp(1.5rem,2.6vw,2.75rem)] has-[[aria-expanded=true]]:bg-stone-10">
					<?php
					get_template_part(
						'template-parts/components/accordion',
						null,
						array(
							'id'          => $sdbx_id . '-' . ( $sdbx_i + 1 ),
							'title'       => $sdbx_item['title'],
							'subtitle'    => $sdbx_item['subtitle'] ?? '',
							'content'     => $sdbx_item['content'] ?? '',
							'heading_tag' => 'h2',
							'title_class' => 'text-lead',
							'panel_class' => 'max-w-[73rem] pt-6',
						)
					);
					?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
