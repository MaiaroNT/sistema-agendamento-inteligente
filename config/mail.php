<?php

$config = [
    'enabled' => filter_var(getenv('MAIL_ENABLED') ?: false, FILTER_VALIDATE_BOOLEAN),
    'host' => getenv('MAIL_HOST') ?: 'smtp.gmail.com',
    'port' => (int) (getenv('MAIL_PORT') ?: 465),
    'encryption' => getenv('MAIL_ENCRYPTION') ?: 'ssl',
    'username' => getenv('MAIL_USERNAME') ?: '',
    'password' => getenv('MAIL_PASSWORD') ?: '',
    'from_email' => getenv('MAIL_FROM_EMAIL') ?: (getenv('MAIL_USERNAME') ?: ''),
    'from_name' => getenv('MAIL_FROM_NAME') ?: 'FilaClin',
    'app_url' => getenv('APP_URL') ?: 'http://localhost/sistema-agendamento/public',
    'timeout' => 20,
];

$localConfig = ROOT_PATH . '/config/mail.local.php';

if (file_exists($localConfig)) {
    $config = array_replace($config, require $localConfig);
}

return $config;
