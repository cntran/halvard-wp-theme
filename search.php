<?php
/**
 * Search results.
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
			/* translators: %s: search query */
			'title' => sprintf( __( 'Search results for "%s"', 'sdbx-theme' ), get_search_query() ),
		)
	);
	?>
	<div class="container-site py-section">
		<div class="mb-12 max-w-xl"><?php get_search_form(); ?></div>
	<?php if ( have_posts() ) : ?>
		<div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/content' );
			endwhile;
			?>
		</div>
		<?php sdbx_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
	<?php endif; ?>
	</div>
</main>
<?php
get_footer();
