/**
 * Moves focus to the contact form's result message after a submission, so
 * screen reader and keyboard users land on it.
 */
export function initFormStatus() {
    const status = document.querySelector('[data-form-status]')
    if (status) status.focus({ preventScroll: false })
}
