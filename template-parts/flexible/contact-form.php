<?php
/**
 * Flexible layout: contact form. Ink band with heading and text, then the
 * form on a white card. Handled by inc/contact-form.php.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'] ?? array();
$sdbx_id     = sdbx_section_id( $args );
$sdbx_status = sdbx_contact_form_status();
$sdbx_old    = $sdbx_status['values'];
$sdbx_errors = $sdbx_status['errors'];
$sdbx_inputs = array(
	'name'    => array( __( 'Full Name', 'sdbx-theme' ), 'text', 'name' ),
	'subject' => array( __( 'Subject', 'sdbx-theme' ), 'text', 'off' ),
	'phone'   => array( __( 'Phone Number', 'sdbx-theme' ), 'tel', 'tel' ),
);
?>
<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="bg-ink py-section text-white">
	<div class="container-site grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] lg:gap-[clamp(3rem,6vw,6.5rem)]">
		<div>
			<?php if ( ! empty( $sdbx_fields['heading'] ) ) : ?>
				<h2 class="text-h2 font-bold"><?php echo esc_html( $sdbx_fields['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $sdbx_fields['text'] ) ) : ?>
				<p class="mt-6"><?php echo sdbx_inline( $sdbx_fields['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sdbx_inline(). ?></p>
			<?php endif; ?>
		</div>

		<div class="bg-white p-[clamp(1.5rem,4vw,4.25rem)] text-ink">
			<?php if ( 'sent' === $sdbx_status['state'] ) : ?>
				<div role="status" tabindex="-1" data-form-status>
					<h3 class="text-h3 font-bold"><?php esc_html_e( 'Thank you.', 'sdbx-theme' ); ?></h3>
					<p class="mt-4"><?php esc_html_e( 'Your message has been sent. We will be in touch shortly.', 'sdbx-theme' ); ?></p>
				</div>
			<?php else : ?>
				<?php if ( 'error' === $sdbx_status['state'] ) : ?>
					<div class="mb-8 border-l-4 border-copper-dark pl-4" role="alert" tabindex="-1" data-form-status>
						<p class="font-bold"><?php echo esc_html( $sdbx_status['message'] ); ?></p>
					</div>
				<?php endif; ?>
				<form class="grid grid-cols-1 gap-8" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-contact-form>
					<input type="hidden" name="action" value="sdbx_contact">
					<input type="hidden" name="sdbx_return" value="<?php echo esc_attr( get_permalink() . '#' . $sdbx_id ); ?>">
					<?php wp_nonce_field( 'sdbx_contact', 'sdbx_contact_nonce' ); ?>
					<div class="hidden" aria-hidden="true">
						<label for="<?php echo esc_attr( $sdbx_id ); ?>-website"><?php esc_html_e( 'Leave this empty', 'sdbx-theme' ); ?></label>
						<input type="text" id="<?php echo esc_attr( $sdbx_id ); ?>-website" name="website" tabindex="-1" autocomplete="off">
					</div>

					<div class="grid grid-cols-1 gap-8">
						<?php foreach ( $sdbx_inputs as $sdbx_key => $sdbx_input ) : ?>
							<?php
							$sdbx_field_id = $sdbx_id . '-' . $sdbx_key;
							$sdbx_error    = $sdbx_errors[ $sdbx_key ] ?? '';
							?>
							<div>
								<label class="field__label" for="<?php echo esc_attr( $sdbx_field_id ); ?>"><?php echo esc_html( $sdbx_input[0] ); ?> <span aria-hidden="true">*</span></label>
								<input class="field__input" type="<?php echo esc_attr( $sdbx_input[1] ); ?>" id="<?php echo esc_attr( $sdbx_field_id ); ?>" name="<?php echo esc_attr( $sdbx_key ); ?>" value="<?php echo esc_attr( $sdbx_old[ $sdbx_key ] ?? '' ); ?>" autocomplete="<?php echo esc_attr( $sdbx_input[2] ); ?>" required aria-required="true"<?php echo $sdbx_error ? ' aria-invalid="true" aria-describedby="' . esc_attr( $sdbx_field_id ) . '-error"' : ''; ?>>
								<?php if ( $sdbx_error ) : ?>
									<p class="field__error" id="<?php echo esc_attr( $sdbx_field_id ); ?>-error"><?php echo esc_html( $sdbx_error ); ?></p>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>

					<?php $sdbx_error = $sdbx_errors['message'] ?? ''; ?>
					<div>
						<label class="field__label" for="<?php echo esc_attr( $sdbx_id ); ?>-message"><?php esc_html_e( 'Message', 'sdbx-theme' ); ?> <span aria-hidden="true">*</span></label>
						<textarea class="field__input min-h-[8rem]" id="<?php echo esc_attr( $sdbx_id ); ?>-message" name="message" rows="5" required aria-required="true"<?php echo $sdbx_error ? ' aria-invalid="true" aria-describedby="' . esc_attr( $sdbx_id ) . '-message-error"' : ''; ?>><?php echo esc_textarea( $sdbx_old['message'] ?? '' ); ?></textarea>
						<?php if ( $sdbx_error ) : ?>
							<p class="field__error" id="<?php echo esc_attr( $sdbx_id ); ?>-message-error"><?php echo esc_html( $sdbx_error ); ?></p>
						<?php endif; ?>
					</div>

					<p class="text-small"><?php esc_html_e( '* Required', 'sdbx-theme' ); ?></p>

					<div>
						<button type="submit" class="link-arrow">
							<?php esc_html_e( 'Send', 'sdbx-theme' ); ?>
							<?php sdbx_the_icon( 'arrow-cta', 'link-arrow__icon text-copper-dark' ); ?>
						</button>
					</div>
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>
