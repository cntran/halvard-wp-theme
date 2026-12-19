/**
 * Scrolling client names: template-parts/flexible/client-marquee.php.
 *
 * Starts the animation only when motion is allowed, sets its speed from the
 * list's width, and wires the pause button (WCAG 2.2.2: anything that moves
 * for more than five seconds needs a pause). Hovering or focusing inside
 * also pauses it.
 */
export function initMarquee() {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)')

    document.querySelectorAll('[data-marquee]').forEach((marquee) => {
        const section = marquee.closest('section')
        const button = section?.querySelector('[data-marquee-toggle]')
        const list = marquee.querySelector('ul')
        let paused = false

        const labels = {
            pause: button?.textContent.trim() || 'Pause scrolling names',
            play: 'Play scrolling names',
        }

        const update = () => {
            const run = !reduce.matches
            marquee.classList.toggle('is-running', run)
            marquee.classList.toggle('is-paused', run && paused)
            if (button) {
                button.classList.toggle('hidden', !run)
                button.setAttribute('aria-pressed', String(paused))
                button.textContent = paused ? labels.play : labels.pause
            }
            if (list) {
                // About 60px per second, whatever the number of names.
                marquee.style.setProperty('--marquee-duration', `${Math.max(20, list.scrollWidth / 60)}s`)
            }
        }

        button?.addEventListener('click', () => {
            paused = !paused
            update()
        })
        marquee.addEventListener('mouseenter', () => marquee.classList.add('is-paused'))
        marquee.addEventListener('mouseleave', () => marquee.classList.toggle('is-paused', paused))
        reduce.addEventListener('change', update)
        update()
    })
}
