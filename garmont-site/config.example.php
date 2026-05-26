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
