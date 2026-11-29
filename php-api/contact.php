<?php
require __DIR__ . '/mailer.php';
kbc_require_post();
if (kbc_rate_limited('contact')) kbc_json_response(false, 'Too many requests. Please try again later.', 429);
$data = kbc_read_json_body();
kbc_check_honeypot($data);
$fields = [
    'full_name' => ['label' => 'Name', 'required' => true, 'max' => 120],
    'email' => ['label' => 'Email', 'required' => true, 'max' => 160, 'email' => true],
    'subject' => ['label' => 'Subject', 'required' => true, 'max' => 160],
    'message' => ['label' => 'Message', 'required' => true, 'max' => 3000],
];
$clean = []; $errors = [];
foreach ($fields as $key => $meta) {
    $value = kbc_clean((string) ($data[$key] ?? ''), $meta['max']);
    if ($meta['required'] && $value === '') { $errors[] = $meta['label'] . ' is required.'; continue; }
    if (!empty($meta['email']) && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.'; continue;
    }
    $clean[$key] = $value;
}
if ($errors) kbc_json_response(false, implode(' ', $errors), 422);
$id = kbc_save_submission('contact', $clean);
$lines = ["New contact message from the KEANE BUILDER CONSULTING LLC website.", '', 'Reference: ' . ($id ?? 'n/a'), ''];
foreach ($fields as $key => $meta) $lines[] = $meta['label'] . ': ' . ($clean[$key] !== '' ? $clean[$key] : '—');
$emailSent = kbc_send_notification('Contact Form — ' . $clean['subject'], implode("\n", $lines), ['name' => $clean['full_name'], 'email' => $clean['email']]);
if (!$emailSent && $id === null) kbc_json_response(false, 'Unable to process your message right now. Please email info@keanebuilderconsulting.com.', 500);
kbc_json_response(true, 'Thank you. Your message has been sent. We will get back to you soon.');
