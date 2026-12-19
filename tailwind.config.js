/** @type {import('tailwindcss').Config} */

/*
 * Halvard Advisory design tokens (fictional brand; see docs/design-notes.md).
 *
 * Every colour used by the theme is defined here, and only here: templates
 * and CSS use the token names, never hex values. `colors` replaces Tailwind's
 * default palette, so only these tokens exist.
 *
 * Sizes are fluid: they scale linearly from a 390px phone up to a 1728px
 * desktop, and stop there.
 */
const MIN_VW = 390
const MAX_VW = 1728
const rem = (px) => `${+(px / 16).toFixed(4)}rem`
const fluid = (minPx, maxPx) => {
    const slope = (maxPx - minPx) / (MAX_VW - MIN_VW)
    const intercept = minPx - slope * MIN_VW
    return `clamp(${rem(minPx)}, ${rem(intercept)} + ${+(slope * 100).toFixed(4)}vw, ${rem(maxPx)})`
}

module.exports = {
    // Only scan theme source. Never add a pattern that can reach
    // node_modules or vendor (e.g. './**/*.php'): it makes builds slow.
    content: [
        './*.php',
        './inc/**/*.php',
        './page-templates/**/*.php',
        './template-parts/**/*.php',
        './resources/js/**/*.js',
    ],
    // Classes built dynamically in PHP (e.g. 'bg-' . $color) never appear
    // whole in the source, so Tailwind can't find them. List them here.
    safelist: [],
    theme: {
        colors: {
            transparent: 'transparent',
            current: 'currentColor',
            white: '#ffffff',
            black: '#000000',
            // Text, dark sections, hero panels (deep charcoal violet).
            ink: '#231f33',
            // Accents on dark backgrounds: current nav item, rules, arrows, bullets.
            coral: {
                DEFAULT: '#e8576e',
                // Coral text on light backgrounds (#e8576e on white is 3.5:1, fine for large text and graphics; this is 5.9:1).
                dark: '#b8304a',
            },
            // Cool grey-lilac neutral and its tints, for light bands and boxes.
            mist: {
                DEFAULT: '#a9a7b8',
                50: '#d6d5df',
                20: '#ecebf1',
                10: '#f6f6f9',
            },
        },
        fontFamily: {
            // Manrope (SIL Open Font License), self-hosted from assets/fonts.
            sans: ['Manrope', '"Helvetica Neue"', 'Arial', 'sans-serif'],
        },
        screens: {
            sm: '640px',
            md: '768px',
            lg: '1024px',
            xl: '1280px',
            '2xl': '1536px',
        },
        extend: {
            fontSize: {
                display: [fluid(48, 100), { lineHeight: '1', letterSpacing: '0' }],
                hero: [fluid(44, 86), { lineHeight: '1.16', letterSpacing: '0' }],
                h2: [fluid(30, 48), { lineHeight: '1.25', letterSpacing: '0.05em' }],
                h3: [fluid(24, 36), { lineHeight: '1.25', letterSpacing: '0.05em' }],
                lead: [fluid(22, 36), { lineHeight: '1.33', letterSpacing: '0.02em' }],
                body: [fluid(18, 24), { lineHeight: '1.5', letterSpacing: '0.05em' }],
                label: [fluid(18, 24), { lineHeight: '1.25', letterSpacing: '0.05em' }],
                small: [fluid(16, 18), { lineHeight: '1.33', letterSpacing: '0.02em' }],
            },
            spacing: {
                gutter: fluid(24, 90),
                section: fluid(64, 120),
                'section-sm': fluid(48, 80),
            },
            maxWidth: {
                site: '97.0625rem', // 1553px: the content width in the 1728 frame.
                prose: '60rem',
            },
            borderWidth: {
                3: '3px',
            },
        },
    },
    plugins: [],
}
