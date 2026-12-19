<?php
/**
 * Flexible layout: client groups. Copper-bordered boxes with a heading and
 * names in up to three columns.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_groups = array_filter( (array) ( $args['fields']['groups'] ?? array() ), static fn( $g ) => ! empty( $g['heading'] ) );

if ( ! $sdbx_groups ) {
	return;
}
?>
<section id="<?php echo esc_attr( sdbx_section_id( $args ) ); ?>" class="py-section">
	<div class="container-site space-y-[clamp(1.5rem,3vw,3rem)]">
		<?php foreach ( $sdbx_groups as $sdbx_group ) : ?>
			<?php $sdbx_names = array_filter( array_map( 'trim', explode( "\n", (string) ( $sdbx_group['names'] ?? '' ) ) ) ); ?>
			<div class="border-2 border-copper p-[clamp(1.5rem,4vw,4.25rem)]">
				<h2 class="text-h3 font-bold"><?php echo esc_html( $sdbx_group['heading'] ); ?></h2>
				<?php if ( $sdbx_names ) : ?>
					<ul class="mt-[clamp(1.25rem,2.5vw,2.5rem)] gap-x-12 sm:columns-2 lg:columns-3">
						<?php foreach ( $sdbx_names as $sdbx_name ) : ?>
							<li class="break-inside-avoid py-1"><?php echo esc_html( $sdbx_name ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
