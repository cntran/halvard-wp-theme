<?php
/**
 * Page not found.
 *
 * @package SDBX_Theme
 */

get_header();
?>
<main id="main" class="flex-1">
	<?php
	get_template_part(
		'template-parts/components/page-banner',
		null,
		array(
			'eyebrow' => __( 'Error 404', 'sdbx-theme' ),
			'title'   => __( 'Page not found', 'sdbx-theme' ),
		)
	);
	?>
	<div class="container-site py-section">
		<div class="max-w-prose">
			<p><?php esc_html_e( 'The page you were looking for has moved or no longer exists. Try a search, or head back to the home page.', 'sdbx-theme' ); ?></p>
			<div class="mt-8"><?php get_search_form(); ?></div>
			<p class="mt-8">
				<a class="link-arrow" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to home', 'sdbx-theme' ); ?>
					<?php sdbx_the_icon( 'arrow-cta', 'link-arrow__icon' ); ?>
				</a>
			</p>
		</div>
	</div>
</main>
<?php
get_footer();
