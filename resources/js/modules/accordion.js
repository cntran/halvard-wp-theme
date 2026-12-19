/**
 * Accordions: template-parts/components/accordion.php.
 *
 * Panels start visible in the HTML (so content works without JS). Here they
 * are closed with hidden="until-found": find-in-page can still reach the
 * text, and the browser's beforematch event opens the panel when it does.
 */
export function initAccordions() {
    document.querySelectorAll('[data-accordion]').forEach((item) => {
        const trigger = item.querySelector('[data-accordion-trigger]')
        const panel = item.querySelector('[data-accordion-panel]')
        if (!trigger || !panel) return

        const supportsUntilFound = 'onbeforematch' in document.body

        const set = (open) => {
            trigger.setAttribute('aria-expanded', String(open))
            if (open) {
                panel.removeAttribute('hidden')
            } else if (supportsUntilFound) {
                panel.setAttribute('hidden', 'until-found')
            } else {
                panel.hidden = true
            }
        }

        set(false)
        trigger.addEventListener('click', () => set(trigger.getAttribute('aria-expanded') !== 'true'))
        panel.addEventListener('beforematch', () => set(true))

        // Open the item a link points at (e.g. /expertise/#section-2-3-panel).
        if (window.location.hash && item.querySelector(window.location.hash.replace(/[^\w#-]/g, ''))) set(true)
    })
}
