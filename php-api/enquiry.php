<?php
require __DIR__ . '/mailer.php';
kbc_require_post();
if (kbc_rate_limited('enquiry')) kbc_json_response(false, 'Too many requests. Please try again later.', 429);
$data = kbc_read_json_body();
kbc_check_honeypot($data);
$fields = [
    'full_name' => ['label' => 'Full Name', 'required' => true, 'max' => 120],
    'company_name' => ['label' => 'Company Name', 'required' => false, 'max' => 160],
    'email' => ['label' => 'Email Address', 'required' => true, 'max' => 160, 'email' => true],
    'phone' => ['label' => 'Phone Number', 'required' => false, 'max' => 40],
    'project_location' => ['label' => 'Project Location', 'required' => true, 'max' => 200],
    'project_type' => ['label' => 'Type of Project', 'required' => true, 'max' => 120],
    'project_description' => ['label' => 'Project Description', 'required' => true, 'max' => 3000],
    'preferred_contact' => ['label' => 'Preferred Contact Method', 'required' => true, 'max' => 40],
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
$id = kbc_save_submission('enquiry', $clean);
$lines = ["New project enquiry from the KEANE BUILDER CONSULTING LLC website.", '', 'Reference: ' . ($id ?? 'n/a'), ''];
foreach ($fields as $key => $meta) $lines[] = $meta['label'] . ': ' . ($clean[$key] !== '' ? $clean[$key] : '—');
$emailSent = kbc_send_notification('Project Enquiry — ' . $clean['full_name'], implode("\n", $lines), ['name' => $clean['full_name'], 'email' => $clean['email']]);
if (!$emailSent && $id === null) kbc_json_response(false, 'Unable to process your enquiry right now. Please email info@keanebuilderconsulting.com.', 500);
kbc_json_response(true, 'Thank you. Your project enquiry has been submitted. We will follow up shortly.');
