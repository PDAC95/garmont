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
 * - SMTP user: a real mailbox on your domain (e.g. hello@garmontdecorations.ca)
 * - SMTP pass: that mailbox's password (set in Hostinger Email panel)
 *
 * Note: smtp_user/from_email is the sender (must exist as a real mailbox on
 * the domain). to_email is the inbox that receives quote submissions and can
 * be different from the sender.
 */

return [
    'smtp_host'  => 'smtp.hostinger.com',
    'smtp_port'  => 465,
    'smtp_user'  => 'hello@garmontdecorations.ca',
    'smtp_pass'  => 'CHANGE_ME',
    'smtp_secure'=> 'ssl',          // 'ssl' for port 465, 'tls' for port 587
    'to_email'   => 'nanny@garmontdecorations.ca',
    'to_name'    => 'Garmont',
    'from_name'  => 'Garmont Website',
];
