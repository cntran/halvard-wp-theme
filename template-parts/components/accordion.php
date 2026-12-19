<?php
/**
 * Accordion item (js/modules/accordion.js). The panel stays in the HTML with
 * hidden="until-found", so find-in-page and search engines see it. Without
 * content the title shows without a toggle.
 *
 * @package SDBX_Theme
 *
 * @var array $args {
 *     @type string $id          Unique id prefix.
 *     @type string $title       Title (plain).
 *     @type string $subtitle    Optional second line.
 *     @type string $content     WYSIWYG HTML.
 *     @type string $heading_tag h2–h4. Default h3.
 *     @type string $title_class Classes for the title text.
 *     @type string $panel_class Classes for the panel.
 * }
 */

$sdbx_id       = $args['id'] ?? wp_unique_id( 'accordion-' );
$sdbx_title    = $args['title'] ?? '';
$sdbx_subtitle = $args['subtitle'] ?? '';
$sdbx_content  = trim( (string) ( $args['content'] ?? '' ) );
$sdbx_tag      = $args['heading_tag'] ?? 'h3';
$sdbx_tag      = in_array( $sdbx_tag, array( 'h2', 'h3', 'h4' ), true ) ? $sdbx_tag : 'h3';
$sdbx_tclass   = $args['title_class'] ?? 'text-lead';
$sdbx_pclass   = $args['panel_class'] ?? '';

$sdbx_text = '<span class="block ' . esc_attr( $sdbx_tclass ) . '">' . esc_html( $sdbx_title ) . '</span>';
if ( '' !== $sdbx_subtitle ) {
	$sdbx_text .= '<span class="mt-2 block text-small">' . esc_html( $sdbx_subtitle ) . '</span>';
}

if ( '' === $sdbx_content ) {
	printf( '<%1$s>%2$s</%1$s>', esc_html( $sdbx_tag ), $sdbx_text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	return;
}
?>
<div class="accordion" data-accordion>
	<<?php echo esc_html( $sdbx_tag ); ?>>
		<button type="button" class="accordion__trigger" id="<?php echo esc_attr( $sdbx_id ); ?>-button" aria-expanded="false" aria-controls="<?php echo esc_attr( $sdbx_id ); ?>-panel" data-accordion-trigger>
			<span><?php echo $sdbx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></span>
			<span class="accordion__icon" aria-hidden="true"></span>
		</button>
	</<?php echo esc_html( $sdbx_tag ); ?>>
	<div class="<?php echo esc_attr( trim( 'wysiwyg ' . $sdbx_pclass ) ); ?>" id="<?php echo esc_attr( $sdbx_id ); ?>-panel" role="region" aria-labelledby="<?php echo esc_attr( $sdbx_id ); ?>-button" data-accordion-panel>
		<?php echo wp_kses_post( $sdbx_content ); ?>
	</div>
</div>
