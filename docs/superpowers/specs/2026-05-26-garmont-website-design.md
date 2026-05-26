# Garmont Event Decoration — Website Design Spec

**Date:** 2026-05-26
**Project:** Garmont Event Decoration website
**Repository:** https://github.com/PDAC95/garmont
**Base template:** Fasty v1.3 (Hero Slider variant)
**Hosting:** Hostinger (PHP enabled)

---

## 1. Business Context

- **Company:** Garmont — Event Decoration
- **Market:** Kitchener, Ontario, Canada
- **Service area:** Kitchener-Waterloo region
- **Language:** English only
- **Phone / Text:** +1 (437) 225-0529
- **Email:** hello@garmontdecoration.com

Garmont designs and installs decorations for parties and special events: birthdays, baby showers and reveals, weddings and anniversaries, and themed parties (neon, glow, retro, holidays). Specialties include balloon arches and garlands, neon signs, floral accents, and custom backdrops.

---

## 2. Goal

Build a single-page marketing website that:
1. Presents Garmont's brand and services with strong visual impact
2. Lets potential clients request quotes via web form, phone call, or text message
3. Showcases past work through a photo portfolio (PhotoSwipe lightbox)
4. Is fully responsive (mobile, tablet, desktop)
5. Deploys to Hostinger with a working PHP contact form
6. Leaves the structure clean so future edits (text, logo, photos) are obvious

---

## 3. Approach

**Selected approach: Transformation with cleanup (Option B from brainstorming)**

Start from `Fasty-v1-3-Template/index-HERO-SLIDER.html` and:
- Copy the working template into a new `garmont-site/` folder
- Strip out unused features (countdown, newsletter, unused page variants)
- Replace all placeholder copy with real Garmont content in English
- Restructure assets folder with clear, semantic filenames
- Add visible HTML comments marking replaceable sections (logo, photos, copy)
- Keep the dark elegant aesthetic, layered with a champagne-gold accent

Rejected alternatives:
- **Minimal transformation:** Leaves orphan files and confuses future editors
- **Rewrite from scratch in a modern framework:** Breaks the user's explicit ask to keep the existing structure and only swap text/logos/photos

---

## 4. File Structure

```
c:\dev\garmont\
├── Fasty-v1-3-Template/          ← preserved as-is (reference)
├── Fasty-v1-3-Documentation/     ← preserved as-is
├── docs/superpowers/specs/       ← this design doc
└── garmont-site/                 ← NEW: the Garmont website
    ├── index.html                ← single-page site (from Hero Slider variant)
    ├── contact.php               ← form handler (PHP + SMTP for Hostinger)
    ├── css/
    │   ├── plugins.css           ← unchanged
    │   └── style.css             ← brand color overrides appended at end
    ├── js/                       ← unchanged
    ├── fonts/                    ← unchanged
    ├── photoswipe/               ← unchanged (gallery lightbox)
    └── img/
        ├── background/           ← hero slider + section background photos
        │   ├── hero-1-birthday.jpg
        │   ├── hero-2-babyshower.jpg
        │   ├── hero-3-wedding.jpg
        │   ├── hero-4-themed.jpg
        │   ├── about.jpg
        │   ├── services.jpg
        │   ├── portfolio.jpg
        │   └── contact.jpg
        ├── portfolio/            ← gallery photos
        │   ├── work-01.jpg ... work-08.jpg
        │   └── thumbs/
        └── logo/
            └── garmont-logo.png

Files DELETED from copy (not from original template):
- All index-*.html variants except Hero Slider
- subscribe.php
- mailchimp/ directory
```

---

## 5. Page Sections (top to bottom)

### 5.1 Hero (split-screen)
- **Left side (dark):**
  - Garmont logo (top-left)
  - Social icons: Instagram + Facebook only
  - H1 title: "Garmont"
  - Tagline below: "Event Decoration · Kitchener, ON"
  - CTA button: "Request a Quote" → scrolls to Contact section
- **Right side:**
  - 4-slide auto-rotating hero with dark overlay (60% opacity)
    - Slide 1 — Category: "Birthdays" / Title: "Where every celebration begins"
    - Slide 2 — Category: "Baby Showers & Reveals" / Title: "Sweet moments, beautifully staged"
    - Slide 3 — Category: "Weddings & Anniversaries" / Title: "Elegance in every detail"
    - Slide 4 — Category: "Themed Parties" / Title: "Bold ideas, brought to life"

### 5.2 About
- Subheading: "Who we are"
- Heading: "About Garmont"
- Body copy: 2-3 paragraphs introducing Garmont as a Kitchener-based event decoration studio specializing in transformative installations for life's biggest moments
- Two stat columns:
  - "Events Crafted" — placeholder number 250+
  - "Years of Experience" — placeholder number 8

### 5.3 Services
- Subheading: "What we do"
- Heading: "Services"
- Four cards (icon + title + 1-line description):
  - **Birthdays** — Custom balloon garlands, neon signs, themed backdrops for kids and adults
  - **Baby Showers & Reveals** — Soft palettes, gender reveal installations, photo-ready setups
  - **Weddings & Anniversaries** — Elegant arches, floral accents, romantic lighting
  - **Themed Parties** — Neon, glow-in-the-dark, retro, holiday-themed installations

### 5.4 Portfolio
- Subheading: "Recent work"
- Heading: "Portfolio"
- 8-image grid (4 × 2 on desktop, 2 × 4 on tablet, 1 column on mobile)
- PhotoSwipe lightbox on click
- Each photo has a discreet caption with event type

### 5.5 Contact (Get a Quote)
- Subheading: "Let's plan your event"
- Heading: "Get a Quote"
- **Left column — contact info:**
  - 📞 Call: `(437) 225-0529` — click-to-call (`tel:+14372250529`)
  - 💬 Text: `(437) 225-0529` — click-to-SMS (`sms:+14372250529`)
  - ✉️ Email: `hello@garmontdecoration.com`
  - 📍 Service Area: Kitchener, ON, Canada
- **Right column — quote form:**
  - Full name * (text)
  - Email * (email)
  - Phone (tel, optional)
  - Event type * (select: Birthday / Baby Shower / Wedding / Themed Party / Other)
  - Event date * (date picker)
  - Event location — city (text, optional)
  - Estimated guest count (number, optional)
  - Tell us about your vision (textarea)
  - Honeypot field (hidden, anti-spam)
  - Submit button: "Request Quote"

### 5.6 Footer
- "© 2026 Garmont Event Decoration. All rights reserved."
- Small Instagram + Facebook icons

---

## 6. Visual Design

**Color palette (overrides on top of Fasty defaults):**
- Background dark: `#0F0F11` (carbon black)
- Primary text on dark: `#F5F5F2` (off-white)
- Accent gold: `#C9A961` (champagne gold — buttons, hover, dividers)
- Secondary muted: `#7A7A82` (cool gray — subtitles)
- Image overlays: black at 60% opacity

**Typography (already in template):**
- Headings: Raleway (300-700 weights)
- Body: Montserrat (400-500 weights)

---

## 7. Behavior & Interactions

- **Hero slider:** auto-rotates every 5s with fade transition (template default)
- **Side navigation:** circular icon menu (Home · About · Services · Portfolio · Contact), already in template
- **Smooth scroll** between sections (template default in `js/scripts.js`)
- **CTA "Request a Quote"** in hero scrolls to Contact section
- **Click-to-call:** `<a href="tel:+14372250529">`
- **Click-to-text:** `<a href="sms:+14372250529">`
- **PhotoSwipe gallery:** full-screen lightbox with swipe nav on mobile
- **Form submission:** AJAX POST to `contact.php`, inline success/error messages, no page reload
- **Preloader:** existing template animation, recolored to brand palette
- **Responsive breakpoints:** template defaults (Bootstrap-based)

---

## 8. Form Handler (contact.php)

**Server:** Hostinger with PHP 8.x and SMTP configured for `hello@garmontdecoration.com`.

**Flow:**
1. Receive POST from form
2. Validate honeypot field is empty (else reject silently)
3. Sanitize all fields (`htmlspecialchars`, `filter_var`)
4. Validate required fields and email format
5. Compose email with all form data, formatted as plain text + HTML
6. Send via PHPMailer using Hostinger SMTP credentials (stored in `config.php`, not in repo)
7. Return JSON: `{ success: true }` or `{ success: false, error: "..." }`

**Anti-spam:**
- Honeypot hidden field
- Server-side rate limiting (optional, post-launch)

**Config file (`config.php`, gitignored):**
```php
<?php
return [
    'smtp_host' => 'smtp.hostinger.com',
    'smtp_port' => 465,
    'smtp_user' => 'hello@garmontdecoration.com',
    'smtp_pass' => '[SET ON SERVER]',
    'to_email'  => 'hello@garmontdecoration.com',
    'from_name' => 'Garmont Website',
];
```

---

## 9. SEO & Metadata

```html
<title>Garmont — Event Decoration in Kitchener, ON</title>
<meta name="description" content="Garmont creates unforgettable event decorations in Kitchener, Ontario — balloon arches, neon signs, and custom backdrops for birthdays, baby showers, weddings, and themed parties.">
<meta name="keywords" content="event decoration kitchener, balloon arch ontario, baby shower decor, wedding decor kitchener, themed party decor, garmont">
<meta property="og:title" content="Garmont — Event Decoration">
<meta property="og:description" content="Custom balloon installations, neon signs, and event decor in Kitchener, ON.">
<meta property="og:image" content="img/background/hero-1-birthday.jpg">
<meta property="og:type" content="website">
<link rel="icon" href="favicon.ico">
```

---

## 10. Error Handling

| Scenario | Behavior |
|---|---|
| Missing required form field | HTML5 validation prevents submit; red label appears |
| Invalid email format | HTML5 + server validation; inline error message |
| Event date in past | JS validation rejects; inline error message |
| Form submission fails (server error) | Red banner: "Something went wrong. Call us at (437) 225-0529 or email hello@garmontdecoration.com" |
| Form submission succeeds | Green banner: "Thanks! We'll get back to you within 24 hours." Form resets. |
| Image fails to load | CSS fallback: dark gold gradient with Garmont logo |
| JavaScript disabled | Form falls back to standard POST (no AJAX); contact.php still works |

---

## 11. Git Workflow

1. Clone `https://github.com/PDAC95/garmont` into `c:\dev\garmont\garmont-site\` (or matching path)
2. Create branch `feat/initial-website`
3. Atomic commits per section (base setup → hero → about → services → portfolio → contact → polish)
4. Open PR to `main` for review
5. After merge, deploy to Hostinger via FTP or Git deploy

---

## 12. Acceptance Criteria

The website is considered done when:

- [ ] Opens `index.html` locally with no console errors
- [ ] All 5 sections render with real Garmont content in English
- [ ] Hero slider auto-rotates through 4 Garmont category slides
- [ ] Click-to-call opens phone dialer on mobile devices
- [ ] Click-to-text opens SMS app on mobile devices
- [ ] Portfolio gallery opens PhotoSwipe lightbox on click
- [ ] Quote form validates on client and server; sends email to `hello@garmontdecoration.com`
- [ ] Site is responsive at 375px, 768px, and 1440px widths
- [ ] All meta tags (SEO + Open Graph) are populated
- [ ] No `Lorem ipsum`, no `Fasty` branding, no broken images
- [ ] HTML comments mark every replaceable asset and copy block
- [ ] Deploys successfully to Hostinger with working form

---

## 13. Out of Scope (for this iteration)

- Multi-page architecture (blog, gallery filtering, individual service pages)
- Online booking calendar / availability check
- Payment processing / deposits
- French translation (could be added later if Quebec market is targeted)
- Customer login / portal
- Live chat
- Google Analytics / Meta Pixel (can be added post-launch)
