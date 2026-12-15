<?php

$viewCachePath = '/tmp/views';
if (!is_dir($viewCachePath)) {
    mkdir($viewCachePath, 0755, true);
}

putenv("VIEW_COMPILED_PATH={$viewCachePath}");
$_ENV['VIEW_COMPILED_PATH'] = $viewCachePath;
$_SERVER['VIEW_COMPILED_PATH'] = $viewCachePath;

require __DIR__ . '/../public/index.php';