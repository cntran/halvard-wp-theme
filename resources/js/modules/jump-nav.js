/**
 * Jump menu with scroll spy: template-parts/flexible/jump-sections.php.
 * Marks the link for the section in view with aria-current="true" and keeps
 * it visible in the horizontal scroller on small screens.
 */
export function initJumpNav() {
    document.querySelectorAll('[data-jump-nav]').forEach((nav) => {
        const links = [...nav.querySelectorAll('a[href^="#"]')]
        const targets = links.map((link) => document.getElementById(link.hash.slice(1))).filter(Boolean)
        if (!targets.length || !('IntersectionObserver' in window)) return

        const setCurrent = (id) => {
            links.forEach((link) => {
                const current = link.hash === `#${id}`
                if (current) {
                    link.setAttribute('aria-current', 'true')
                    const scroller = link.closest('ul')
                    if (scroller && scroller.scrollWidth > scroller.clientWidth) {
                        scroller.scrollTo({ left: link.offsetLeft - 24, behavior: 'smooth' })
                    }
                } else {
                    link.removeAttribute('aria-current')
                }
            })
        }

        const visible = new Map()
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => visible.set(entry.target.id, entry.isIntersecting))
                const first = targets.find((target) => visible.get(target.id))
                if (first) setCurrent(first.id)
            },
            { rootMargin: '-20% 0px -60% 0px' }
        )

        targets.forEach((target) => observer.observe(target))
        setCurrent(targets[0].id)
    })
}
