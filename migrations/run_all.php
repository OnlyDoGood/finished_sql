<?php
/**
 * Simple migration runner: executes all PHP migration files in `migrations/` in alphanumeric order.
 * Usage (CLI): php migrations/run_all.php
 */
if (php_sapi_name() !== 'cli') {
    echo "This script is intended to be run from the command line.\n";
}

$dir = __DIR__;
$files = scandir($dir);
$migrations = [];
foreach ($files as $f) {
    if ($f === '.' || $f === '..') continue;
    if ($f === basename(__FILE__)) continue;
    if (preg_match('/\.php$/i', $f)) {
        $migrations[] = $f;
    }
}

sort($migrations, SORT_STRING);
if (empty($migrations)) {
    echo "No migration files found in $dir\n";
    exit(0);
}

foreach ($migrations as $m) {
    echo "Running migration: $m\n";
    $path = $dir . DIRECTORY_SEPARATOR . $m;
    // run in separate process to avoid double-including DB config
    $cmd = PHP_BINARY . " " . escapeshellarg($path);
    passthru($cmd, $ret);
    if ($ret !== 0) {
        echo "Migration $m failed with exit code $ret\n";
        exit($ret);
    }
}

echo "All migrations completed.\n";
