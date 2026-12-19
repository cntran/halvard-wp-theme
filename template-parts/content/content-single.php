<?php
/**
 * Full single post.
 *
 * @package SDBX_Theme
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php
	ob_start();
	sdbx_posted_on();
	$sdbx_date = wp_strip_all_tags( (string) ob_get_clean() );
	get_template_part(
		'template-parts/components/page-banner',
		null,
		array(
			'title'   => get_the_title(),
			'eyebrow' => $sdbx_date,
		)
	);
	?>

	<div class="container-site py-section">
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="mb-12 max-w-prose">
				<?php
				echo sdbx_featured_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
					null,
					'sdbx-lg',
					array(
						'sizes'    => '(min-width: 1024px) 960px, 100vw',
						'class'    => 'h-auto w-full',
						'priority' => true,
					)
				);
				?>
			</figure>
		<?php endif; ?>

		<div class="wysiwyg max-w-prose">
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</div>
	</div>
</article>
