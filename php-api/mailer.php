<?php
function kbc_config(): array {
    static $config = null;
    if ($config === null) $config = require __DIR__ . '/config.php';
    return $config;
}
function kbc_json_response(bool $ok, string $message, int $status = 200, array $extra = []): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode(array_merge(['success' => $ok, 'message' => $message], $extra));
    exit;
}
function kbc_read_json_body(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') return $_POST ?: [];
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : ($_POST ?: []);
}
function kbc_clean(string $value, int $max = 500): string {
    $value = trim(strip_tags($value));
    if (mb_strlen($value) > $max) $value = mb_substr($value, 0, $max);
    return $value;
}
function kbc_client_ip(): string { return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'; }
function kbc_rate_limited(string $bucket): bool {
    $limit = (int) (kbc_config()['rate_limit_per_hour'] ?? 10);
    if ($limit <= 0) return false;
    $dir = dirname(__DIR__) . '/submissions/.rate';
    if (!is_dir($dir)) @mkdir($dir, 0750, true);
    $ip = preg_replace('/[^a-zA-Z0-9\.\-_:]/', '_', kbc_client_ip());
    $file = $dir . '/' . $bucket . '_' . $ip . '.json';
    $now = time();
    $entries = [];
    if (is_file($file)) {
        $data = json_decode((string) file_get_contents($file), true);
        if (is_array($data)) $entries = array_values(array_filter($data, static fn($t) => is_int($t) && ($now - $t) < 3600));
    }
    if (count($entries) >= $limit) return true;
    $entries[] = $now;
    file_put_contents($file, json_encode($entries), LOCK_EX);
    return false;
}
function kbc_save_submission(string $type, array $payload): ?string {
    if (empty(kbc_config()['save_submissions'])) return null;
    $dir = dirname(__DIR__) . '/submissions';
    if (!is_dir($dir)) @mkdir($dir, 0750, true);
    $id = date('Ymd-His') . '-' . bin2hex(random_bytes(4));
    $path = $dir . '/' . $type . '-' . $id . '.json';
    file_put_contents($path, json_encode([
        'id' => $id, 'type' => $type, 'received_at' => date('c'),
        'ip' => kbc_client_ip(), 'payload' => $payload,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
    return $id;
}
function kbc_send_notification(string $subject, string $bodyText, array $replyTo = []): bool {
    $config = kbc_config();
    $sent = false;
    if (!empty($config['send_email']) && !empty($config['notification_email'])) {
        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'From: "' . addslashes($config['from_name'] ?? 'Website') . '" <' . ($config['from_email'] ?? 'noreply@localhost') . '>',
            'X-Mailer: KeaneBuilder-Forms/1.0',
        ];
        if (!empty($replyTo['email'])) {
            $headers[] = 'Reply-To: "' . addslashes($replyTo['name'] ?? $replyTo['email']) . '" <' . $replyTo['email'] . '>';
        }
        $sent = @mail($config['notification_email'], '=?UTF-8?B?' . base64_encode($subject) . '?=', $bodyText, implode("\r\n", $headers));
    }
    if (!empty($config['webhook_url'])) {
        $ch = curl_init($config['webhook_url']);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode(['subject' => $subject, 'body' => $bodyText, 'reply_to' => $replyTo]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
        ]);
        curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code >= 200 && $code < 300) $sent = true;
    }
    return $sent;
}
function kbc_require_post(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') kbc_json_response(false, 'Method not allowed.', 405);
}
function kbc_check_honeypot(array $data): void {
    $field = kbc_config()['honeypot_field'] ?? 'website_url';
    if (!empty($data[$field])) kbc_json_response(true, 'Thank you. Your message has been received.');
}
