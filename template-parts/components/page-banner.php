<?php
/**
 * Ink title banner for templates without a page hero (default pages,
 * posts, archives, search, 404). Leaves room for the overlay header.
 *
 * @package SDBX_Theme
 *
 * @var array $args {
 *     @type string $title   Heading text (plain).
 *     @type string $eyebrow Optional line above the title.
 *     @type string $after   Optional HTML after the title (already escaped).
 * }
 */

$sdbx_title   = $args['title'] ?? '';
$sdbx_eyebrow = $args['eyebrow'] ?? '';
$sdbx_after   = $args['after'] ?? '';
?>
<header class="bg-ink pb-section pt-[calc(theme(spacing.section)+7rem)] text-white xl:pt-[calc(theme(spacing.section)+9rem)]">
	<div class="container-site">
		<?php if ( $sdbx_eyebrow ) : ?>
			<p class="mb-4 text-label font-bold text-copper"><?php echo esc_html( $sdbx_eyebrow ); ?></p>
		<?php endif; ?>
		<h1 class="max-w-5xl text-hero"><?php echo esc_html( $sdbx_title ); ?></h1>
		<?php echo $sdbx_after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the caller. ?>
	</div>
</header>
