# Garmont Event Decoration — Website

Single-page marketing site for Garmont Event Decoration (Kitchener, ON, Canada).

Based on the Fasty v1.3 template, transformed and customized for Garmont.

## Local preview

Open `index.html` directly in a browser, or serve via PHP:

    php -S localhost:8000

## Deploy to Hostinger

1. Upload all files in this folder to `public_html/` via FTP or File Manager.
2. Copy `config.example.php` to `config.php` and fill in your Hostinger SMTP credentials.
3. Install PHPMailer:
       composer require phpmailer/phpmailer
   Or upload `vendor/` manually if Composer is not available on Hostinger.
4. Make sure `config.php` is NOT publicly accessible (Hostinger blocks .php files from direct read by default, plus an .htaccess rule is added).
5. Send a test message via the contact form — confirm email arrives at `nanny@garmontdecorations.ca` (the destination configured in `to_email`).

## Contact form configuration

See `config.example.php` for required keys. Real credentials go in `config.php` (gitignored).

## Replaceable assets

All replaceable content is marked in `index.html` with HTML comments like `<!-- REPLACE: ... -->`:

- Logo: `img/logo/garmont-logo-light.png`
- Hero photos: `img/background/hero-1-*.jpg` through `hero-4-*.jpg`
- Section photos: `img/background/slide-img-*.jpg`
- Gallery photos: `photoswipe/photos/large/work-NN.jpg` and `photoswipe/photos/small/work-NN.jpg`

## Replaceable assets checklist

When real Garmont content/photos are ready, replace these files (keep filenames identical):

### Logos (img/logo/)
- [ ] `garmont-logo-light.png` — logo for dark backgrounds (used in hero)
- [ ] `garmont-logo-dark.png` — logo for light backgrounds (future use)

### Hero photos (img/background/)
- [ ] `hero-1-birthday.jpg` — best birthday decoration shot
- [ ] `hero-2-babyshower.jpg` — best baby shower / reveal shot
- [ ] `hero-3-wedding.jpg` — best wedding / anniversary shot
- [ ] `hero-4-themed.jpg` — best themed party shot

Recommended hero dimensions: 1920×1280px or larger, landscape orientation.

### Section background photos (img/background/)
- [ ] `slide-img-about.jpg` — about section background
- [ ] `slide-img-services.jpg` — services section background
- [ ] `slide-img-portfolio.jpg` — portfolio section background
- [ ] `slide-img-contact.jpg` — contact section background

### Portfolio gallery (photoswipe/photos/)
Replace pairs (large + small versions, same filename):
- [ ] `large/work-01.jpg` and `small/work-01.jpg` — Birthday Celebration
- [ ] `large/work-02.jpg` and `small/work-02.jpg` — Baby Shower
- [ ] `large/work-03.jpg` and `small/work-03.jpg` — Wedding Arch
- [ ] `large/work-04.jpg` and `small/work-04.jpg` — Neon Party
- [ ] `large/work-05.jpg` and `small/work-05.jpg` — Sweet Sixteen
- [ ] `large/work-06.jpg` and `small/work-06.jpg` — Gender Reveal
- [ ] `large/work-07.jpg` and `small/work-07.jpg` — Anniversary
- [ ] `large/work-08.jpg` and `small/work-08.jpg` — Holiday Party

Large dimensions: 1920×1280px. Small (thumbnail): 600×400px.

To change captions: edit `<span class="img-caption">...</span>` in `index.html` Portfolio section.

### Favicon
- [ ] `favicon.ico` — replace with a real 32×32 or 16×16 ICO file from https://favicon.io/

### Text content
All marketing copy in `index.html` is provisional. To update: search for `<!-- REPLACE:` comments to find each replaceable block, plus the About number stats (250, 8).

### Social media URLs
In `index.html`, update Instagram and Facebook URLs:
- `https://www.instagram.com/garmont_decorations_`
- `https://facebook.com/garmontdecoration`
