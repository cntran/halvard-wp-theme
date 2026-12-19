<?php
/**
 * Flexible layout: page hero (the page's h1).
 *
 * Styles: large (home: full photo, display title), banner (photo band with
 * title) and split (ink panel with title and link, photo on the right;
 * on phones the photo sits under the panel). The overlay header sits on top.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields  = $args['fields'] ?? array();
$sdbx_style   = in_array( $sdbx_fields['style'] ?? '', array( 'large', 'banner', 'split' ), true ) ? $sdbx_fields['style'] : 'split';
$sdbx_heading = '' !== ( $sdbx_fields['heading'] ?? '' ) ? sdbx_inline( $sdbx_fields['heading'] ) : esc_html( get_the_title() );
$sdbx_link    = $sdbx_fields['link'] ?? null;
$sdbx_image   = $sdbx_fields['image'] ?? 0;
$sdbx_id      = sdbx_section_id( $args );

if ( 'split' === $sdbx_style ) : ?>
	<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="relative bg-ink text-white xl:min-h-[clamp(36rem,41.6vw,44.9rem)]">
		<div class="container-site relative z-10 flex flex-col justify-center pb-12 pt-[clamp(8.5rem,20vw,12rem)] xl:min-h-[clamp(36rem,41.6vw,44.9rem)] xl:pb-section xl:pt-[11rem]">
			<div class="xl:w-[calc(50%-3rem)]">
				<h1 class="text-hero"><?php echo $sdbx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sdbx_inline() / esc_html(). ?></h1>
				<?php if ( $sdbx_link ) : ?>
					<p class="mt-[clamp(1.5rem,3vw,2.75rem)]"><?php sdbx_the_arrow_link( $sdbx_link ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $sdbx_image ) : ?>
			<div class="relative px-gutter pb-0 before:absolute before:inset-x-0 before:top-0 before:h-1/4 before:bg-ink before:content-[''] max-xl:bg-white xl:absolute xl:inset-y-0 xl:right-0 xl:w-1/2 xl:p-0 xl:before:hidden">
				<?php
				echo sdbx_acf_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
					$sdbx_image,
					'sdbx-xl',
					array(
						'sizes'    => '(min-width: 1280px) 50vw, 100vw',
						'class'    => 'relative aspect-[495/417] h-full w-full object-cover sm:aspect-[16/9] xl:aspect-auto',
						'priority' => 0 === ( $args['index'] ?? 0 ),
					)
				);
				?>
				<span class="pointer-events-none absolute inset-x-0 top-0 hidden h-48 bg-gradient-to-b from-ink/70 to-transparent xl:block" aria-hidden="true"></span>
			</div>
		<?php endif; ?>
	</section>
	<?php
	return;
endif;

$sdbx_is_large = 'large' === $sdbx_style;
?>
<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="<?php echo esc_attr( $sdbx_is_large ? 'relative flex min-h-[clamp(32rem,72vw,49.4rem)] items-end overflow-hidden bg-ink text-white' : 'relative flex min-h-[clamp(20rem,30vw,32.4rem)] items-end overflow-hidden bg-ink text-white' ); ?>">
	<?php
	if ( $sdbx_image ) {
		echo sdbx_acf_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
			$sdbx_image,
			'sdbx-xl',
			array(
				'sizes'    => '100vw',
				'class'    => 'absolute inset-0 h-full w-full object-cover',
				'priority' => 0 === ( $args['index'] ?? 0 ),
			)
		);
	}
	?>
	<?php // Scrims: keep the header and the title readable on any photo. ?>
	<span class="pointer-events-none absolute inset-x-0 top-0 h-48 bg-gradient-to-b from-ink/70 to-transparent" aria-hidden="true"></span>
	<span class="pointer-events-none absolute inset-0 bg-gradient-to-tr from-ink/80 via-ink/20 to-transparent" aria-hidden="true"></span>

	<div class="container-site relative pb-[clamp(2.5rem,5vw,5.25rem)] pt-40">
		<h1 class="<?php echo esc_attr( $sdbx_is_large ? 'max-w-[59rem] text-display' : 'max-w-[59rem] text-hero' ); ?>"><?php echo $sdbx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sdbx_inline() / esc_html(). ?></h1>
		<?php if ( $sdbx_link ) : ?>
			<p class="mt-8"><?php sdbx_the_arrow_link( $sdbx_link ); ?></p>
		<?php endif; ?>
	</div>
</section>
