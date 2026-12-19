# Content model: Halvard Advisory

Content is created by `seed/site.json`. All pages except the legal pages use
the Flexible Sections template (`page-templates/flexible.php`).

## Pages

| Page | Sections |
|---|---|
| Home (front page) | page_hero (large) · feature_list (ink) · link_tiles · client_marquee · cta_columns |
| Services | page_hero (banner) · accordion_split · cta_banner |
| Our Team | page_hero (split) · two_column_text · people · feature_list (white) · cta_columns |
| Case Studies | page_hero (split) · text_image · accordion_list · cta_columns |
| Clients | page_hero (split) · lead_text · client_groups · cta_columns |
| Careers | page_hero (split) · jump_sections · cta_banner |
| Contact | page_hero (banner) · contact_form |
| Privacy Policy, Terms of Use | Default template: ink banner with the title, then the editor content |

## Menus

- `primary`: Services, Our Team, Case Studies, Clients, Careers, Contact (Home is the logo).
- `footer`: Services, Our Team, Case Studies.
- `footer_secondary`: Clients, Careers, Contact.
- `legal`: Privacy Policy, Terms of Use.

## Site Settings (options page)

- `locations` (textarea, one per line): shown in the footer.
- `contact_email`: where the contact form sends messages (defaults to the admin email).

## Layouts (`group_sdbx_page_sections`)

Every layout also has `anchor` (text).

| Layout | Fields | Notes |
|---|---|---|
| `page_hero` | style (large / banner / split), heading (text, `<em>` allowed; empty = page title), link (link), image (image) | h1. Large: home. Banner: photo with title. Split: ink panel + photo |
| `feature_list` | background (ink / white), heading, intro (textarea), items (repeater: title, text) | Rows with copper rules |
| `link_tiles` | heading, tiles (repeater: title, text, link, image, hover_image) | Hover/focus reveals text + link; always shown on touch |
| `client_marquee` | heading, text (`<em>` allowed), names (repeater: name), link | Moving list with a pause button; static when motion is reduced |
| `cta_columns` | items (repeater: heading, link) | Stone band |
| `cta_banner` | heading, text, link | Stone band, centred |
| `accordion_split` | heading, text, link, image, items (repeater: title, content wysiwyg) | Bulleted content gets copper square bullets |
| `two_column_text` | lead (textarea), text (wysiwyg) | |
| `people` | heading, text (wysiwyg), people (repeater: name, photo, link) | Ink band; cards overlap its bottom edge |
| `text_image` | text (textarea), image | Stone-10 box beside a photo |
| `accordion_list` | items (repeater: title, subtitle, content wysiwyg) | Lines between items; open item gets stone-10 |
| `lead_text` | text (textarea) | Centred lead paragraph |
| `client_groups` | groups (repeater: heading, names textarea, one per line) | Copper-bordered boxes, names in columns |
| `jump_sections` | sections (repeater: title, content wysiwyg) | Sticky jump menu (scroll spy) beside stacked sections. Only sections with content are shown; the menu appears once two have content |
| `contact_form` | heading, text | Fields as designed (Full Name, Subject, Phone Number, Message; all required), one column. Posts to `admin-post.php` (see Integrations) |

Accordions keep their content in the HTML (`hidden="until-found"`), so
it's searchable by browsers and search engines.
