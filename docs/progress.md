# Progress

- Built from Figma, a project brief and a site outline by the `/build-site`
  agent workflow (`docs/build/`).
- Rebranded as Halvard Advisory for a portfolio: new palette, Manrope font,
  logo, CC0 photos, generated portraits and boilerplate copy in `seed/site.json`.
- Checks: `npm test`, ESLint, `composer check` (PHPCS, PHPUnit) and
  `tools/browser/check.mjs` at 375, 1024 and 1440px. The checker reports the
  transparent header over hero photos as low contrast because it compares it with
  the white page behind; on screen it sits on the dark hero.
