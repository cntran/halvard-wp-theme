<?php
/**
 * Site footer: logo, locations (Site Settings) and three menus.
 *
 * @package SDBX_Theme
 */

$sdbx_locations = array_filter( array_map( 'trim', explode( "\n", (string) sdbx_option( 'locations', '' ) ) ) );
$sdbx_menus     = array(
	'footer'           => array( __( 'Footer', 'sdbx-theme' ), 'font-bold' ),
	'footer_secondary' => array( __( 'Footer, more', 'sdbx-theme' ), 'font-bold' ),
	'legal'            => array( __( 'Legal', 'sdbx-theme' ), '' ),
);
?>
<footer class="site-footer mt-auto bg-white py-section-sm text-ink">
	<div class="container-site grid gap-10 sm:grid-cols-2 xl:grid-cols-[minmax(0,1.6fr)_minmax(0,1.6fr)_minmax(0,1.1fr)_minmax(0,1fr)] xl:gap-8">
		<div class="sm:col-span-2 xl:col-span-1">
			<?php get_template_part( 'template-parts/components/logo', null, array( 'class' => 'text-[clamp(1.5rem,1.2rem+0.8vw,2.2rem)]' ) ); ?>
			<?php if ( $sdbx_locations ) : ?>
				<ul class="mt-5 space-y-1 text-body">
					<?php foreach ( $sdbx_locations as $sdbx_location ) : ?>
						<li><?php echo esc_html( $sdbx_location ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php foreach ( $sdbx_menus as $sdbx_location_key => $sdbx_menu ) : ?>
			<?php if ( has_nav_menu( $sdbx_location_key ) ) : ?>
				<nav aria-label="<?php echo esc_attr( $sdbx_menu[0] ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => $sdbx_location_key,
							'container'      => false,
							'menu_class'     => 'footer-menu text-label ' . $sdbx_menu[1],
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
</footer>
