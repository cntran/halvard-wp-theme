<?php
/**
 * Halvard Advisory logo: copper monogram mark + wordmark, linked home.
 *
 * The wordmark is live text in the theme font and takes the text colour
 * (white in the header, ink in the footer). The mark is an inline SVG.
 *
 * @package SDBX_Theme
 *
 * @var array $args {
 *     @type string $class Classes for the link (sets size and text colour).
 * }
 */

$sdbx_class = $args['class'] ?? '';
?>
<a class="<?php echo esc_attr( trim( 'inline-flex items-center gap-[0.4em] ' . $sdbx_class ) ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
	<?php sdbx_the_icon( 'logo-mark', 'h-[1.3em] w-auto shrink-0 text-copper' ); ?>
	<span class="flex flex-col leading-none">
		<span class="font-extrabold uppercase tracking-[0.14em]"><?php esc_html_e( 'Halvard', 'sdbx-theme' ); ?></span>
		<span class="mt-[0.2em] text-[0.42em] font-semibold uppercase tracking-[0.42em]"><?php esc_html_e( 'Advisory', 'sdbx-theme' ); ?></span>
	</span>
</a>
