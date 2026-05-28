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
        'error'   => 'Could not send. Please call (437) 225-0529 or email hello@garmontdecorations.ca.'
    ]);
}
