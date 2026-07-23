<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// ==========================================
// تحديد إذا كان الموقع على InfinityFree
// ==========================================
$isInfinityFree = strpos(__DIR__, '/htdocs/') !== false;

// ==========================================
// مسار ملف bootstrap
// ==========================================
if ($isInfinityFree) {
    // ===== InfinityFree =====
    $app = require_once __DIR__.'/../htdocs/bootstrap/app.php';
} else {
    // ===== Localhost أو استضافات تانية =====
    $app = require_once __DIR__.'/../bootstrap/app.php';
}

// ==========================================
// تنفيذ التطبيق
// ==========================================
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::capture();

$response = $kernel->handle($request);

$response->send();

$kernel->terminate($request, $response);
