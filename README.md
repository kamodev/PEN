# Preparedness Education Network — WordPress Theme

A classic WordPress theme for **preparednesseducation.network**. It is built around training classes and preparedness education, with a rugged olive, gunmetal and blaze-orange look.

## Features

| Feature | Where it lives |
| --- | --- |
| Dismissible announcement bar | Customize → PEN Theme Options → Announcement Bar |
| Spotlight strip below the header (one featured offer with a link) | Customize → Spotlight Strip |
| Editable header navigation, footer "Explore" column, footer legal links and header button | Appearance → Theme Settings → Menus |
| One "Find a Class" page for every Find a Class link (auto-detects an Amelia schedule page) | Theme Settings → Menus |
| Show / hide switches for every header, homepage and footer element | Appearance → Theme Settings → Display |
| Homepage sections: gift cards, why train with us, meet your instructor, podcast, private training, closing call to action | Customize → Home: … |
| Footer contact column (email, phone, address) | Customize → Footer |
| Sticky dark header with CTA button, search, mobile off-canvas menu | `header.php`, Customize → Header |
| Cart and account icons (when WooCommerce is active) | `inc/woocommerce/template-functions.php` |
| Full-bleed hero with two CTAs | Customize → Home: Hero |
| Stats / trust strip | Customize → Home: Stats Strip |
| Training-track tiles (icon, image, link) | Customize → Home: Training Tracks |
| **Class schedule** with date blocks, price, skill level, seats-left badges, sold-out state and register buttons | *Classes* post type, `/classes/` |
| Track filters and a past-classes view | `/classes/`, `/track/<slug>/`, `/classes/?when=past` |
| Class detail page with a sticky booking box, prerequisites, what-to-bring checklist and instructors | `single-pen_course.php` |
| Instructor directory and bios, each listing that instructor's upcoming classes | *Instructors* post type, `/instructors/` |
| Star-rated testimonials | *Testimonials* post type |
| Mission split section with checklist | Customize → Home: Mission |
| Resource library (blog) cards | Posts |
| Featured gear grid | WooCommerce (optional), `inc/woocommerce/template-parts/home-shop.php` |
| Newsletter / lead-magnet band (Mailchimp, ConvertKit, etc.) | Customize → Newsletter |
| Footer with about text, social icons, three widget columns, disclaimer and legal menu | Customize → Footer / Social Links, Widgets |
| Site colors (13 colors, presets, contrast checks, live preview) | Appearance → Theme Settings → Colors, or Customize → PEN Theme Options → Colors |
| Sidebars for posts, pages and archives (on/off, left/right, per-post override) | Appearance → Theme Settings → Layout & Sidebars |
| Multisite network defaults and locks | Network Admin → Themes → PEN Theme Defaults |
| WooCommerce, FunnelKit, Elementor, Amelia and MailPoet integrations | Appearance → Theme Settings → Integrations |
| Distraction-free (logo-only) header and footer on checkout and funnel steps | Theme Settings → Integrations |

## Stylesheets

`style.css` holds only the theme header. The styles are split by area in `assets/css/` and load in this order: `tokens`, `base`, `buttons`, `header`, `hero`, `cards`, `schedule`, `sections`, `content`, `footer`, `wordpress`. More load only when their plugin is active: `woocommerce`, `elementor`, `amelia` and `mailpoet` (Amelia's and MailPoet's only while their theme matching is on). Admin screen styles are in `assets/css/admin/`. Colors from Theme Settings are printed as CSS custom properties after `tokens.css`, so they override its defaults. To add or reorder parts, filter `pen_style_parts`.

## Theme Settings

**Appearance → Theme Settings** has five tabs.

- **Layout & Sidebars** controls posts, pages, and the blog/archives/search separately. For each one, choose whether a sidebar shows and whether it sits on the left or right. Posts and archives use the *Post & Blog Sidebar* widget area. Pages use the *Page Sidebar* widget area. A sidebar only appears when its widget area has widgets. Each post and page also has a **Sidebar** box on its edit screen (Theme default / Show / No sidebar). The front page, classes, instructors, WooCommerce pages and the *Full Width* template keep their own layouts.
- **Colors** sets 13 site colors: accent, accent hover, text on accent, secondary, muted accent, header and footer, dark panels, page background, cards, alternate sections, text, secondary text and borders. It includes four presets, a live preview and readability (contrast) checks. A blank color uses the default. The same colors can be edited in the Customizer with live preview.
- **Menus** edits the header navigation, the footer "Explore" column and the footer legal links (show/hide, label, link, new tab, order), the header button, and the Find a Class page. See *Menus and Find a Class* below.
- **Display** has a show/hide switch for every element, grouped into Header, Homepage and Footer. Content for each element is edited in the Customizer.
- **Integrations** shows whether WooCommerce, FunnelKit, Elementor and Amelia are active (with install and activate links) and holds their settings. See *Plugin integrations* below.

Settings are stored in the `pen_settings` option. Read a value with `pen_setting( 'color_accent' )`.

## Menus and Find a Class

**Theme Settings → Menus** manages four things:

- **Find a Class page.** Every "Find a Class" link goes here: the header button, menu items, the hero, the training-track tiles, the announcement bar, the closing call to action, and any link set to the `find-a-class` keyword. *Automatic* finds the published page that shows your Amelia schedule (an Amelia events, catalog or booking shortcode) and falls back to the theme's own class list. Or pick any page.
- **Header button.** Label and link. Leave the label empty for no button.
- **Header navigation, footer "Explore" column and footer legal links.** Each one is a list with show/hide, label, link, open-in-new-tab and up/down/remove controls, or it can use a WordPress menu from Appearance → Menus instead. *Automatic* uses a WordPress menu when one is assigned to that location. In WordPress menus too, links to the theme's class list (or to `#find-a-class`) go to the Find a Class page.
- **Link keywords.** Any link box (menus, buttons, Customizer links) accepts a keyword that follows the site: `find-a-class`, `home`, `classes`, `past-classes`, `instructors`, `blog`, `shop`, `cart`, `account`, `privacy`, `terms`, `refunds`. A menu item whose keyword doesn't apply on the site (for example `shop` without WooCommerce) is hidden.

Menus are stored in the `pen_menus` option; read the Find a Class URL with `pen_find_class_url()`.

## Display switches

**Theme Settings → Display** turns elements on or off:

| Area | Switches |
| --- | --- |
| Header | announcement bar, spotlight strip, navigation menu, search icon, account icon, cart icon, header button |
| Homepage | hero banner, hero second button, hero gift card button, hero photo card, stats strip, training tracks, upcoming classes, gift cards, why train with us, mission, meet your instructor, instructor grid, podcast, private training, testimonials, featured gear, latest resources, newsletter, closing call to action |
| Footer | about text, social icons, Explore column, Contact column, Stay Ready column, disclaimer, legal links, back-to-top button |

Some sections also stay hidden until they have content: the hero photo card (needs a photo), the podcast section (needs a link) and the "Leave a review" link (needs a URL). The switches replace the older Customizer checkboxes, which still apply until the Display tab is saved.

## Plugin integrations

Each integration is optional. Its code only runs while its plugin is active.

### WooCommerce (`inc/woocommerce/`)

- **Update-safe.** The theme ships no WooCommerce template overrides (there is no `/woocommerce/` folder). Shop, product, cart, checkout and account pages are styled with WooCommerce's hooks and CSS only. WooCommerce updates can't leave the theme with outdated templates, and the Integrations tab confirms this on your site. Keep it that way: make layout changes with hooks in a child theme rather than copying WooCommerce templates.
- **Product image sizes and grid.** The default image widths and grid are declared in `setup.php`. They stay editable under Customize → WooCommerce.
- **Styling.** Shop grid, product pages, notices, forms, cart, checkout (classic and block-based) and My Account follow the theme colors, fonts and knife-edge buttons (`assets/css/woocommerce.css`).
- **Header icons.** Account and cart icons sit in the header, with a live cart count.
- **Homepage gear section.** A featured gear grid appears on the front page.
- **Affiliate products.** External/affiliate products never load a product page on this site. In shop grids, related products and the homepage gear grid, the image, title and button link straight to the partner store in a new tab, marked `rel="nofollow sponsored"`. Visiting the product page redirects to the partner store, while logged-in editors can still open it. Affiliate products are also left out of WordPress's XML sitemap.
- **Distraction-free checkout.** Checkout uses a logo-only header with a "Secure checkout" label and a minimal footer (Integrations → Checkout page header).

| File | Purpose |
| --- | --- |
| `woocommerce.php` | Loader; loads the rest only when WooCommerce is active |
| `external-products.php` | Affiliate (external) products: link straight to the partner store, no product page |
| `setup.php` | Theme support, image sizes, stylesheet, body class |
| `hooks.php` | Content wrappers, breadcrumbs, related products and upsells, checkout header, template-override check |
| `template-functions.php` | Header icons, cart count, front-page gear section |
| `template-parts/home-shop.php` | Front-page gear grid (uses WooCommerce's `[products]` shortcode) |
| `funnelkit.php` | FunnelKit funnel steps (loads even without WooCommerce) |

### FunnelKit (`inc/woocommerce/funnelkit.php`)

FunnelKit funnel steps are sales, opt-in, checkout, one-click upsell and thank-you pages. On them the theme shows only the step's own content:

- no page banner, sidebar, navigation, announcement bar or breadcrumbs,
- a logo-only header and minimal footer (Integrations → Funnel step header can switch to the full header),
- for a completely blank page, choose FunnelKit's *Canvas* template on the step.

FunnelKit's checkout designs keep their own form styles. The step post types are listed in `pen_funnel_post_types()` and can be changed with the `pen_funnel_post_types` filter.

### Elementor (`inc/integrations/elementor.php`)

- **Default editor.** "Add New" for pages, posts, classes and instructors opens Elementor. "Add New (Block Editor)" stays in each menu. Switch the default back under Integrations.
- **Full-width layouts.** Pages built with Elementor run full width under the theme header, with no banner, container or sidebar.
- **Elementor Pro.** The Theme Builder can replace the header and footer, since all core locations are registered.
- **Global kit.** Elementor's global colors and fonts follow Theme Settings: Primary = Header & footer, Secondary = Secondary, Text = Text, Accent = Accent, with Oswald and Inter fonts and a 1240px content width. The rest of the theme palette is added as "PEN" custom colors. Any custom colors you add in Elementor are kept. Turn this off under Integrations to manage Elementor's globals yourself.
- **Buttons.** Elementor buttons get the knife-edge shape (`assets/css/elementor.css`). Per-widget settings still win.

### Amelia (`inc/integrations/amelia.php`)

- **Class booking.** In a class's details, set **Amelia event ID**. The class page then shows Amelia's event booking form under "Reserve Your Seat", and every Register button for that class jumps to it.
- **Private sessions.** In an instructor's details, set **Amelia employee ID** (and optionally **Amelia service ID**). Their page then shows a "Book a Private Session" form.
- **Matching style.** Booking forms use the theme colors and fonts (`assets/css/amelia.css`). The Integrations tab also lists the matching values to enter in Amelia → Customize, for Amelia screens the theme styles don't reach, such as emails and the customer panel.
- **Shortcodes.** The newer Amelia 2.x shortcodes are used when available (`ameliaeventslistbooking`, `ameliastepbooking`), with fallbacks to the older ones (`ameliaevents`, `ameliabooking`).
- **Payments.** Amelia can take payment through WooCommerce, which sends bookings through the WooCommerce checkout (and FunnelKit's, if you use it).

### MailPoet (`inc/integrations/mailpoet.php`)

The homepage newsletter band ("Get the Free Family Preparedness Checklist") sends sign-ups to MailPoet. Choose one of two options under **Theme Settings → Integrations → MailPoet**:

- **MailPoet list:** the theme's own email form adds each sign-up to the chosen list through MailPoet's API.
  - MailPoet's sign-up confirmation (double opt-in) and welcome emails apply as usual.
  - After signing up, visitors see a matching message: "check your inbox to confirm", or "you're on the list" when confirmation is off.
  - People already subscribed are simply added to the list.
- **MailPoet form:** a form built in MailPoet → Forms replaces the theme's form. Use this for extra fields such as a first name. It overrides the list.

With neither chosen, the band uses the Customizer's **Form action URL** (for Mailchimp, ConvertKit and similar).

**Spam protection:** the theme form skips MailPoet's own CAPTCHA, so it has its own protection:

- a hidden honeypot field that bots fill in and people don't,
- a limit of 5 sign-ups per IP address every 10 minutes (change it with the `pen_mailpoet_rate_limit` filter; sites behind a proxy that hides visitor IPs share one limit).

**If a confirmation email fails to send,** the visitor is still signed up and sees the success message, and the failure is written to the PHP error log. Check MailPoet → Settings → Send With if that happens.

**Form style:** with the default style setting, MailPoet forms anywhere on the site use the theme's fields, fonts and knife-edge button (`assets/css/mailpoet.css`). This overrides the colors set in MailPoet's form editor. Turn it off to keep MailPoet's own styles. MailPoet sets rounded corners on some template fields in a way a theme can't override.

### Hooks for developers

| Hook | Use |
| --- | --- |
| `pen_bare_content` (filter) | Render a singular view without banner, container or sidebar |
| `pen_minimal_header` (filter) | Use the logo-only header and minimal footer |
| `pen_sidebar_context` (filter) | Change or remove the sidebar for a view |
| `pen_header_actions` (action) | Add icons to the header |
| `pen_front_page_sections` (filter), `pen_home_section_{name}` (action) | Add or render front-page sections |
| `pen_course_data` (filter) | Change class details, such as the Register link |
| `pen_course_after_content`, `pen_instructor_after_content` (actions) | Add sections to class and instructor pages |
| `pen_meta_fields` (filter) | Add fields to the Class, Instructor and Testimonial boxes |
| `pen_style_parts` (filter) | Add or reorder stylesheet parts |
| `pen_funnel_post_types`, `pen_amelia_shortcodes` (filters) | Adjust the FunnelKit and Amelia integrations |
| `pen_newsletter_form_html` (filter) | Replace the newsletter band's form |
| `pen_link_keywords`, `pen_keyword_url`, `pen_find_class_url`, `pen_schedule_shortcodes` (filters) | Add link keywords, change where they point, or how the Find a Class page is found |
| `pen_display_groups` (filter) | Add or remove show/hide switches |
| `pen_setting_defaults` (filter) | Change the theme's default settings. Read once per page load, so add it from a plugin or child theme's `functions.php` |
| `pen_mailpoet_rate_limit` (filter) | Sign-ups allowed per IP address every 10 minutes (default 5; 0 turns the limit off) |

## Multisite

The theme works on a WordPress multisite network. Settings are per site, and each site's content, widgets and settings stay separate.

- A super admin can set network defaults under **Network Admin → Themes → PEN Theme Defaults**. Every site that leaves a setting on *Default* (or a color blank) uses the network value, including sites created later.
- **Lock colors** and **Lock layout** force every site to use the network values. Site admins then see those settings as read-only.
- Values resolve as: site setting → network default → theme default.
- Network-enable the theme under **Network Admin → Themes**. The network page appears in Network Admin when the main site uses this theme, because Network Admin loads the main site's theme.

## Class fields

Each class has these fields: start date, end date, time, duration, location, price, capacity, seats left, skill level, registration URL, what to bring, prerequisites and instructors, plus an Amelia event ID when Amelia is active. Point **Registration URL** at a WooCommerce product, a booking tool or a form. If you leave it empty, the Register button links to the class page. When seats left is set to `0`, the class shows as sold out.

## Install

1. Zip this folder (without `bin/` if you like) and upload it under **Appearance → Themes → Add New → Upload**, or copy it to `wp-content/themes/preparedness-network`.
2. Activate it, then go to **Settings → Permalinks** and click Save.
3. Set a static front page under **Settings → Reading**. The front-page template renders every section automatically.
4. Assign a menu to **Primary Menu**.

## Release zip

```bash
bin/build-release.sh    # → dist/preparedness-network-<version>.zip (+ .sha256)
```

This builds the zip you upload under **Appearance → Themes → Add New → Upload** (or **Network Admin → Themes → Add New** on multisite). It packages the committed files with `git archive` into a `preparedness-network/` folder, and leaves out `bin/`, `tests/`, `README.md`, the development tool files and Git files (see `.gitattributes`). The build stops if:

- the `Version:` in `style.css` doesn't match `PEN_VERSION` in `functions.php`,
- any PHP file fails `php -l`,
- a WooCommerce template override folder exists, or
- there are uncommitted changes (`--allow-dirty` builds from the last commit anyway).

To release a new version, bump both version numbers, commit, then run the script.

## Local test server

```bash
bin/test-server.sh              # http://localhost:8080  (admin / admin)
MULTISITE=1 bin/test-server.sh  # multisite network with a second site at /second/
WITH_WOOCOMMERCE=1 bin/test-server.sh  # also install WooCommerce with demo products
```

This script installs WordPress 7.1 with SQLite next to the repo (`../pen-test-site`), links the theme, loads demo content from `bin/seed-demo.php` and starts PHP's built-in server. You need `php` with `pdo_sqlite`, `git` and `curl`. With `MULTISITE=1`, the script sets up a subdirectory network with a second site at `/second/`. The network gets its own folder, `../pen-test-network`. `WITH_WOOCOMMERCE=1` downloads WooCommerce from its GitHub releases. WooCommerce doesn't officially support SQLite, so its background tasks may log database errors on this test server; a real site on MySQL won't have them. MailPoet doesn't run on SQLite at all, so test it on a MySQL/MariaDB site.

## Development checks

```bash
composer install && npm install   # once: PHPCS, ESLint, Stylelint, Playwright
bin/check.sh                      # all static checks
npm run test:smoke                # browser test; needs the test server running
```

`bin/check.sh` runs:

- **PHP syntax** (`php -l`) on every PHP file.
- **PHPCS** with the WordPress Coding Standards and PHP 7.4+ compatibility (`phpcs.xml.dist`). `composer fix:php` applies the automatic fixes. Review what it changes before committing.
- **ESLint** with WordPress's rules and Prettier formatting (`eslint.config.mjs`). `npx eslint --fix assets/js` formats the scripts.
- **Stylelint** with WordPress's rules (`.stylelintrc.json`). Compact one-line rules and BEM class names (`pen-hero__card--wide`) are allowed. Class names that come from WooCommerce, MailPoet, Amelia and Elementor are exempt.

`npm run test:smoke` (`tests/smoke.mjs`) opens the local test site in a headless browser and checks:

- **Pages:** each page loads without PHP warnings or script errors, and nothing scrolls sideways on a phone.
- **Links:** every Find a Class link goes to the same place.
- **Header and page controls:** the mobile menu, search panel, announcement bar and back-to-top button work by keyboard.
- **WooCommerce:** affiliate products link straight to the partner store.
- **Theme Settings:** the screens load, and the menu editor works.

The test saves the Menus tab once and then restores it. Set `PEN_URL`, `PEN_USER`, `PEN_PASS` or `PEN_CHROME` to test another site or browser. Run `npx playwright install chromium` once if Playwright has no browser yet.
