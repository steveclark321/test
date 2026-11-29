<?php
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = rawurldecode($uri ?: '/');
$path = rtrim($uri, '/') ?: '/';
$routes = [
    '/' => 'index.php',
    '/about' => 'about.php',
    '/services' => 'services.php',
    '/gallery' => 'gallery.php',
    '/our-approach' => 'approach.php',
    '/project-enquiries' => 'enquiries.php',
    '/contact' => 'contact.php',
    '/privacy-policy' => 'privacy.php',
    '/terms' => 'terms.php',
    '/api/enquiry' => 'php-api/enquiry.php',
    '/api/contact' => 'php-api/contact.php',
];
if (preg_match('#^/(index|about|services|gallery|approach|enquiries|contact|privacy|terms)\.php$#', $path, $m)) {
    $map = [
        'index' => '/',
        'about' => '/about',
        'services' => '/services',
        'gallery' => '/gallery',
        'approach' => '/our-approach',
        'enquiries' => '/project-enquiries',
        'contact' => '/contact',
        'privacy' => '/privacy-policy',
        'terms' => '/terms',
    ];
    $target = $map[$m[1]] ?? '/';
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . $target . ($qs !== '' ? '?' . $qs : ''), true, 301);
    return true;
}
if (isset($routes[$path])) { require __DIR__ . '/' . $routes[$path]; return true; }
$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file)) return false;
http_response_code(404);
header('Content-Type: text/html; charset=UTF-8');
echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Page Not Found</title><link rel="stylesheet" href="/assets/css/styles.css"></head><body><main class="section container"><h1>Page Not Found</h1><p><a class="btn btn-copper" href="/">Return Home</a></p></main></body></html>';
return true;
