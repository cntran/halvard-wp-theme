<?php
/**
 * Flexible layout: sections with a jump menu (js/modules/jump-nav.js).
 * Sticky menu on the left from lg; a horizontal scroller above the
 * sections below lg. Sections without content are skipped.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_sections = array_values(
	array_filter(
		(array) ( $args['fields']['sections'] ?? array() ),
		static fn( $s ) => ! empty( $s['title'] ) && '' !== trim( wp_strip_all_tags( (string) ( $s['content'] ?? '' ) ) )
	)
);

if ( ! $sdbx_sections ) {
	return;
}

$sdbx_id = sdbx_section_id( $args );
?>
<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="py-section">
	<div class="container-site grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,22rem)_minmax(0,1fr)] lg:gap-[clamp(3rem,6vw,6.5rem)]">
		<?php if ( count( $sdbx_sections ) > 1 ) : ?>
			<nav class="lg:sticky lg:top-8 lg:self-start" aria-label="<?php esc_attr_e( 'On this page', 'sdbx-theme' ); ?>" data-jump-nav>
				<ul class="-mx-gutter flex gap-2 overflow-x-auto px-gutter pb-2 lg:mx-0 lg:block lg:space-y-2 lg:overflow-visible lg:p-0">
					<?php foreach ( $sdbx_sections as $sdbx_i => $sdbx_section ) : ?>
						<li class="shrink-0">
							<a class="block whitespace-nowrap bg-stone-20 px-5 py-3 text-small font-bold hover:bg-stone-50 aria-[current=true]:bg-stone-50 lg:whitespace-normal" href="#<?php echo esc_attr( $sdbx_id . '-' . sanitize_title( $sdbx_section['title'] ) ); ?>">
								<?php echo esc_html( $sdbx_section['title'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<div class="space-y-[clamp(3rem,6vw,6rem)] lg:col-start-2">
			<?php foreach ( $sdbx_sections as $sdbx_section ) : ?>
				<div id="<?php echo esc_attr( $sdbx_id . '-' . sanitize_title( $sdbx_section['title'] ) ); ?>" data-jump-target>
					<h2 class="text-h2 font-bold"><?php echo esc_html( $sdbx_section['title'] ); ?></h2>
					<div class="wysiwyg mt-6 max-w-prose"><?php echo wp_kses_post( $sdbx_section['content'] ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
