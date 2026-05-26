# Garmont Website Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Transform the Fasty v1.3 Hero Slider template into a single-page marketing website for Garmont Event Decoration (Kitchener, ON, Canada), with a working PHP quote form, click-to-call/text, photo gallery, and Hostinger-ready deployment.

**Architecture:** Static HTML/CSS/JS site built from the Fasty template. A new `garmont-site/` folder holds a cleaned copy of the template with Garmont content. The original `Fasty-v1-3-Template/` is preserved as reference. Form submissions are handled by a rewritten `contact.php` using PHPMailer + Hostinger SMTP, with credentials in a gitignored `config.php`.

**Tech Stack:**
- HTML5, CSS3 (Bootstrap 3 grid from template), jQuery (from template), PhotoSwipe (from template)
- PHP 8.x with PHPMailer for form handling
- Google Fonts: Raleway + Montserrat
- Deployed to Hostinger via FTP/Git

---

## File Structure

```
c:\dev\garmont\
├── Fasty-v1-3-Template/          ← UNTOUCHED (reference)
├── Fasty-v1-3-Documentation/     ← UNTOUCHED (reference)
├── docs/superpowers/
│   ├── specs/2026-05-26-garmont-website-design.md   ← spec (existing)
│   └── plans/2026-05-26-garmont-website.md          ← this plan
└── garmont-site/                 ← NEW: working website
    ├── .gitignore                ← excludes config.php and dev files
    ├── README.md                 ← deployment notes for Hostinger
    ├── index.html                ← single-page site
    ├── contact.php               ← form handler (rewritten, secure)
    ├── config.example.php        ← template for SMTP config (committed)
    ├── config.php                ← real SMTP credentials (gitignored)
    ├── favicon.ico               ← placeholder favicon
    ├── css/
    │   ├── plugins.css           ← from template, unchanged
    │   ├── style.css             ← from template, unchanged
    │   └── garmont.css           ← NEW: Garmont brand overrides
    ├── js/                       ← from template, unchanged
    ├── fonts/                    ← from template, unchanged
    ├── photoswipe/               ← from template, photo files swapped
    │   └── photos/
    │       ├── large/work-01.jpg ... work-08.jpg
    │       └── small/work-01.jpg ... work-08.jpg
    └── img/
        ├── background/           ← cleaned, only Garmont images
        │   ├── hero-1-birthday.jpg
        │   ├── hero-2-babyshower.jpg
        │   ├── hero-3-wedding.jpg
        │   ├── hero-4-themed.jpg
        │   ├── slide-img-about.jpg
        │   ├── slide-img-services.jpg
        │   ├── slide-img-portfolio.jpg
        │   └── slide-img-contact.jpg
        └── logo/
            ├── garmont-logo-light.png   ← placeholder
            └── garmont-logo-dark.png    ← placeholder
```

**Responsibilities per file:**
- `index.html` — all visible content, SEO meta, section markup
- `contact.php` — POST handler: validate, sanitize, send via SMTP, return JSON
- `config.php` — SMTP credentials only (gitignored)
- `config.example.php` — committed template showing required keys
- `css/garmont.css` — color palette, button styles, brand overrides ONLY
- `js/` — kept identical to template (any change risks breaking the slider, gallery, scroll, etc.)

---

## Task 1: Initialize garmont-site folder by copying Hero Slider variant

**Files:**
- Create: `garmont-site/` (full directory tree from Fasty template)
- Source: `Fasty-v1-3-Template/`

- [ ] **Step 1: Verify source template exists**

Run: `ls c:/dev/garmont/Fasty-v1-3-Template/index-HERO-SLIDER.html`
Expected: file listed without error

- [ ] **Step 2: Create garmont-site folder and copy template contents**

```powershell
New-Item -ItemType Directory -Path "c:/dev/garmont/garmont-site" -Force
Copy-Item -Path "c:/dev/garmont/Fasty-v1-3-Template/*" -Destination "c:/dev/garmont/garmont-site/" -Recurse -Force
```

- [ ] **Step 3: Rename Hero Slider HTML to index.html and delete other variants**

```powershell
Remove-Item "c:/dev/garmont/garmont-site/index-HERO-SLIDER-THUMBNAILS.html","c:/dev/garmont/garmont-site/index-HERO-SLIDER-TYPED-TEXT.html","c:/dev/garmont/garmont-site/index-MULTIPLE-IMAGES-WAVE.html","c:/dev/garmont/garmont-site/index-MULTIPLE-IMAGES.html","c:/dev/garmont/garmont-site/index-SINGLE-IMAGE-WAVE.html","c:/dev/garmont/garmont-site/index-SINGLE-IMAGE.html","c:/dev/garmont/garmont-site/index-VIMEO-VIDEO.html","c:/dev/garmont/garmont-site/index-YOUTUBE-VIDEO-CONTROLS-OFF-PLAYLIST.html","c:/dev/garmont/garmont-site/index-YOUTUBE-VIDEO-CONTROLS-OFF-SINGLE.html","c:/dev/garmont/garmont-site/index-YOUTUBE-VIDEO-CONTROLS-ON-PLAYLIST.html","c:/dev/garmont/garmont-site/index-YOUTUBE-VIDEO-CONTROLS-ON-SINGLE.html" -Force
Rename-Item "c:/dev/garmont/garmont-site/index-HERO-SLIDER.html" "index.html"
```

- [ ] **Step 4: Delete subscribe.php and mailchimp folder (newsletter not needed)**

```powershell
Remove-Item "c:/dev/garmont/garmont-site/subscribe.php" -Force
Remove-Item "c:/dev/garmont/garmont-site/mailchimp" -Recurse -Force
```

- [ ] **Step 5: Delete unused background images (keep only those used in Hero Slider variant)**

```powershell
Remove-Item "c:/dev/garmont/garmont-site/img/background/SINGLE-bg.jpg","c:/dev/garmont/garmont-site/img/background/YT-bg.jpg","c:/dev/garmont/garmont-site/img/background/home-img-bottom-center.jpg","c:/dev/garmont/garmont-site/img/background/home-img-bottom-left.jpg","c:/dev/garmont/garmont-site/img/background/home-img-bottom-right.jpg","c:/dev/garmont/garmont-site/img/background/home-img-top-center.jpg","c:/dev/garmont/garmont-site/img/background/home-img-top-left.jpg","c:/dev/garmont/garmont-site/img/background/home-img-top-right.jpg","c:/dev/garmont/garmont-site/img/background/thumbnail-slider-bg-1.jpg","c:/dev/garmont/garmont-site/img/background/thumbnail-slider-bg-2.jpg","c:/dev/garmont/garmont-site/img/background/thumbnail-slider-bg-3.jpg","c:/dev/garmont/garmont-site/img/background/thumbnail-slider-bg-4.jpg","c:/dev/garmont/garmont-site/img/background/thumbnail-slider-bg-5.jpg","c:/dev/garmont/garmont-site/img/background/thumbnail-slider-bg-6.jpg","c:/dev/garmont/garmont-site/img/background/vimeo-bg.jpg" -Force
```

- [ ] **Step 6: Verify final structure**

Run: `ls c:/dev/garmont/garmont-site/`
Expected output includes: `index.html`, `contact.php`, `css/`, `js/`, `fonts/`, `photoswipe/`, `img/`. No `index-*.html` other than `index.html`. No `mailchimp/`, no `subscribe.php`.

Run: `ls c:/dev/garmont/garmont-site/img/background/`
Expected output: `hero-slider-bg-1.jpg`, `hero-slider-bg-2.jpg`, `hero-slider-bg-3.jpg`, `hero-slider-bg-4.jpg`, `slide-img-about.jpg`, `slide-img-services.jpg`, `slide-img-works.jpg`, `slide-img-contact.jpg`. No others.

- [ ] **Step 7: Commit**

```bash
git -C c:/dev/garmont add garmont-site/
git -C c:/dev/garmont commit -m "feat: scaffold garmont-site from Fasty Hero Slider variant"
```

---

## Task 2: Add .gitignore, README, and Garmont brand CSS file

**Files:**
- Create: `garmont-site/.gitignore`
- Create: `garmont-site/README.md`
- Create: `garmont-site/css/garmont.css`

- [ ] **Step 1: Create .gitignore**

Write to `c:/dev/garmont/garmont-site/.gitignore`:

```
# Local SMTP credentials — never commit
config.php

# OS files
.DS_Store
Thumbs.db
desktop.ini

# Editor
.vscode/
.idea/

# Composer
vendor/
composer.phar

# Logs
*.log
```

- [ ] **Step 2: Create README.md**

Write to `c:/dev/garmont/garmont-site/README.md`:

```markdown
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
5. Send a test message via the contact form — confirm email arrives at `hello@garmontdecoration.com`.

## Contact form configuration

See `config.example.php` for required keys. Real credentials go in `config.php` (gitignored).

## Replaceable assets

All replaceable content is marked in `index.html` with HTML comments like `<!-- REPLACE: ... -->`:

- Logo: `img/logo/garmont-logo-light.png`
- Hero photos: `img/background/hero-1-*.jpg` through `hero-4-*.jpg`
- Section photos: `img/background/slide-img-*.jpg`
- Gallery photos: `photoswipe/photos/large/work-NN.jpg` and `photoswipe/photos/small/work-NN.jpg`
```

- [ ] **Step 3: Create empty Garmont brand CSS file with header comment**

Write to `c:/dev/garmont/garmont-site/css/garmont.css`:

```css
/* ============================================
   Garmont brand overrides
   Loaded AFTER plugins.css and style.css
   Only contains Garmont-specific color, button, and accent overrides.
   ============================================ */

:root {
    --garmont-bg: #0F0F11;
    --garmont-text: #F5F5F2;
    --garmont-gold: #C9A961;
    --garmont-muted: #7A7A82;
}
```

- [ ] **Step 4: Commit**

```bash
git -C c:/dev/garmont add garmont-site/.gitignore garmont-site/README.md garmont-site/css/garmont.css
git -C c:/dev/garmont commit -m "feat: add gitignore, README, and Garmont brand stylesheet"
```

---

## Task 3: Update HTML head — title, meta tags, SEO, Open Graph, link to garmont.css

**Files:**
- Modify: `garmont-site/index.html` (lines 1-19)

- [ ] **Step 1: Open and review current head**

Read `c:/dev/garmont/garmont-site/index.html` lines 1-19.

- [ ] **Step 2: Replace the entire `<head>` block**

Find this block in `garmont-site/index.html`:

```html
<head>
        <meta charset="utf-8">
        <title>
            Fasty || Under Construction / Coming Soon Template
        </title>
        <meta content="" name="description">
        <meta content="" name="author">
        <meta content="" name="keywords">
        <meta content="height=device-height, width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport">
        <!-- Fasty v1.0 || ex nihilo || February - March 2018 -->
        <!-- style start -->
        <link href="css/plugins.css" media="all" rel="stylesheet" type="text/css">
        <link href="css/style.css" media="all" rel="stylesheet" type="text/css"><!-- style end -->
        <!-- google fonts start -->
        <link href="http://fonts.googleapis.com/css?family=Raleway:100,200,300,400,500,600,700,800,900%7CMontserrat:400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet" type=
        "text/css"><!-- google fonts end -->
    </head>
```

Replace with:

```html
<head>
        <meta charset="utf-8">
        <title>Garmont — Event Decoration in Kitchener, ON</title>
        <meta name="description" content="Garmont creates unforgettable event decorations in Kitchener, Ontario — balloon arches, neon signs, and custom backdrops for birthdays, baby showers, weddings, and themed parties.">
        <meta name="author" content="Garmont Event Decoration">
        <meta name="keywords" content="event decoration kitchener, balloon arch ontario, baby shower decor, wedding decor kitchener, themed party decor, garmont">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- Open Graph / social sharing -->
        <meta property="og:title" content="Garmont — Event Decoration">
        <meta property="og:description" content="Custom balloon installations, neon signs, and event decor in Kitchener, ON.">
        <meta property="og:image" content="img/background/hero-1-birthday.jpg">
        <meta property="og:type" content="website">
        <meta property="og:locale" content="en_CA">

        <!-- Favicon -->
        <link rel="icon" href="favicon.ico">

        <!-- Stylesheets -->
        <link href="css/plugins.css" media="all" rel="stylesheet" type="text/css">
        <link href="css/style.css" media="all" rel="stylesheet" type="text/css">
        <link href="css/garmont.css" media="all" rel="stylesheet" type="text/css">

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,500,600,700%7CMontserrat:400,500,600,700" rel="stylesheet" type="text/css">
    </head>
```

Changes from original:
- Title is Garmont-branded
- Description, keywords filled in for SEO
- Viewport allows user-scaling (better accessibility — original blocked zoom which fails accessibility audits)
- Open Graph tags added for Facebook/Instagram sharing
- Favicon link added
- `garmont.css` loaded after `style.css` so overrides win
- Google Fonts changed to HTTPS (was HTTP, breaks on modern browsers)
- Removed unused font weights (kept only what we need)

- [ ] **Step 3: Verify HTML still loads without errors**

Open `c:/dev/garmont/garmont-site/index.html` in a browser. Expected: page still renders (will still show "Fasty" branding in body — that gets fixed in later tasks). No 404s in browser console.

- [ ] **Step 4: Commit**

```bash
git -C c:/dev/garmont add garmont-site/index.html
git -C c:/dev/garmont commit -m "feat: update head with Garmont meta, SEO, OG tags, link garmont.css"
```

---

## Task 4: Replace logo and hero left-side content (title, tagline, CTA, social icons)

**Files:**
- Modify: `garmont-site/index.html` (the `left-side-home` block, approx lines 33-81)
- Create placeholder: `garmont-site/img/logo/garmont-logo-light.png` and `garmont-logo-dark.png`

- [ ] **Step 1: Create logo placeholder directory**

```powershell
New-Item -ItemType Directory -Path "c:/dev/garmont/garmont-site/img/logo" -Force
```

- [ ] **Step 2: Copy existing Fasty logos as placeholders (will be replaced with real Garmont logos later)**

```powershell
Copy-Item "c:/dev/garmont/garmont-site/img/logo-light.png" "c:/dev/garmont/garmont-site/img/logo/garmont-logo-light.png"
Copy-Item "c:/dev/garmont/garmont-site/img/logo-dark.png" "c:/dev/garmont/garmont-site/img/logo/garmont-logo-dark.png"
```

- [ ] **Step 3: Replace hero left-side block**

Find in `garmont-site/index.html`:

```html
        <!-- left side start -->
        <div class="left-side-home">
            <!-- header start -->
            <div class="header">
                <!-- logo start -->
                <div class="logo"></div><!-- logo end -->
                <!-- social icons start -->
                <div class="social-icons-wrapper">
                    <ul class="social-icons">
                        <li class="social-icon">
                            <a class="ion-social-twitter" href="#"></a>
                        </li>
                        <li class="social-icon">
                            <a class="ion-social-facebook" href="#"></a>
                        </li>
                        <li class="social-icon">
                            <a class="ion-social-googleplus" href="#"></a>
                        </li>
                        <li class="social-icon">
                            <a class="ion-social-youtube" href="#"></a>
                        </li>
                        <li class="social-icon">
                            <a class="ion-social-linkedin" href="#"></a>
                        </li>
                        <li class="social-icon">
                            <a class="ion-social-instagram" href="#"></a>
                        </li>
                        <li class="social-icon">
                            <a class="ion-social-pinterest" href="#"></a>
                        </li>
                    </ul>
                </div><!-- social icons end -->
            </div><!-- header end -->
            <!-- container start -->
            <div class="container-home">
                <div class="introduction">
                    <!-- page title start -->
                    <h1 class="home-page-title">
                        Fasty.
                    </h1><!-- page title end -->
                    <!-- sign-up modal launcher start -->
                    <div class="sign-up-modal-launcher-wrapper">
                        <a class="button-link button-link-home sign-up-modal-launcher"><span>Stay in the know</span><i class="ion-android-arrow-dropright"></i></a>
                    </div><!-- sign-up modal launcher end -->
                </div><!-- divider start -->
                <div class="dividerOT-home-bottom"></div><!-- divider end -->
            </div><!-- container end -->
        </div><!-- left side end -->
```

Replace with:

```html
        <!-- left side start -->
        <div class="left-side-home">
            <!-- header start -->
            <div class="header">
                <!-- REPLACE: Garmont logo image (use real logo when ready) -->
                <div class="logo">
                    <img src="img/logo/garmont-logo-light.png" alt="Garmont" style="max-height: 40px;">
                </div>
                <!-- social icons: Instagram + Facebook only -->
                <div class="social-icons-wrapper">
                    <ul class="social-icons">
                        <li class="social-icon">
                            <a class="ion-social-instagram" href="https://instagram.com/garmontdecoration" target="_blank" rel="noopener" aria-label="Instagram"></a>
                        </li>
                        <li class="social-icon">
                            <a class="ion-social-facebook" href="https://facebook.com/garmontdecoration" target="_blank" rel="noopener" aria-label="Facebook"></a>
                        </li>
                    </ul>
                </div>
            </div><!-- header end -->
            <!-- container start -->
            <div class="container-home">
                <div class="introduction">
                    <h1 class="home-page-title">
                        Garmont.
                    </h1>
                    <p style="color: #C9A961; letter-spacing: 2px; text-transform: uppercase; font-size: 12px; margin-top: -10px;">
                        Event Decoration &middot; Kitchener, ON
                    </p>
                    <!-- CTA: scrolls to contact section -->
                    <div class="sign-up-modal-launcher-wrapper">
                        <a class="button-link button-link-home" href="#contact"><span>Request a Quote</span><i class="ion-android-arrow-dropright"></i></a>
                    </div>
                </div>
                <div class="dividerOT-home-bottom"></div>
            </div>
        </div><!-- left side end -->
```

Changes from original:
- Logo div now contains an `<img>` pointing to the Garmont placeholder
- Social icons reduced from 7 to 2 (Instagram + Facebook only)
- Real social URLs added with `target="_blank"` and `rel="noopener"`
- Title changed from "Fasty." to "Garmont."
- Tagline added below title with brand gold color and uppercase tracking
- CTA changed from newsletter modal launcher (`sign-up-modal-launcher` class removed) to anchor link `#contact` so it scrolls to contact section
- Visible HTML comment marks the logo as replaceable

- [ ] **Step 4: Reload page in browser, verify changes**

Open `garmont-site/index.html`. Expected: "Garmont." appears as title, tagline visible in gold, only Instagram and Facebook icons in header, "Request a Quote" button appears.

- [ ] **Step 5: Commit**

```bash
git -C c:/dev/garmont add garmont-site/index.html garmont-site/img/logo/
git -C c:/dev/garmont commit -m "feat: replace hero left-side with Garmont logo, tagline, social, CTA"
```

---

## Task 5: Remove countdown block from right side of hero

**Files:**
- Modify: `garmont-site/index.html` (the `countdown` block inside `right-side`)

- [ ] **Step 1: Locate and delete the countdown block**

Find in `garmont-site/index.html`:

```html
                <!-- countdown start -->
                <div class="countdown">
                    <div class="countdown-till-launch">
                        {dl} Till Launch
                    </div>
                    <h3>
                        {dnnn}
                    </h3>
                </div><!-- countdown end -->
```

Delete this entire block (it sits inside `<div class="right-side"> → <div class="container">`).

- [ ] **Step 2: Verify the page loads without countdown**

Reload `garmont-site/index.html`. Expected: no countdown numbers appear on the right side of the hero. The slider still rotates.

- [ ] **Step 3: Commit**

```bash
git -C c:/dev/garmont add garmont-site/index.html
git -C c:/dev/garmont commit -m "feat: remove Coming Soon countdown from hero"
```

---

## Task 6: Replace 4 slider description blocks with Garmont service categories

**Files:**
- Modify: `garmont-site/index.html` (the 4 `slide` divs inside `slider`)

- [ ] **Step 1: Replace slider descriptions**

Find in `garmont-site/index.html` the block starting `<div class="slider">` and ending `<!-- home page IMG slider description end -->`. Replace the four `<div class="slide">` elements with:

```html
                <!-- home page IMG slider description start -->
                <div class="slider">
                    <!-- Slide 1: Birthdays -->
                    <div class="slide">
                        <div class="home-slide-content">
                            <p>Birthdays</p>
                            <h2>Where every celebration begins</h2>
                        </div>
                    </div>
                    <!-- Slide 2: Baby Showers -->
                    <div class="slide">
                        <div class="home-slide-content">
                            <p>Baby Showers &amp; Reveals</p>
                            <h2>Sweet moments, beautifully staged</h2>
                        </div>
                    </div>
                    <!-- Slide 3: Weddings -->
                    <div class="slide">
                        <div class="home-slide-content">
                            <p>Weddings &amp; Anniversaries</p>
                            <h2>Elegance in every detail</h2>
                        </div>
                    </div>
                    <!-- Slide 4: Themed Parties -->
                    <div class="slide">
                        <div class="home-slide-content">
                            <p>Themed Parties</p>
                            <h2>Bold ideas, brought to life</h2>
                        </div>
                    </div>
                </div><!-- home page IMG slider description end -->
```

- [ ] **Step 2: Reload and verify slider descriptions rotate**

Reload page. Expected: every ~5 seconds, the description above the hero image changes through the 4 Garmont categories.

- [ ] **Step 3: Commit**

```bash
git -C c:/dev/garmont add garmont-site/index.html
git -C c:/dev/garmont commit -m "feat: replace slider descriptions with Garmont service categories"
```

---

## Task 7: Rename hero slider background images and update HTML references

**Files:**
- Rename: `garmont-site/img/background/hero-slider-bg-{1..4}.jpg` → `hero-{1-birthday,2-babyshower,3-wedding,4-themed}.jpg`
- Modify: `garmont-site/index.html` (the 4 `slide-img` blocks)

- [ ] **Step 1: Rename background image files**

```powershell
Rename-Item "c:/dev/garmont/garmont-site/img/background/hero-slider-bg-1.jpg" "hero-1-birthday.jpg"
Rename-Item "c:/dev/garmont/garmont-site/img/background/hero-slider-bg-2.jpg" "hero-2-babyshower.jpg"
Rename-Item "c:/dev/garmont/garmont-site/img/background/hero-slider-bg-3.jpg" "hero-3-wedding.jpg"
Rename-Item "c:/dev/garmont/garmont-site/img/background/hero-slider-bg-4.jpg" "hero-4-themed.jpg"
```

- [ ] **Step 2: Update HTML references**

Find in `garmont-site/index.html`:

```html
            <!-- home page IMG slider start -->
            <div class="home-img-container overlay overlay-dark-60">
                <!-- IMG slider 1 start -->
                <div class="slide-img">
                    <img alt="BG Img" src="img/background/hero-slider-bg-1.jpg">
                </div><!-- IMG slider 1 end -->
                <!-- IMG slider 2 start -->
                <div class="slide-img">
                    <img alt="BG Img" src="img/background/hero-slider-bg-2.jpg">
                </div><!-- IMG slider 2 end -->
                <!-- IMG slider 3 start -->
                <div class="slide-img">
                    <img alt="BG Img" src="img/background/hero-slider-bg-3.jpg">
                </div><!-- IMG slider 3 end -->
                <!-- IMG slider 4 start -->
                <div class="slide-img">
                    <img alt="BG Img" src="img/background/hero-slider-bg-4.jpg">
                </div><!-- IMG slider 4 end -->
            </div><!-- home page IMG slider end -->
```

Replace with:

```html
            <!-- home page IMG slider start -->
            <!-- REPLACE: hero photos — swap these 4 with Garmont's best work photos -->
            <div class="home-img-container overlay overlay-dark-60">
                <div class="slide-img">
                    <img alt="Birthday decoration by Garmont" src="img/background/hero-1-birthday.jpg">
                </div>
                <div class="slide-img">
                    <img alt="Baby shower decoration by Garmont" src="img/background/hero-2-babyshower.jpg">
                </div>
                <div class="slide-img">
                    <img alt="Wedding decoration by Garmont" src="img/background/hero-3-wedding.jpg">
                </div>
                <div class="slide-img">
                    <img alt="Themed party decoration by Garmont" src="img/background/hero-4-themed.jpg">
                </div>
            </div><!-- home page IMG slider end -->
```

- [ ] **Step 3: Rename slide-img-works.jpg to slide-img-portfolio.jpg**

```powershell
Rename-Item "c:/dev/garmont/garmont-site/img/background/slide-img-works.jpg" "slide-img-portfolio.jpg"
```

- [ ] **Step 4: Update mobile works-img-container image reference**

Find:
```html
            <div class="works-img-container mobile">
                <div class="slide-img">
                    <img alt="BG Img" src="img/background/slide-img-works.jpg">
                </div>
            </div><!-- works IMG mobile end -->
```

Replace with:
```html
            <div class="works-img-container mobile">
                <div class="slide-img">
                    <img alt="Portfolio background" src="img/background/slide-img-portfolio.jpg">
                </div>
            </div><!-- works IMG mobile end -->
```

- [ ] **Step 5: Update the desktop works-img-container reference (further down in HTML)**

Find:
```html
                <!-- works IMG start -->
                <div class="works-img-container">
                    <div class="slide-img">
                        <img alt="BG Img" src="img/background/slide-img-works.jpg">
                    </div>
                </div><!-- works IMG end -->
```

Replace with:
```html
                <!-- REPLACE: portfolio section background image -->
                <div class="works-img-container">
                    <div class="slide-img">
                        <img alt="Portfolio background" src="img/background/slide-img-portfolio.jpg">
                    </div>
                </div>
```

- [ ] **Step 6: Reload and verify all images still display**

Reload `index.html`. Expected: all hero slides cycle through. No broken image icons. Browser console shows no 404s for images.

- [ ] **Step 7: Commit**

```bash
git -C c:/dev/garmont add garmont-site/img/background/ garmont-site/index.html
git -C c:/dev/garmont commit -m "feat: rename hero and portfolio images with semantic Garmont names"
```

---

## Task 8: Remove newsletter sign-up modal (entire block)

**Files:**
- Modify: `garmont-site/index.html` (the `sign-up-modal` block)

- [ ] **Step 1: Locate and delete the entire sign-up modal**

Find the entire block in `garmont-site/index.html`:

```html
        <!-- sign up modal start -->
        <div class="sign-up-modal">
            ...
        </div><!-- sign up modal end -->
```

This block runs from `<!-- sign up modal start -->` (around line 190) to `<!-- sign up modal end -->` (around line 240). Delete the entire block — all of it, comments and closing div included.

- [ ] **Step 2: Reload page**

Reload `index.html`. Expected: no visible change (the modal was hidden by default). No JS errors in console.

- [ ] **Step 3: Commit**

```bash
git -C c:/dev/garmont add garmont-site/index.html
git -C c:/dev/garmont commit -m "feat: remove newsletter sign-up modal (not needed)"
```

---

## Task 9: Replace About section content

**Files:**
- Modify: `garmont-site/index.html` (the About section, marked by `id="about"`)

- [ ] **Step 1: Replace About content**

Find in `garmont-site/index.html` starting at `<div class="fireOT-left left-side" id="about">`. Replace its inner content with:

```html
            <div class="fireOT-left left-side" id="about">
                <div class="dividerOT about-top"></div>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <h2 class="section-subheading section-subheading-about">
                                <span>Who we are</span>
                            </h2>
                            <h2 class="section-heading">
                                About Garmont
                            </h2>
                        </div>
                    </div>
                    <div class="dividerOT dividerOT-inner"></div>
                    <div class="row">
                        <div class="col-md-6 col-sm-12 about-block">
                            <h4 class="about-heading">
                                Events Crafted
                            </h4>
                            <!-- REPLACE: update this number to actual count -->
                            <div class="about-number-title facts-counter-number">
                                250
                            </div>
                            <p>
                                From intimate baby showers to grand weddings, every Garmont installation is custom-built to fit your space, theme, and vision. We obsess over the details so your guests don't have to.
                            </p>
                        </div>
                        <div class="col-md-6 col-sm-12 about-block about-block-correction">
                            <h4 class="about-heading">
                                Years of Experience
                            </h4>
                            <!-- REPLACE: update this number to actual years -->
                            <div class="about-number-title facts-counter-number">
                                8
                            </div>
                            <p>
                                Based in Kitchener, Ontario, Garmont brings together florists, balloon artists, and event stylists to transform any venue into something unforgettable. <a class="link-underline" href="#contact">Tell us about your event</a>.
                            </p>
                        </div>
                    </div>
                    <div class="dividerOT dividerOT-inner"></div>
                </div>
                <div class="dividerOT out-bottom"></div>
            </div>
```

- [ ] **Step 2: Update the about right-side image reference**

Find:
```html
                <!-- about IMG start -->
                <div class="about-img-container">
                    <div class="slide-img">
                        <img alt="BG Img" src="img/background/slide-img-about.jpg">
                    </div>
                </div><!-- about IMG end -->
```

Replace with:
```html
                <!-- REPLACE: About section background image -->
                <div class="about-img-container">
                    <div class="slide-img">
                        <img alt="Garmont team at work" src="img/background/slide-img-about.jpg">
                    </div>
                </div>
```

- [ ] **Step 3: Reload and verify About section**

Scroll to the About section in browser. Expected: "About Garmont" heading, "Events Crafted: 250" and "Years of Experience: 8" stats, Garmont paragraphs.

- [ ] **Step 4: Commit**

```bash
git -C c:/dev/garmont add garmont-site/index.html
git -C c:/dev/garmont commit -m "feat: replace About section with Garmont content"
```

---

## Task 10: Replace Services section with 4 Garmont service categories

**Files:**
- Modify: `garmont-site/index.html` (the Services section, marked by `id="services"`)

- [ ] **Step 1: Replace Services content**

Find the block starting `<div class="fireOT-left left-side" id="services">`. Replace its full content with a 2x2 grid of service cards (the original has only 2 services; we need 4).

Replace the existing inner content with:

```html
            <div class="fireOT-left left-side" id="services">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <h2 class="section-subheading">
                                <span>What we do</span>
                            </h2>
                            <h2 class="section-heading">
                                Services
                            </h2>
                        </div>
                    </div>
                    <div class="dividerOT dividerOT-inner"></div>
                    <div class="row">
                        <div class="col-md-6 col-sm-12 services-block">
                            <h4 class="service-heading">Birthdays</h4>
                            <div class="service-number-title">Birthdays</div>
                            <div class="show-skillbar">
                                <div class="skillbar" data-percent="100">
                                    <span class="skillbar-title"></span>
                                    <div class="skillbar-bar"></div><span class="skill-bar-percent"></span>
                                </div>
                            </div>
                            <p>
                                Custom balloon garlands, neon signs, and themed backdrops for kids and adults. From sweet sixteen to milestone birthdays, we make every age feel special.
                            </p>
                        </div>
                        <div class="col-md-6 col-sm-12 services-block services-block-correction">
                            <h4 class="service-heading">Baby Showers &amp; Reveals</h4>
                            <div class="service-number-title">Baby Showers</div>
                            <div class="show-skillbar">
                                <div class="skillbar" data-percent="100">
                                    <span class="skillbar-title"></span>
                                    <div class="skillbar-bar"></div><span class="skill-bar-percent"></span>
                                </div>
                            </div>
                            <p>
                                Soft palettes, gender reveal installations, and photo-ready setups. Welcoming a new little one deserves a moment that's just as beautiful.
                            </p>
                        </div>
                    </div>
                    <div class="dividerOT dividerOT-inner"></div>
                    <div class="row">
                        <div class="col-md-6 col-sm-12 services-block">
                            <h4 class="service-heading">Weddings &amp; Anniversaries</h4>
                            <div class="service-number-title">Weddings</div>
                            <div class="show-skillbar">
                                <div class="skillbar" data-percent="100">
                                    <span class="skillbar-title"></span>
                                    <div class="skillbar-bar"></div><span class="skill-bar-percent"></span>
                                </div>
                            </div>
                            <p>
                                Elegant balloon arches, floral accents, and romantic lighting. Whether it's the big day or the 25th anniversary, we set the mood.
                            </p>
                        </div>
                        <div class="col-md-6 col-sm-12 services-block services-block-correction">
                            <h4 class="service-heading">Themed Parties</h4>
                            <div class="service-number-title">Themed</div>
                            <div class="show-skillbar">
                                <div class="skillbar" data-percent="100">
                                    <span class="skillbar-title"></span>
                                    <div class="skillbar-bar"></div><span class="skill-bar-percent"></span>
                                </div>
                            </div>
                            <p>
                                Neon, glow-in-the-dark, retro, and holiday-themed installations. If you can dream it, we'll build it — from black-light dance floors to winter wonderlands.
                            </p>
                        </div>
                    </div>
                    <div class="dividerOT dividerOT-inner"></div>
                </div>
                <div class="dividerOT out-bottom"></div>
            </div>
```

- [ ] **Step 2: Update services right-side image alt text**

Find:
```html
                <!-- services IMG start -->
                <div class="services-img-container">
                    <div class="slide-img">
                        <img alt="BG Img" src="img/background/slide-img-services.jpg">
                    </div>
                </div><!-- services IMG end -->
```

Replace with:
```html
                <!-- REPLACE: Services section background image -->
                <div class="services-img-container">
                    <div class="slide-img">
                        <img alt="Garmont services" src="img/background/slide-img-services.jpg">
                    </div>
                </div>
```

- [ ] **Step 3: Reload and verify all 4 services appear**

Scroll to Services section. Expected: 2x2 grid showing Birthdays, Baby Showers & Reveals, Weddings & Anniversaries, Themed Parties — each with the Garmont copy.

- [ ] **Step 4: Commit**

```bash
git -C c:/dev/garmont add garmont-site/index.html
git -C c:/dev/garmont commit -m "feat: replace Services with 4 Garmont categories"
```

---

## Task 11: Convert Works to Portfolio (rename heading, expand gallery)

**Files:**
- Modify: `garmont-site/index.html` (the Works section, marked by `id="works"`)

- [ ] **Step 1: Update heading from "Works" to "Portfolio"**

Find in `garmont-site/index.html`:

```html
            <div class="fireOT-left left-side" id="works">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <h2 class="section-subheading">
                                <span>What it look like</span>
                            </h2>
                            <h2 class="section-heading">
                                Works
                            </h2>
                        </div>
                    </div>
```

Replace with:

```html
            <div class="fireOT-left left-side" id="works">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <h2 class="section-subheading">
                                <span>Recent work</span>
                            </h2>
                            <h2 class="section-heading">
                                Portfolio
                            </h2>
                        </div>
                    </div>
```

(We keep `id="works"` because the navigation script targets it; only the visible heading changes.)

- [ ] **Step 2: Update gallery to 8 items with Garmont captions**

The original has 4 gallery items; we want 8 for a fuller portfolio. Find the entire `<div class="legendary-gallery">...</div>` block and replace with:

```html
                        <!-- REPLACE: portfolio gallery — swap photos in photoswipe/photos/{large,small}/work-NN.jpg -->
                        <div class="legendary-gallery">
                            <figure class="col-sm-12 col-md-6 col-lg-6 hover-effect-img move-down">
                                <a data-size="1920x1280" href="photoswipe/photos/large/work-01.jpg"><img alt="Birthday balloon arch" class="img-responsive" src="photoswipe/photos/small/work-01.jpg"></a>
                                <figcaption>
                                    <span class="img-caption">Birthday Celebration</span>
                                    <div class="hover-effect"></div>
                                    <div class="hover-icons">
                                        <a class="iw-slide-right ion-ios-plus-empty" href="#"></a>
                                    </div>
                                </figcaption>
                            </figure>
                            <figure class="col-sm-12 col-md-6 col-lg-6 hover-effect-img move-down">
                                <a data-size="1920x1280" href="photoswipe/photos/large/work-02.jpg"><img alt="Baby shower decoration" class="img-responsive" src="photoswipe/photos/small/work-02.jpg"></a>
                                <figcaption>
                                    <span class="img-caption">Baby Shower</span>
                                    <div class="hover-effect"></div>
                                    <div class="hover-icons">
                                        <a class="iw-slide-right ion-ios-plus-empty" href="#"></a>
                                    </div>
                                </figcaption>
                            </figure>
                            <figure class="col-sm-12 col-md-6 col-lg-6 hover-effect-img move-down">
                                <a data-size="1920x1280" href="photoswipe/photos/large/work-03.jpg"><img alt="Wedding decoration" class="img-responsive" src="photoswipe/photos/small/work-03.jpg"></a>
                                <figcaption>
                                    <span class="img-caption">Wedding Arch</span>
                                    <div class="hover-effect"></div>
                                    <div class="hover-icons">
                                        <a class="iw-slide-right ion-ios-plus-empty" href="#"></a>
                                    </div>
                                </figcaption>
                            </figure>
                            <figure class="col-sm-12 col-md-6 col-lg-6 hover-effect-img move-down">
                                <a data-size="1920x1280" href="photoswipe/photos/large/work-04.jpg"><img alt="Themed party decoration" class="img-responsive" src="photoswipe/photos/small/work-04.jpg"></a>
                                <figcaption>
                                    <span class="img-caption">Neon Party</span>
                                    <div class="hover-effect"></div>
                                    <div class="hover-icons">
                                        <a class="iw-slide-right ion-ios-plus-empty" href="#"></a>
                                    </div>
                                </figcaption>
                            </figure>
                            <figure class="col-sm-12 col-md-6 col-lg-6 hover-effect-img move-down">
                                <a data-size="1920x1280" href="photoswipe/photos/large/work-05.jpg"><img alt="Birthday backdrop" class="img-responsive" src="photoswipe/photos/small/work-05.jpg"></a>
                                <figcaption>
                                    <span class="img-caption">Sweet Sixteen</span>
                                    <div class="hover-effect"></div>
                                    <div class="hover-icons">
                                        <a class="iw-slide-right ion-ios-plus-empty" href="#"></a>
                                    </div>
                                </figcaption>
                            </figure>
                            <figure class="col-sm-12 col-md-6 col-lg-6 hover-effect-img move-down">
                                <a data-size="1920x1280" href="photoswipe/photos/large/work-06.jpg"><img alt="Gender reveal installation" class="img-responsive" src="photoswipe/photos/small/work-06.jpg"></a>
                                <figcaption>
                                    <span class="img-caption">Gender Reveal</span>
                                    <div class="hover-effect"></div>
                                    <div class="hover-icons">
                                        <a class="iw-slide-right ion-ios-plus-empty" href="#"></a>
                                    </div>
                                </figcaption>
                            </figure>
                            <figure class="col-sm-12 col-md-6 col-lg-6 hover-effect-img move-down">
                                <a data-size="1920x1280" href="photoswipe/photos/large/work-07.jpg"><img alt="Anniversary decoration" class="img-responsive" src="photoswipe/photos/small/work-07.jpg"></a>
                                <figcaption>
                                    <span class="img-caption">Anniversary</span>
                                    <div class="hover-effect"></div>
                                    <div class="hover-icons">
                                        <a class="iw-slide-right ion-ios-plus-empty" href="#"></a>
                                    </div>
                                </figcaption>
                            </figure>
                            <figure class="col-sm-12 col-md-6 col-lg-6 hover-effect-img move-down">
                                <a data-size="1920x1280" href="photoswipe/photos/large/work-08.jpg"><img alt="Holiday themed party" class="img-responsive" src="photoswipe/photos/small/work-08.jpg"></a>
                                <figcaption>
                                    <span class="img-caption">Holiday Party</span>
                                    <div class="hover-effect"></div>
                                    <div class="hover-icons">
                                        <a class="iw-slide-right ion-ios-plus-empty" href="#"></a>
                                    </div>
                                </figcaption>
                            </figure>
                        </div>
```

Changes from original:
- 4 → 8 gallery items
- Renamed photo files from `works-N.jpg` to `work-NN.jpg` (zero-padded for sorting)
- Captions describe Garmont's actual event types
- Removed the "share" icon (`ion-share`) — keep only zoom icon

- [ ] **Step 3: Rename existing photoswipe photos to match new filenames**

```powershell
Rename-Item "c:/dev/garmont/garmont-site/photoswipe/photos/large/works-1.jpg" "work-01.jpg"
Rename-Item "c:/dev/garmont/garmont-site/photoswipe/photos/large/works-2.jpg" "work-02.jpg"
Rename-Item "c:/dev/garmont/garmont-site/photoswipe/photos/large/works-3.jpg" "work-03.jpg"
Rename-Item "c:/dev/garmont/garmont-site/photoswipe/photos/large/works-4.jpg" "work-04.jpg"
Rename-Item "c:/dev/garmont/garmont-site/photoswipe/photos/small/works-1.jpg" "work-01.jpg"
Rename-Item "c:/dev/garmont/garmont-site/photoswipe/photos/small/works-2.jpg" "work-02.jpg"
Rename-Item "c:/dev/garmont/garmont-site/photoswipe/photos/small/works-3.jpg" "work-03.jpg"
Rename-Item "c:/dev/garmont/garmont-site/photoswipe/photos/small/works-4.jpg" "work-04.jpg"
```

- [ ] **Step 4: Duplicate existing photos as placeholders for items 5-8**

```powershell
Copy-Item "c:/dev/garmont/garmont-site/photoswipe/photos/large/work-01.jpg" "c:/dev/garmont/garmont-site/photoswipe/photos/large/work-05.jpg"
Copy-Item "c:/dev/garmont/garmont-site/photoswipe/photos/large/work-02.jpg" "c:/dev/garmont/garmont-site/photoswipe/photos/large/work-06.jpg"
Copy-Item "c:/dev/garmont/garmont-site/photoswipe/photos/large/work-03.jpg" "c:/dev/garmont/garmont-site/photoswipe/photos/large/work-07.jpg"
Copy-Item "c:/dev/garmont/garmont-site/photoswipe/photos/large/work-04.jpg" "c:/dev/garmont/garmont-site/photoswipe/photos/large/work-08.jpg"
Copy-Item "c:/dev/garmont/garmont-site/photoswipe/photos/small/work-01.jpg" "c:/dev/garmont/garmont-site/photoswipe/photos/small/work-05.jpg"
Copy-Item "c:/dev/garmont/garmont-site/photoswipe/photos/small/work-02.jpg" "c:/dev/garmont/garmont-site/photoswipe/photos/small/work-06.jpg"
Copy-Item "c:/dev/garmont/garmont-site/photoswipe/photos/small/work-03.jpg" "c:/dev/garmont/garmont-site/photoswipe/photos/small/work-07.jpg"
Copy-Item "c:/dev/garmont/garmont-site/photoswipe/photos/small/work-04.jpg" "c:/dev/garmont/garmont-site/photoswipe/photos/small/work-08.jpg"
```

- [ ] **Step 5: Reload and verify portfolio**

Reload `index.html`, scroll to Portfolio. Expected: 8-image grid renders. Click any image → PhotoSwipe lightbox opens with arrows to navigate. Captions show Garmont event types.

- [ ] **Step 6: Commit**

```bash
git -C c:/dev/garmont add garmont-site/index.html garmont-site/photoswipe/
git -C c:/dev/garmont commit -m "feat: convert Works to Portfolio with 8 Garmont gallery items"
```

---

## Task 12: Replace Contact section info (phone, email, address)

**Files:**
- Modify: `garmont-site/index.html` (the Contact section, marked by `id="contact"`)

- [ ] **Step 1: Replace contact info block**

Find inside `<div class="fireOT-left left-side" id="contact">`:

```html
                    <div class="row">
                        <!-- contact info start -->
                        <div class="contact-info-wrapper">
                            <!-- col start -->
                            <div class="col-md-6 col-sm-12">
                                <div class="contact-info-description">
                                    <i class="ion-ios-location-outline contact-info-description-img"></i> <span class="contact-info-text">ex Inc.<br>
                                    Touchdown Dr 1176</span>
                                </div>
                            </div><!-- col end -->
                            <!-- col start -->
                            <div class="col-md-6 col-sm-12">
                                <div class="contact-info-description">
                                    <i class="ion-ios-information-outline contact-info-description-img"></i> <span class="contact-info-text"><a class="link-underline" href=
                                    "mailto:contact@domainname.com">contact@domainname.com</a></span><br>
                                    <span class="contact-info-text">[00] 11 - 76</span>
                                </div>
                            </div><!-- col end -->
                        </div><!-- contact info end -->
                    </div><!-- row end -->
```

Replace with:

```html
                    <div class="row">
                        <div class="contact-info-wrapper">
                            <!-- Location -->
                            <div class="col-md-6 col-sm-12">
                                <div class="contact-info-description">
                                    <i class="ion-ios-location-outline contact-info-description-img"></i>
                                    <span class="contact-info-text">
                                        Garmont Event Decoration<br>
                                        Kitchener, ON, Canada
                                    </span>
                                </div>
                            </div>
                            <!-- Email + phone -->
                            <div class="col-md-6 col-sm-12">
                                <div class="contact-info-description">
                                    <i class="ion-ios-information-outline contact-info-description-img"></i>
                                    <span class="contact-info-text">
                                        <a class="link-underline" href="mailto:hello@garmontdecoration.com">hello@garmontdecoration.com</a><br>
                                        <a class="link-underline" href="tel:+14372250529">Call (437) 225-0529</a><br>
                                        <a class="link-underline" href="sms:+14372250529">Text (437) 225-0529</a>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
```

- [ ] **Step 2: Update the section subheading and heading**

Find:
```html
                        <div class="col-lg-12">
                            <h2 class="section-subheading">
                                <span>Get in touch</span>
                            </h2>
                            <h2 class="section-heading">
                                Contact
                            </h2>
                        </div>
```

Replace with:
```html
                        <div class="col-lg-12">
                            <h2 class="section-subheading">
                                <span>Let's plan your event</span>
                            </h2>
                            <h2 class="section-heading">
                                Get a Quote
                            </h2>
                        </div>
```

- [ ] **Step 3: Update the modal launcher button text**

Find:
```html
                            <div class="contact-modal-launcher-wrapper">
                                <a class="button-link button-link-contact contact-modal-launcher"><span>Use the form</span><i class="ion-android-arrow-dropright"></i></a>
                            </div>
```

Replace with:
```html
                            <div class="contact-modal-launcher-wrapper">
                                <a class="button-link button-link-contact contact-modal-launcher"><span>Request a Quote</span><i class="ion-android-arrow-dropright"></i></a>
                            </div>
```

- [ ] **Step 4: Update copyright**

Find:
```html
                            <div class="copyright">
                                <a class="link-underline" href="#">Fasty</a> &copy; 2018 All Rights Reserved.
                            </div>
```

Replace with:
```html
                            <div class="copyright">
                                Garmont Event Decoration &copy; 2026 All Rights Reserved.
                            </div>
```

- [ ] **Step 5: Update contact section right-side image**

Find:
```html
                <!-- contact IMG start -->
                <div class="contact-img-container">
                    <div class="slide-img">
                        <img alt="BG Img" src="img/background/slide-img-contact.jpg">
                    </div>
                </div><!-- contact IMG end -->
```

Replace with:
```html
                <!-- REPLACE: Contact section background image -->
                <div class="contact-img-container">
                    <div class="slide-img">
                        <img alt="Contact Garmont" src="img/background/slide-img-contact.jpg">
                    </div>
                </div>
```

- [ ] **Step 6: Reload and verify Contact section**

Scroll to Contact. Expected: "Get a Quote" heading, address shows Kitchener ON, email is clickable, phone has click-to-call and click-to-text links, copyright shows Garmont 2026.

- [ ] **Step 7: Commit**

```bash
git -C c:/dev/garmont add garmont-site/index.html
git -C c:/dev/garmont commit -m "feat: replace Contact info with Garmont email/phone/address"
```

---

## Task 13: Replace contact modal form with detailed quote form

**Files:**
- Modify: `garmont-site/index.html` (the contact-modal block)

- [ ] **Step 1: Replace contact form**

Find the form block inside the contact modal:

```html
                                <div id="contact-form">
                                    <form action="contact.php" id="form" method="post" name="send">
                                        <div class="col-sm-4 col-md-4 col-lg-4">
                                            <input class="requiredField name" id="name" name="name" placeholder="Name" type="text">
                                        </div>
                                        <div class="col-sm-4 col-md-4 col-lg-4">
                                            <input class="requiredField email" id="email" name="email" placeholder="Email" type="text">
                                        </div>
                                        <div class="col-sm-4 col-md-4 col-lg-4">
                                            <input class="requiredField subject" id="subject" name="subject" placeholder="Subject" type="text">
                                        </div>
                                        <div class="make-space">
                                            <textarea class="requiredField message" id="message" name="message" placeholder="Message"></textarea>
                                        </div>
                                        <div>
                                            <button class="c-btn fullwidth-liquid" id="submit" type="submit"><span>Submit</span></button>
                                        </div>
                                    </form>
                                </div>
```

Replace with:

```html
                                <div id="contact-form">
                                    <form action="contact.php" id="form" method="post" name="send">
                                        <!-- Honeypot field (anti-spam, hidden from users) -->
                                        <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;">

                                        <div class="col-sm-6 col-md-6 col-lg-6">
                                            <input class="requiredField name" id="name" name="name" placeholder="Full name *" type="text" required>
                                        </div>
                                        <div class="col-sm-6 col-md-6 col-lg-6">
                                            <input class="requiredField email" id="email" name="email" placeholder="Email *" type="email" required>
                                        </div>
                                        <div class="col-sm-6 col-md-6 col-lg-6">
                                            <input id="phone" name="phone" placeholder="Phone (optional)" type="tel">
                                        </div>
                                        <div class="col-sm-6 col-md-6 col-lg-6">
                                            <select class="requiredField" id="event_type" name="event_type" required>
                                                <option value="">Event type *</option>
                                                <option value="Birthday">Birthday</option>
                                                <option value="Baby Shower">Baby Shower &amp; Reveal</option>
                                                <option value="Wedding">Wedding &amp; Anniversary</option>
                                                <option value="Themed Party">Themed Party</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6 col-md-6 col-lg-6">
                                            <input class="requiredField" id="event_date" name="event_date" placeholder="Event date *" type="date" required>
                                        </div>
                                        <div class="col-sm-6 col-md-6 col-lg-6">
                                            <input id="event_location" name="event_location" placeholder="Event location (city)" type="text">
                                        </div>
                                        <div class="col-sm-6 col-md-6 col-lg-6">
                                            <input id="guest_count" name="guest_count" placeholder="Estimated guest count" type="number" min="1" max="2000">
                                        </div>
                                        <div class="col-sm-6 col-md-6 col-lg-6">
                                            <input id="budget" name="budget" placeholder="Approx budget (optional)" type="text">
                                        </div>
                                        <div class="make-space">
                                            <textarea class="requiredField message" id="message" name="message" placeholder="Tell us about your vision *" required></textarea>
                                        </div>
                                        <div>
                                            <button class="c-btn fullwidth-liquid" id="submit" type="submit"><span>Request Quote</span></button>
                                        </div>
                                    </form>
                                </div>
```

Changes from original:
- Added honeypot field `website` (CSS-hidden, anti-bot)
- 3-column grid → 2-column for better readability of more fields
- Name + email kept as required
- Added: phone, event_type (dropdown), event_date, event_location, guest_count, budget
- All required fields use HTML5 `required` attribute
- Email field uses `type="email"` for built-in validation
- Date picker uses `type="date"`
- Number input uses `type="number"` with min/max
- Submit button text changed: "Submit" → "Request Quote"

- [ ] **Step 2: Update modal heading text**

Find inside contact modal:
```html
                                <h2 class="section-heading">
                                    Get in touch
                                </h2>
                                <p>
                                    Promise, we won't stay silent
                                </p>
```

Replace with:
```html
                                <h2 class="section-heading">
                                    Request a Quote
                                </h2>
                                <p>
                                    Tell us about your event — we'll get back to you within 24 hours.
                                </p>
```

- [ ] **Step 3: Reload and open the contact modal**

Reload `index.html`, scroll to Contact, click "Request a Quote" button. Expected: modal opens with the new form fields. All required fields blocked from submission when empty.

- [ ] **Step 4: Commit**

```bash
git -C c:/dev/garmont add garmont-site/index.html
git -C c:/dev/garmont commit -m "feat: replace contact form with detailed Garmont quote form"
```

---

## Task 14: Apply Garmont brand colors via garmont.css

**Files:**
- Modify: `garmont-site/css/garmont.css`

- [ ] **Step 1: Write the brand override CSS**

Append to `c:/dev/garmont/garmont-site/css/garmont.css`:

```css
/* === Brand color overrides === */

/* Buttons — gold accent on hover */
.c-btn,
.button-link {
    transition: color 0.3s ease, background-color 0.3s ease, border-color 0.3s ease;
}

.c-btn:hover span,
.button-link:hover span {
    color: var(--garmont-gold) !important;
}

/* Underlined inline links — gold accent */
.link-underline {
    transition: color 0.3s ease;
}

.link-underline:hover {
    color: var(--garmont-gold) !important;
}

/* Social icons — gold accent on hover */
.social-icon a:hover {
    color: var(--garmont-gold) !important;
}

/* Section dividers — subtle gold */
.dividerOT {
    border-color: rgba(201, 169, 97, 0.2);
}

/* Stat numbers (Events Crafted, Years) — gold */
.about-number-title,
.facts-counter-number {
    color: var(--garmont-gold);
}

/* Section subheading underline — gold */
.section-subheading span::after {
    background-color: var(--garmont-gold);
}

/* Form inputs — gold focus ring */
#contact-form input:focus,
#contact-form select:focus,
#contact-form textarea:focus {
    border-color: var(--garmont-gold) !important;
    outline: none;
}

/* Hero tagline — already inline-styled, but extra safety */
.home-page-title + p {
    color: var(--garmont-gold);
}

/* Skill bar progress — gold */
.skillbar-bar {
    background-color: var(--garmont-gold) !important;
}

/* Service hover heading — gold */
.services-block:hover .service-heading,
.services-block:hover .service-number-title {
    color: var(--garmont-gold);
}

/* Portfolio hover overlay — slightly more gold tint */
.hover-effect {
    background-color: rgba(201, 169, 97, 0.15);
}

/* === Accessibility === */

/* Improve focus visibility for keyboard navigation */
a:focus-visible,
button:focus-visible,
input:focus-visible,
select:focus-visible,
textarea:focus-visible {
    outline: 2px solid var(--garmont-gold);
    outline-offset: 2px;
}

/* === Form result message === */
#form-result {
    margin-top: 20px;
    padding: 15px;
    border-radius: 4px;
    font-size: 14px;
    display: none;
}
#form-result.is-success {
    display: block;
    background: rgba(201, 169, 97, 0.15);
    color: #C9A961;
    border: 1px solid #C9A961;
}
#form-result.is-error {
    display: block;
    background: rgba(200, 60, 60, 0.1);
    color: #c83c3c;
    border: 1px solid #c83c3c;
}
```

- [ ] **Step 2: Reload and verify brand colors apply**

Reload `index.html`. Expected: hover states on links/buttons turn gold. Stat numbers (250, 8) are gold. Subheading underlines are gold. Form input borders turn gold on focus.

- [ ] **Step 3: Commit**

```bash
git -C c:/dev/garmont add garmont-site/css/garmont.css
git -C c:/dev/garmont commit -m "feat: apply Garmont gold accent palette via garmont.css"
```

---

## Task 15: Set up PHPMailer via Composer

**Files:**
- Create: `garmont-site/composer.json`
- Generate: `garmont-site/composer.lock`
- Generate: `garmont-site/vendor/`

- [ ] **Step 1: Verify Composer is installed**

Run: `composer --version`
Expected: Composer version 2.x.x

If missing, install from https://getcomposer.org/ before continuing.

- [ ] **Step 2: Create composer.json**

Write to `c:/dev/garmont/garmont-site/composer.json`:

```json
{
    "name": "garmont/website",
    "description": "Garmont Event Decoration website",
    "type": "project",
    "require": {
        "php": ">=8.0",
        "phpmailer/phpmailer": "^6.9"
    },
    "config": {
        "optimize-autoloader": true,
        "sort-packages": true
    }
}
```

- [ ] **Step 3: Install PHPMailer**

```powershell
cd c:/dev/garmont/garmont-site
composer install
```

Expected: `vendor/` folder created, `vendor/phpmailer/phpmailer/` exists, `composer.lock` generated.

- [ ] **Step 4: Verify vendor/ is gitignored**

Run: `git -C c:/dev/garmont status`
Expected: `composer.json` and `composer.lock` listed as new files. `vendor/` NOT listed.

- [ ] **Step 5: Commit composer files (not vendor/)**

```bash
git -C c:/dev/garmont add garmont-site/composer.json garmont-site/composer.lock
git -C c:/dev/garmont commit -m "feat: add PHPMailer dependency via Composer"
```

---

## Task 16: Create config.example.php and config.php

**Files:**
- Create: `garmont-site/config.example.php` (committed)
- Create: `garmont-site/config.php` (gitignored)

- [ ] **Step 1: Create config.example.php (committed, no real credentials)**

Write to `c:/dev/garmont/garmont-site/config.example.php`:

```php
<?php
/**
 * SMTP configuration template for Garmont contact form.
 *
 * 1. Copy this file to `config.php`
 * 2. Fill in real Hostinger SMTP credentials
 * 3. `config.php` is gitignored and will NEVER be committed
 *
 * On Hostinger:
 * - SMTP host: smtp.hostinger.com
 * - SMTP port: 465 (SSL) or 587 (TLS)
 * - SMTP user: a real mailbox on your domain (e.g. hello@garmontdecoration.com)
 * - SMTP pass: that mailbox's password (set in Hostinger Email panel)
 */

return [
    'smtp_host'  => 'smtp.hostinger.com',
    'smtp_port'  => 465,
    'smtp_user'  => 'hello@garmontdecoration.com',
    'smtp_pass'  => 'CHANGE_ME',
    'smtp_secure'=> 'ssl',          // 'ssl' for port 465, 'tls' for port 587
    'to_email'   => 'hello@garmontdecoration.com',
    'to_name'    => 'Garmont',
    'from_name'  => 'Garmont Website',
];
```

- [ ] **Step 2: Create config.php for local development (gitignored)**

Write to `c:/dev/garmont/garmont-site/config.php`:

```php
<?php
/**
 * LOCAL config — DO NOT COMMIT.
 * On production (Hostinger), replace CHANGE_ME with the real mailbox password.
 */

return [
    'smtp_host'  => 'smtp.hostinger.com',
    'smtp_port'  => 465,
    'smtp_user'  => 'hello@garmontdecoration.com',
    'smtp_pass'  => 'CHANGE_ME',
    'smtp_secure'=> 'ssl',
    'to_email'   => 'hello@garmontdecoration.com',
    'to_name'    => 'Garmont',
    'from_name'  => 'Garmont Website',
];
```

- [ ] **Step 3: Verify config.php is ignored by git**

Run: `git -C c:/dev/garmont status`
Expected: `config.example.php` listed as new file. `config.php` NOT listed (gitignored).

- [ ] **Step 4: Commit only config.example.php**

```bash
git -C c:/dev/garmont add garmont-site/config.example.php
git -C c:/dev/garmont commit -m "feat: add config.example.php template for SMTP"
```

---

## Task 17: Rewrite contact.php with PHPMailer, validation, and JSON response

**Files:**
- Modify: `garmont-site/contact.php`

- [ ] **Step 1: Write the new contact.php**

Overwrite `c:/dev/garmont/garmont-site/contact.php` with:

```php
<?php
/**
 * Garmont contact form handler.
 * - Validates input (server-side)
 * - Rejects honeypot submissions silently
 * - Sends email via Hostinger SMTP using PHPMailer
 * - Returns JSON for AJAX submission
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Honeypot: if `website` field is filled, this is a bot — silently succeed
if (!empty($_POST['website'] ?? '')) {
    echo json_encode(['success' => true]);
    exit;
}

// Load config
if (!file_exists(__DIR__ . '/config.php')) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server not configured']);
    exit;
}
$config = require __DIR__ . '/config.php';

// Load PHPMailer
require __DIR__ . '/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Collect and sanitize input
$name           = trim((string)($_POST['name'] ?? ''));
$email          = trim((string)($_POST['email'] ?? ''));
$phone          = trim((string)($_POST['phone'] ?? ''));
$event_type     = trim((string)($_POST['event_type'] ?? ''));
$event_date     = trim((string)($_POST['event_date'] ?? ''));
$event_location = trim((string)($_POST['event_location'] ?? ''));
$guest_count    = trim((string)($_POST['guest_count'] ?? ''));
$budget         = trim((string)($_POST['budget'] ?? ''));
$message        = trim((string)($_POST['message'] ?? ''));

// Validate required fields
$errors = [];
if ($name === '')        $errors[] = 'Name is required';
if ($email === '')       $errors[] = 'Email is required';
if ($event_type === '')  $errors[] = 'Event type is required';
if ($event_date === '')  $errors[] = 'Event date is required';
if ($message === '')     $errors[] = 'Message is required';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email address';
}

// Reject event dates in the past
if ($event_date !== '') {
    $eventTs = strtotime($event_date);
    if ($eventTs !== false && $eventTs < strtotime('today')) {
        $errors[] = 'Event date cannot be in the past';
    }
}

// Length limits
if (strlen($name) > 100)    $errors[] = 'Name too long';
if (strlen($email) > 200)   $errors[] = 'Email too long';
if (strlen($message) > 5000) $errors[] = 'Message too long';

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => implode('. ', $errors)]);
    exit;
}

// Build email body (htmlspecialchars escapes everything coming from user input)
$bodyHtml = '<h2>New quote request from Garmont website</h2>' .
    '<table style="border-collapse: collapse;">' .
    '<tr><td><strong>Name:</strong></td><td>' . htmlspecialchars($name) . '</td></tr>' .
    '<tr><td><strong>Email:</strong></td><td>' . htmlspecialchars($email) . '</td></tr>' .
    '<tr><td><strong>Phone:</strong></td><td>' . htmlspecialchars($phone ?: '-') . '</td></tr>' .
    '<tr><td><strong>Event type:</strong></td><td>' . htmlspecialchars($event_type) . '</td></tr>' .
    '<tr><td><strong>Event date:</strong></td><td>' . htmlspecialchars($event_date) . '</td></tr>' .
    '<tr><td><strong>Location:</strong></td><td>' . htmlspecialchars($event_location ?: '-') . '</td></tr>' .
    '<tr><td><strong>Guests:</strong></td><td>' . htmlspecialchars($guest_count ?: '-') . '</td></tr>' .
    '<tr><td><strong>Budget:</strong></td><td>' . htmlspecialchars($budget ?: '-') . '</td></tr>' .
    '</table>' .
    '<h3>Message</h3>' .
    '<p>' . nl2br(htmlspecialchars($message)) . '</p>';

$bodyText = "New quote request from Garmont website\n\n" .
    "Name: $name\n" .
    "Email: $email\n" .
    "Phone: " . ($phone ?: '-') . "\n" .
    "Event type: $event_type\n" .
    "Event date: $event_date\n" .
    "Location: " . ($event_location ?: '-') . "\n" .
    "Guests: " . ($guest_count ?: '-') . "\n" .
    "Budget: " . ($budget ?: '-') . "\n\n" .
    "Message:\n$message\n";

// Send via PHPMailer
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = $config['smtp_host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $config['smtp_user'];
    $mail->Password   = $config['smtp_pass'];
    $mail->SMTPSecure = $config['smtp_secure'];
    $mail->Port       = (int)$config['smtp_port'];
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom($config['smtp_user'], $config['from_name']);
    $mail->addAddress($config['to_email'], $config['to_name']);
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = 'Quote request: ' . $event_type . ' on ' . $event_date . ' (' . $name . ')';
    $mail->Body    = $bodyHtml;
    $mail->AltBody = $bodyText;

    $mail->send();

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    // Log the real error to PHP error log; don't expose to user
    error_log('[garmont contact form] ' . $mail->ErrorInfo);
    echo json_encode([
        'success' => false,
        'error'   => 'Could not send. Please call (437) 225-0529 or email hello@garmontdecoration.com.'
    ]);
}
```

- [ ] **Step 2: Verify PHP syntax**

Run: `php -l c:/dev/garmont/garmont-site/contact.php`
Expected: `No syntax errors detected in c:/dev/garmont/garmont-site/contact.php`

- [ ] **Step 3: Commit**

```bash
git -C c:/dev/garmont add garmont-site/contact.php
git -C c:/dev/garmont commit -m "feat: rewrite contact.php with PHPMailer, validation, honeypot, JSON response"
```

---

## Task 18: Add AJAX submission script with success/error UI (XSS-safe)

**Files:**
- Modify: `garmont-site/index.html` (add result div after form, add script before `</body>`)

- [ ] **Step 1: Add the result message div right after the form**

Find inside the contact modal in `garmont-site/index.html`:

```html
                                    </form>
                                </div><!-- contact form end -->
```

Replace with:

```html
                                    </form>
                                    <!-- Submission result message (styled in garmont.css) -->
                                    <div id="form-result" role="status" aria-live="polite"></div>
                                </div><!-- contact form end -->
```

- [ ] **Step 2: Add the AJAX submission script before closing `</body>`**

Find the line containing the closing `</body>` tag in `garmont-site/index.html`. Just BEFORE that line, insert:

```html
        <!-- Garmont contact form AJAX submit (uses textContent only — XSS-safe) -->
        <script>
        (function () {
            var form = document.getElementById('form');
            var result = document.getElementById('form-result');
            if (!form || !result) return;

            var submitBtn = document.getElementById('submit');
            var submitSpan = submitBtn ? submitBtn.querySelector('span') : null;
            var defaultBtnText = submitSpan ? submitSpan.textContent : 'Request Quote';

            function setResult(text, statusClass) {
                result.className = '';
                result.textContent = text;
                result.classList.add(statusClass);
            }

            function clearResult() {
                result.className = '';
                result.textContent = '';
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                clearResult();

                if (submitBtn) submitBtn.disabled = true;
                if (submitSpan) submitSpan.textContent = 'Sending...';

                var formData = new FormData(form);

                fetch('contact.php', {
                    method: 'POST',
                    body: formData
                })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (payload) {
                    if (payload.ok && payload.data && payload.data.success) {
                        setResult("Thanks! We'll get back to you within 24 hours.", 'is-success');
                        form.reset();
                    } else {
                        var msg = (payload.data && payload.data.error) ||
                            'Something went wrong. Please call (437) 225-0529 or email hello@garmontdecoration.com.';
                        setResult(msg, 'is-error');
                    }
                })
                .catch(function () {
                    setResult('Network error. Please call (437) 225-0529 or email hello@garmontdecoration.com.', 'is-error');
                })
                .finally(function () {
                    if (submitBtn) submitBtn.disabled = false;
                    if (submitSpan) submitSpan.textContent = defaultBtnText;
                });
            });
        })();
        </script>
```

**Security note:** This script uses `textContent` exclusively — never `innerHTML` — so there's no XSS risk even if the server returns malicious content in the error message. The server-side `contact.php` already sanitizes all user input with `htmlspecialchars`, but using `textContent` here is defense-in-depth.

- [ ] **Step 3: Test form submission flow manually**

Start a local PHP server:
```powershell
cd c:/dev/garmont/garmont-site
php -S localhost:8000
```

Open http://localhost:8000 in browser. Open Contact section → click "Request a Quote" → fill in form with valid data → submit.

Expected: button text changes to "Sending...", then either:
- (a) **Success path** (if SMTP creds work): green message "Thanks! We'll get back to you within 24 hours." appears below form, form resets
- (b) **Error path** (likely if SMTP placeholder password): red message with phone/email fallback appears

Both paths confirm the AJAX flow works; only (a) confirms SMTP works end-to-end (verify on Hostinger).

Test validation:
- Submit with empty Name → HTML5 prevents (browser focuses required field)
- Submit with invalid email → HTML5 catches
- Submit with past date → server returns "Event date cannot be in the past" in red

- [ ] **Step 4: Commit**

```bash
git -C c:/dev/garmont add garmont-site/index.html
git -C c:/dev/garmont commit -m "feat: AJAX form submission with XSS-safe success/error UI"
```

---

## Task 19: Add favicon placeholder

**Files:**
- Create: `garmont-site/favicon.ico`

- [ ] **Step 1: Copy existing logo as the placeholder favicon**

```powershell
Copy-Item "c:/dev/garmont/garmont-site/img/logo/garmont-logo-light.png" "c:/dev/garmont/garmont-site/favicon.ico"
```

Note: A `.png` renamed to `.ico` works in modern browsers but isn't a true ICO. For production, use https://favicon.io/ to generate a real `.ico` from the Garmont logo. This placeholder prevents the 404.

- [ ] **Step 2: Verify favicon loads**

Open `garmont-site/index.html` in browser. Expected: no 404 for `favicon.ico` in Network tab. Tab icon shows the placeholder.

- [ ] **Step 3: Commit**

```bash
git -C c:/dev/garmont add garmont-site/favicon.ico
git -C c:/dev/garmont commit -m "feat: add placeholder favicon"
```

---

## Task 20: End-to-end manual verification

**Files:** none (verification only)

- [ ] **Step 1: Start local PHP server**

```powershell
cd c:/dev/garmont/garmont-site
php -S localhost:8000
```

- [ ] **Step 2: Verify each section in Chrome**

Open http://localhost:8000 in Chrome. Check the following:

| Item | Expected |
|---|---|
| Page title in tab | "Garmont — Event Decoration in Kitchener, ON" |
| Hero left side | "Garmont." title, gold tagline "Event Decoration · Kitchener, ON", IG + FB icons, "Request a Quote" button |
| Hero slider | 4 slides rotating every ~5s with category labels (Birthdays, Baby Showers & Reveals, Weddings & Anniversaries, Themed Parties) |
| Click "Request a Quote" in hero | Scrolls smoothly to Contact section |
| About section | "About Garmont" heading, "Events Crafted: 250", "Years of Experience: 8" |
| Services section | 2x2 grid: Birthdays, Baby Showers & Reveals, Weddings & Anniversaries, Themed Parties |
| Portfolio section | "Portfolio" heading, 8-image grid |
| Click any portfolio image | PhotoSwipe lightbox opens with navigation arrows |
| Contact section | "Get a Quote" heading, Kitchener ON address, email link, click-to-call and click-to-text links |
| Click "Request a Quote" in contact | Modal opens with new form fields |
| Submit empty form | HTML5 blocks at first required field |
| Submit invalid email | HTML5 catches |
| Submit valid form (past date) | Server returns "Event date cannot be in the past" |
| Footer copyright | "Garmont Event Decoration © 2026 All Rights Reserved." |
| Browser console | No 404s, no JS errors |

- [ ] **Step 3: Verify responsive behavior**

In Chrome DevTools, toggle device toolbar. Test at:
- 375px (iPhone): split-screen collapses to single column, hero photo on top, content below
- 768px (iPad): split-screen visible, services stack 2-wide
- 1440px (Desktop): full split-screen layout

Expected: no horizontal scrollbars, no overlapping text, navigation works at all sizes.

- [ ] **Step 4: Verify click-to-call and click-to-text on mobile emulation**

In DevTools mobile mode, hover over `tel:+14372250529` link in Contact section. Expected: link target shows `tel:+14372250529` (would open dialer on real device).

Same for `sms:+14372250529`.

- [ ] **Step 5: Verify SEO meta tags**

In DevTools → Elements → `<head>`. Expected to see:
- `<title>Garmont — Event Decoration in Kitchener, ON</title>`
- `<meta name="description" content="Garmont creates unforgettable...">`
- `<meta property="og:title" content="Garmont — Event Decoration">`
- All other meta tags from Task 3

- [ ] **Step 6: Test in Firefox and Edge**

Open http://localhost:8000 in Firefox and Edge. Expected: same behavior as Chrome. No layout breaks. No console errors.

- [ ] **Step 7: Commit any final fixes**

If any issues found in steps 1-6, fix them in a new commit:
```bash
git -C c:/dev/garmont add garmont-site/
git -C c:/dev/garmont commit -m "fix: <describe the fix>"
```

If no issues, this task is complete with no commit.

---

## Task 21: Initial Git push to GitHub (PDAC95/garmont)

**Files:** none (Git operations only)

- [ ] **Step 1: Check Git remote**

Run: `git -C c:/dev/garmont remote -v`
Expected: shows `origin → https://github.com/PDAC95/garmont.git` (or similar).

If no remote configured:
```bash
git -C c:/dev/garmont remote add origin https://github.com/PDAC95/garmont.git
```

- [ ] **Step 2: Verify working tree is clean**

Run: `git -C c:/dev/garmont status`
Expected: "nothing to commit, working tree clean".

- [ ] **Step 3: Create and switch to feature branch**

```bash
git -C c:/dev/garmont checkout -b feat/initial-website
```

- [ ] **Step 4: Push to remote**

```bash
git -C c:/dev/garmont push -u origin feat/initial-website
```

Expected: push succeeds. GitHub URL printed.

- [ ] **Step 5: Open a Pull Request on GitHub**

Visit https://github.com/PDAC95/garmont/pulls → "New Pull Request" → compare `feat/initial-website` against `main` → create PR titled "Initial Garmont website from Fasty template".

- [ ] **Step 6: Pause for user review**

Stop here. Wait for the user to review the PR and either:
- Merge to main (then proceed to Task 22 for Hostinger deployment)
- Request changes (return to relevant task, fix, push again)

---

## Task 22: Deploy to Hostinger and configure SMTP

**Files:** none on local — operations on Hostinger

- [ ] **Step 1: Verify PR merged to main**

Check GitHub: https://github.com/PDAC95/garmont — `main` should now contain the website.

- [ ] **Step 2: Connect to Hostinger via File Manager or FTP**

Log into Hostinger panel → File Manager → navigate to `public_html/`.

- [ ] **Step 3: Upload site files**

Upload everything from `garmont-site/` to `public_html/`. Either:
- (a) Download a ZIP of the repo from GitHub → extract → upload contents
- (b) Use FTP client (FileZilla) to upload all files
- (c) Use Hostinger's Git Integration to deploy from the `main` branch automatically

DO NOT upload:
- `config.php` (will be created on server in step 4)
- `vendor/` (will be installed via SSH in step 5)
- `.git/`, `composer.phar`

DO upload:
- `index.html`, `contact.php`, `config.example.php`, `favicon.ico`
- `css/`, `js/`, `fonts/`, `img/`, `photoswipe/`
- `composer.json`, `composer.lock`
- `.gitignore`, `README.md`

- [ ] **Step 4: Create config.php on the server**

In Hostinger File Manager, copy `config.example.php` → `config.php`. Edit `config.php` and:
1. Set `smtp_user` to your real Hostinger mailbox (`hello@garmontdecoration.com`)
2. Set `smtp_pass` to that mailbox's password (set it in Hostinger → Emails panel first if not done)
3. Save

- [ ] **Step 5: Install PHPMailer on the server**

Option A — SSH (recommended):
```bash
ssh user@yourdomain.com
cd public_html
composer install --no-dev --optimize-autoloader
```

Option B — Upload vendor/ manually:
On local machine: `cd c:/dev/garmont/garmont-site && composer install --no-dev`
Then upload the resulting `vendor/` folder to Hostinger `public_html/vendor/`.

- [ ] **Step 6: Verify the site loads in production**

Visit `https://garmontdecoration.com` (or whichever domain). Expected: site loads identical to local preview.

- [ ] **Step 7: Send a test quote request from production**

Fill in the form with your own email. Submit. Expected:
- Green success message appears below form
- An email arrives at `hello@garmontdecoration.com` within 1-2 minutes with all submitted fields

If email doesn't arrive:
- Check Hostinger error log: File Manager → `error_log` in public_html
- Verify SMTP credentials in `config.php`
- Verify mailbox `hello@garmontdecoration.com` is created and has the password you set
- Try port 587 with `'smtp_secure' => 'tls'` instead of port 465

- [ ] **Step 8: Block direct access to config.php (extra hardening)**

Create `.htaccess` in `public_html/` (or append if it exists):

```apache
# Block direct access to PHP config files
<Files "config.php">
    Order allow,deny
    Deny from all
</Files>
<Files "config.example.php">
    Order allow,deny
    Deny from all
</Files>
```

- [ ] **Step 9: Confirm deployment complete**

Site is live, form works end-to-end, emails arrive. Mark this task done.

---

## Task 23: Final cleanup and documentation update

**Files:**
- Modify: `garmont-site/README.md` (add replaceable-asset checklist)

- [ ] **Step 1: Append replaceable-assets checklist to README**

Append to `c:/dev/garmont/garmont-site/README.md`:

```markdown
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
- `https://instagram.com/garmontdecoration`
- `https://facebook.com/garmontdecoration`
```

- [ ] **Step 2: Commit**

```bash
git -C c:/dev/garmont add garmont-site/README.md
git -C c:/dev/garmont commit -m "docs: add replaceable-assets checklist to README"
```

If working on `feat/initial-website` branch, push:
```bash
git -C c:/dev/garmont push origin feat/initial-website
```

If on `main`, push to main instead.

---

## Self-Review Notes

After writing this plan, I checked it against the spec:

**Coverage check:**
- ✅ Spec §1 Business Context → Task 12 (real phone/email/address)
- ✅ Spec §2 Goal → Tasks 1-23
- ✅ Spec §3 Approach (cleanup) → Task 1
- ✅ Spec §4 File Structure → Tasks 1, 2, 16, 19
- ✅ Spec §5.1 Hero → Tasks 4, 5, 6, 7
- ✅ Spec §5.2 About → Task 9
- ✅ Spec §5.3 Services → Task 10
- ✅ Spec §5.4 Portfolio → Task 11
- ✅ Spec §5.5 Contact → Tasks 12, 13
- ✅ Spec §5.6 Footer → Task 12 (copyright)
- ✅ Spec §6 Visual Design → Task 14
- ✅ Spec §7 Behavior & Interactions → Tasks 4, 12, 18
- ✅ Spec §8 Form Handler → Tasks 15, 16, 17
- ✅ Spec §9 SEO & Metadata → Task 3
- ✅ Spec §10 Error Handling → Tasks 17, 18
- ✅ Spec §11 Git Workflow → Task 21
- ✅ Spec §12 Acceptance Criteria → Task 20 (verification matrix)

**Placeholder scan:** No "TBD", "TODO", or vague directives. All code blocks are complete.

**Type consistency:** Filenames consistent across tasks (e.g., `hero-1-birthday.jpg` used identically in Tasks 7, 23). Form field names consistent between HTML (Task 13), PHP handler (Task 17), and AJAX script (Task 18). CSS class names for form result (`is-success`, `is-error`) consistent between Task 14 (CSS) and Task 18 (JS).
