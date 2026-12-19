<?php
/**
 * Standard page content from the editor (Default template).
 *
 * @package SDBX_Theme
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php get_template_part( 'template-parts/components/page-banner', null, array( 'title' => get_the_title() ) ); ?>

	<div class="container-site py-section">
		<div class="wysiwyg max-w-prose">
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</div>
	</div>
</article>
