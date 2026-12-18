<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/storage.php';
require_once __DIR__ . '/includes/receipt_template.php';

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$refId = strtoupper(clean_text($_POST['reference_id'] ?? '', 32));
$email = strtolower(clean_text($_POST['email'] ?? '', 120));

if ($refId === '' || preg_match('/^[A-Z]{2,6}-\d{4}-[A-F0-9]{4,10}$/', $refId) !== 1) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Please enter a valid Application Reference ID (e.g., JITD-2026-A1B2C3).']);
    exit;
}

if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Please enter the email address used during registration.']);
    exit;
}

$record = find_application($refId, $email);
if ($record === null) {
    http_response_code(404);
    echo json_encode([
        'ok' => false,
        'message' => 'No matching application found. Please verify your Reference ID and Email Address.',
    ]);
    exit;
}

echo json_encode([
    'ok'           => true,
    'reference_id' => $record['reference_id'],
    'receipt_html' => render_receipt_html($record),
], JSON_UNESCAPED_UNICODE);
