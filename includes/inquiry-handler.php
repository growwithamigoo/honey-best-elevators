<?php
/**
 * Honey Best Elevators — Inquiry & Quote Form Handler
 */

require_once __DIR__ . '/config.php';

function handle_inquiry_submission(): array {
    $result = [
        'submitted' => false,
        'success'   => false,
        'errors'    => [],
        'old'       => [
            'name'          => '',
            'phone'         => '',
            'email'         => '',
            'service_type'  => $_GET['service'] ?? 'New Elevator Installation',
            'elevator_type' => $_GET['product'] ?? 'Passenger Elevators',
            'floors'        => 'G+3 to G+5',
            'location'      => '',
            'message'       => ''
        ]
    ];

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['hb_inquiry_form'])) {
        return $result;
    }

    $result['submitted'] = true;

    // CSRF validation
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        $result['errors'][] = 'Your session expired. Please reload the page and try again.';
        return $result;
    }

    // Honeypot anti-spam check
    if (!empty($_POST['website_url'])) {
        $result['success'] = true;
        return $result;
    }

    // Sanitize inputs
    $fields = [
        'name'          => trim((string)($_POST['name'] ?? '')),
        'phone'         => trim((string)($_POST['phone'] ?? '')),
        'email'         => trim((string)($_POST['email'] ?? '')),
        'service_type'  => trim((string)($_POST['service_type'] ?? '')),
        'elevator_type' => trim((string)($_POST['elevator_type'] ?? '')),
        'floors'        => trim((string)($_POST['floors'] ?? '')),
        'location'      => trim((string)($_POST['location'] ?? '')),
        'message'       => trim((string)($_POST['message'] ?? '')),
    ];

    $result['old'] = $fields;

    // Validation
    if (mb_strlen($fields['name']) < 2) {
        $result['errors'][] = 'Please enter your full name.';
    }

    $digitsOnly = preg_replace('/\D+/', '', $fields['phone']);
    if (strlen($digitsOnly) < 10 || strlen($digitsOnly) > 13) {
        $result['errors'][] = 'Please enter a valid 10-digit mobile number.';
    }

    if ($fields['email'] !== '' && !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
        $result['errors'][] = 'Please provide a valid email address (or leave it blank).';
    }

    if (mb_strlen($fields['location']) < 2) {
        $result['errors'][] = 'Please mention your locality or area (e.g., Srinagar Colony, Vijayawada).';
    }

    if (!empty($result['errors'])) {
        return $result;
    }

    // Store lead locally in data/inquiries.json so inquiries are never lost
    $dataDir = dirname(__DIR__) . '/data';
    if (!is_dir($dataDir)) {
        @mkdir($dataDir, 0755, true);
    }

    $record = [
        'id'            => 'HBE-' . date('Ymd-His') . '-' . substr(bin2hex(random_bytes(2)), 0, 4),
        'submitted_at'  => date('c'),
        'name'          => $fields['name'],
        'phone'         => $fields['phone'],
        'email'         => $fields['email'],
        'service_type'  => $fields['service_type'],
        'elevator_type' => $fields['elevator_type'],
        'floors'        => $fields['floors'],
        'location'      => $fields['location'],
        'message'       => $fields['message'],
    ];

    $filePath = $dataDir . '/inquiries.json';
    $existing = [];
    if (file_exists($filePath)) {
        $decoded = json_decode((string)file_get_contents($filePath), true);
        if (is_array($decoded)) {
            $existing = $decoded;
        }
    }
    $existing[] = $record;
    @file_put_contents($filePath, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

    // Optional email dispatch on live hosting (fails gracefully in local dev)
    if (function_exists('mail') && !in_array($_SERVER['SERVER_NAME'] ?? 'localhost', ['localhost', '127.0.0.1'], true)) {
        $subject = 'New Website Inquiry (' . $record['id'] . ') — ' . $fields['service_type'];
        $body = "New Inquiry for " . SITE_NAME . "\n\n"
              . "Reference: {$record['id']}\n"
              . "Name: {$fields['name']}\n"
              . "Phone: {$fields['phone']}\n"
              . "Email: {$fields['email']}\n"
              . "Service: {$fields['service_type']}\n"
              . "Elevator Type: {$fields['elevator_type']}\n"
              . "Floors: {$fields['floors']}\n"
              . "Location: {$fields['location']}\n"
              . "Message:\n{$fields['message']}\n";
        $headers = "From: no-reply@honeybestelevators.com\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        @mail(SITE_EMAIL, $subject, $body, $headers);
    }

    $result['success'] = true;
    $result['reference_id'] = $record['id'];
    // Reset old fields after successful submit
    $result['old'] = [
        'name'          => '',
        'phone'         => '',
        'email'         => '',
        'service_type'  => 'New Elevator Installation',
        'elevator_type' => 'Passenger Elevators',
        'floors'        => 'G+3 to G+5',
        'location'      => '',
        'message'       => ''
    ];

    return $result;
}
