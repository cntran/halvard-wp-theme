<?php
/**
 * Fallback template: blog index and anything without a more specific template.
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
		array( 'title' => is_home() && ! is_front_page() ? single_post_title( '', false ) : get_bloginfo( 'name' ) )
	);
	?>
	<div class="container-site py-section">
	<?php if ( have_posts() ) : ?>
		<div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/content', get_post_type() );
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
