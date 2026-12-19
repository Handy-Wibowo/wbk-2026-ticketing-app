# Credits & Inspiration

The buyer-facing interface (homepage, event detail, purchase history) was redesigned after module 14 with a custom design system in `resources/css/site.css` and `resources/js/site.js`. The authentication pages (Breeze guest layout) and the admin panel (`resources/css/admin.css`, `resources/js/admin.js`) were then brought onto the same design system.

## Templates referenced

- **Kitfell — Outdoor gear rental website template** by 8B (https://8b.com / https://github.com/8bsite/outdoor-gear-rental-website-template), MIT License. Used as the reference for the visual system and interaction patterns: colour tokens, rounded card/pill shapes, arrow-disc buttons, pill navigation, masked heading rise, photo-window reveal, marquee-free dependency-free motion approach.
- **Loopstack — Closed Beta landing page template** (single-HTML template), used as inspiration for the masked word/letter blur-reveal keyframes and the pulsing status dot.
- **Astro Association / Oriel Studio / Lilac Meadow / Point Bust** (21st.dev templates by Kedhareswer Naidu, MIT) were reviewed for animation and layout ideas only; no code was copied.

## Assets & fonts

- **National Park** and **Golos Text** typefaces via Google Fonts (SIL Open Font License).
- **Logo (`public/assets/images/logo_bengkod.svg`) and seeded event artwork** (`public/images/events/*.jpg`, `public/images/konser.jpeg`) are generated placeholders created for this project.
- No third-party JavaScript libraries were added; all motion is plain CSS + a small vanilla JS module (`resources/js/site.js`) guarded by `prefers-reduced-motion`.
