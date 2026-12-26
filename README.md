# Halvard Advisory — WordPress theme

A portfolio demo: a custom WordPress theme for **Halvard Advisory**, a fictional
independent financial advisory firm. The company, people, clients and copy are
invented; the photos are CC0 and the portraits are generated placeholders.

**Live demo:** [https://cntran.github.io/halvard-wp-theme/](https://cntran.github.io/halvard-wp-theme/)

![Halvard homepage on desktop](docs/screenshots/home-desktop.jpg)

<img src="docs/screenshots/home-mobile.jpg" alt="Halvard homepage on a phone" width="300">

## What it shows

- **My Figma-to-WordPress build pipeline.** I designed a build process for AI
  coding agents ([`docs/build/`](docs/build/README.md) and the skills in
  `.claude/`): from Figma frames, a project brief and a site outline it produces
  a theme, and the lint, unit, layout and accessibility checks below must pass
  before a build counts as done. The original site was built with it in Claude
  Code; this repo is a rebrand of that build with new colours, type, logo and copy.
- **ACF Pro flexible content.** Fifteen page sections, including a three-style
  page hero, feature lists, link tiles, a scrolling client marquee, accordions,
  people cards, client groups, sticky jump sections and a contact form. Field
  groups live in `acf-json/` and need no setup in the admin.
- **Contact form without a plugin.** Nonce, honeypot, validation with accessible
  error messages, and `wp_mail` delivery (`inc/contact-form.php`).
- **Tailwind CSS 3, no hard-coded colours.** Every colour, size and spacing value
  is a token in `tailwind.config.js`; fluid type scales from 390px to 1728px.
- **Vanilla JS, no jQuery.** Mobile navigation, accordions that open for
  find-in-page, a pausable marquee and a scroll-spy jump menu
  (`resources/js/modules/`).
- **Accessibility.** Keyboard support, visible focus, reduced-motion support,
  logical heading order, 24px minimum targets and WCAG AA colour contrast.
- **Seeded content.** `seed/site.json` recreates every page, menu and image on
  an empty site.
- **Quality checks.** PHPCS (WordPress standards), PHPUnit, ESLint, Node tests
  and a headless Chrome page checker (`tools/browser/`, no dependencies) for overflow, headings, alt text and contrast.

## Run it locally

Requirements: [Local](https://localwp.com/) (or any WordPress 6.4+ site on PHP 8.1+),
ACF Pro, Node 20+.

1. Create a site in Local and clone this repo into `wp-content/themes/halvard`.
2. Install and activate ACF Pro, then activate the theme.
3. Build the assets and add the demo content:

   ```bash
   npm ci
   npm run build
   tools/wp eval-file tools/seed/apply.php seed/site.json
   tools/wp eval-file tools/seed/apply.php seed/site.json   # second run links pages created by the first
   ```

`npm run dev` rebuilds on change. `npm test` and `composer check` run the checks.
See [`docs/`](docs/README.md) for architecture, fields and conventions.

## Static demo

A static HTML copy of the seeded site is published with GitHub Pages at
**[https://cntran.github.io/halvard-wp-theme/](https://cntran.github.io/halvard-wp-theme/)** (from the `gh-pages` branch). Forms there are demos and
don't send anything. To rebuild it:

```sh
node tools/static-export.mjs http://halvard.local https://cntran.github.io/halvard-wp-theme/
```

That writes `.build/static/`, which is what goes on the `gh-pages` branch.

## Credits

- Photos: [WordPress Photo Directory](https://wordpress.org/photos/) (CC0), listed
  in [`seed/media/CREDITS.md`](seed/media/CREDITS.md).
- Font: [Manrope](https://github.com/googlefonts/manrope), SIL Open Font License
  (`assets/fonts/OFL.txt`).
- Theme code: GPL-2.0-or-later. Built by [SDBX Studio](https://sdbxstudio.com/).
