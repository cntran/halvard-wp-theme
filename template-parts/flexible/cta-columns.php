<?php
/**
 * Flexible layout: call to action, columns. Stone band with a heading and an
 * arrow link per column.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_items = array_filter(
	(array) ( $args['fields']['items'] ?? array() ),
	static fn( $item ) => ! empty( $item['heading'] ) && sdbx_normalize_link( $item['link'] ?? null )
);

if ( ! $sdbx_items ) {
	return;
}
?>
<section id="<?php echo esc_attr( sdbx_section_id( $args ) ); ?>" class="bg-stone-20 py-[clamp(4rem,9.9vw,10.7rem)]">
	<div class="container-site">
		<ul class="mx-auto grid max-w-[73rem] gap-12 md:grid-cols-2 md:gap-8">
			<?php foreach ( $sdbx_items as $sdbx_item ) : ?>
				<li>
					<h2 class="max-w-[28rem] text-lead"><?php echo esc_html( $sdbx_item['heading'] ); ?></h2>
					<p class="mt-[clamp(1.25rem,2.4vw,2.5rem)]"><?php sdbx_the_arrow_link( $sdbx_item['link'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
