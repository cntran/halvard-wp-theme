# Design notes: Halvard Advisory

Halvard Advisory is a fictional brand used for this portfolio theme. The
layouts come from a Figma-to-WordPress build; colours, type, logo and copy were
replaced for the rebrand.

## Colour

Defined only in `tailwind.config.js` (no hex values in templates or CSS).

| Token | Hex | Use | Contrast |
|---|---|---|---|
| `ink` | #14302b | Text, dark sections, hero panels | White on it 14.1:1 |
| `copper` | #d98a52 | Rules, arrows, bullets and current nav item on `ink` | 5.2:1 on `ink` |
| `copper-dark` | #9c4f1f | Copper text on light backgrounds | 5.0–5.9:1 on white and stone tints |
| `stone` | #a7ac98 | Neutral | — |
| `stone-50`, `stone-20`, `stone-10` | #d3d6cb, #ecede6, #f6f6f2 | Light bands and boxes | `ink` on them 9.6:1 or more |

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
