# Design notes: Halvard Advisory

Halvard Advisory is a fictional brand used for this portfolio theme. The
layouts come from a Figma-to-WordPress build; colours, type, logo and copy were
replaced for the rebrand.

## Colour

Defined only in `tailwind.config.js` (no hex values in templates or CSS).

| Token | Hex | Use | Contrast |
|---|---|---|---|
| `ink` | #231f33 | Text, dark sections, hero panels | White on it 16.0:1 |
| `coral` | #e8576e | Rules, arrows, bullets, logo mark, focus rings, current nav item | 4.6:1 on `ink`, 3.5:1 on white (graphics and large text) |
| `coral-dark` | #b8304a | Coral text on light backgrounds | 5.0–5.9:1 on white and mist tints |
| `mist` | #a9a7b8 | Neutral | — |
| `mist-50`, `mist-20`, `mist-10` | #d6d5df, #ecebf1, #f6f6f9 | Light bands and boxes | `ink` on them 11:1 or more |

## Type

[Manrope](https://github.com/googlefonts/manrope) variable font (SIL OFL),
Latin subset, self-hosted in `assets/fonts/` and preloaded. Fluid sizes from
390px to 1728px: `display`, `hero`, `h2`, `h3`, `lead`, `body`, `label`,
`small`.

## Graphics

- Logo: a ringed "H" monogram (`assets/images/icons/logo-mark.svg`) with a live
  text wordmark (`template-parts/components/logo.php`).
- Arrow links use `arrow-cta.svg`; accordions use `chevron-down.svg`.

## Photography

CC0 photos from the WordPress Photo Directory, and two generated initials
portraits instead of photos of real people: `seed/media/CREDITS.md`.
