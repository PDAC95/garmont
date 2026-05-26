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
