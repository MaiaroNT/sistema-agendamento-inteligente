<?php

$config = [
    'debug' => filter_var(getenv('APP_DEBUG') ?: false, FILTER_VALIDATE_BOOLEAN),
];

$localConfig = ROOT_PATH . '/config/app.local.php';

if (file_exists($localConfig)) {
    $config = array_replace($config, require $localConfig);
}

return $config;
