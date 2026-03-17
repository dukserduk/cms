# WordPress Business Landing Theme

This workspace contains a free self-hosted WordPress theme starter named **Business Landing**.

## Included

- WordPress theme at `wp-content/themes/business-landing`
- Landing-page homepage template with reusable sections for hero, trust, services, about, process, pricing, testimonials, FAQ, and CTA
- Basic templates for posts, pages, archives, and 404
- Responsive CSS and lightweight JavaScript
- SVG screenshot placeholder to replace with a real `screenshot.png` later

## Theme structure

- `style.css` — theme header metadata
- `functions.php` — theme setup, menus, assets
- `front-page.php` — landing page homepage
- `template-parts/sections/*` — reusable homepage sections
- `assets/css/theme.css` — theme styling
- `assets/js/theme.js` — mobile menu behavior

## How to use

1. Install WordPress locally or on hosting.
2. Copy `wp-content/themes/business-landing` into your WordPress site's `wp-content/themes/` directory.
3. In WordPress admin, go to **Appearance → Themes** and activate **Business Landing**.
4. Go to **Settings → Reading** and set a static homepage if you want the landing page as the front page.
5. Edit the homepage copy in the template parts, or create a child theme before deeper customization.
6. Replace `screenshot.svg` with a real `screenshot.png` for WordPress theme previews.

## Customization notes

- Update placeholder contact info in `footer.php`.
- Assign menus to the `Primary Menu` and `Footer Menu` locations.
- Replace default section copy, testimonials, service cards, FAQ items, and pricing blocks with your brand content.
- Add images to `assets/images/` as needed.

## Notes

This is a starter template, not a full WordPress installation. It is intended to be dropped into an existing WordPress site.
