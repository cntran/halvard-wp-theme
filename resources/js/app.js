/**
 * Front-end entry point. Bundled to assets/dist/js/app.js by esbuild
 * (scripts/build.mjs). Loaded with `defer`, so the DOM is ready.
 *
 * Each module exports an init function that does nothing when its markup
 * isn't on the page. Add new modules in ./modules and call them here.
 */
import { initNav } from './modules/nav.js'
import { initReveal } from './modules/reveal.js'
import { initAccordions } from './modules/accordion.js'
import { initMarquee } from './modules/marquee.js'
import { initJumpNav } from './modules/jump-nav.js'
import { initFormStatus } from './modules/form-status.js'

document.documentElement.classList.add('js')

initNav()
initReveal()
initAccordions()
initMarquee()
initJumpNav()
initFormStatus()
