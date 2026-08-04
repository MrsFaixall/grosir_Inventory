<?php

// Configure Laravel to write to Vercel's writable /tmp directory
$storagePath = '/tmp/storage';
if (!is_dir($storagePath)) {
    mkdir($storagePath, 0755, true);
    mkdir($storagePath . '/app', 0755, true);
    mkdir($storagePath . '/framework', 0755, true);
    mkdir($storagePath . '/framework/views', 0755, true);
    mkdir($storagePath . '/framework/cache', 0755, true);
    mkdir($storagePath . '/framework/sessions', 0755, true);
    mkdir($storagePath . '/logs', 0755, true);
}

// Override environment variables for serverless execution
putenv("VIEW_COMPILED_PATH={$storagePath}/framework/views");
putenv("CACHE_DIRECTORY={$storagePath}/framework/cache");
putenv("SESSION_DRIVER=cookie"); // Use cookie-based sessions for serverless statelessness
putenv("LOG_CHANNEL=stderr"); // Write logs to Vercel console logs

// Forward request to Laravel entrypoint
require __DIR__ . '/../public/index.php';
