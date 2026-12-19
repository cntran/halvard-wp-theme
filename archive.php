<?php
/**
 * Archive template: categories, tags, dates, authors, post type archives.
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
			'title' => wp_strip_all_tags( get_the_archive_title() ),
			'after' => wp_kses_post( get_the_archive_description() ? '<div class="wysiwyg mt-6 max-w-prose">' . get_the_archive_description() . '</div>' : '' ),
		)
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
