<?php
/**
 * Site header: logo and primary navigation, over the page's dark hero.
 *
 * Every template starts with a dark hero (flexible page_hero or the
 * page-banner component), so the header is always transparent and white.
 * Inline navigation from xl (1280px); below that the menu button opens a
 * ink panel. Menu and submenu toggles: resources/js/modules/nav.js.
 *
 * @package SDBX_Theme
 */

?>
<header class="site-header absolute inset-x-0 top-0 z-40 text-white">
	<div class="container-site">
		<div class="flex items-center justify-between gap-8 border-b-2 border-copper py-5 xl:py-8">
			<?php get_template_part( 'template-parts/components/logo', null, array( 'class' => 'text-[clamp(1.5rem,1.2rem+0.8vw,2.2rem)]' ) ); ?>

			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<button
					type="button"
					class="nav-toggle xl:hidden"
					aria-controls="site-nav"
					aria-expanded="false"
					data-nav-toggle
				>
					<span class="sr-only"><?php esc_html_e( 'Menu', 'sdbx-theme' ); ?></span>
					<span class="nav-toggle__bar" aria-hidden="true"></span>
				</button>

				<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'sdbx-theme' ); ?>" data-nav data-nav-desktop="(min-width: 1280px)">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'site-nav__menu',
							'depth'          => 2,
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
</header>
