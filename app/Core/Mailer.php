<?php

namespace App\Core;

use RuntimeException;

class Mailer
{
    public static function isEnabled(): bool
    {
        $config = self::config();

        return (bool) ($config['enabled'] ?? false);
    }

    public static function appUrl(string $path): string
    {
        $config = self::config();

        return rtrim($config['app_url'] ?? '', '/') . '/' . ltrim($path, '/');
    }

    public static function send(string $to, string $subject, string $body): void
    {
        $config = self::config();

        if (empty($config['enabled'])) {
            return;
        }

        foreach (['host', 'port', 'username', 'password', 'from_email'] as $key) {
            if (empty($config[$key])) {
                throw new RuntimeException('Configuração de e-mail incompleta: ' . $key . '.');
            }
        }

        $socket = self::connect($config);

        try {
            self::expect($socket, [220]);
            self::command($socket, 'EHLO localhost', [250]);

            if (($config['encryption'] ?? '') === 'tls') {
                self::command($socket, 'STARTTLS', [220]);

                if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    throw new RuntimeException('Não foi possível iniciar TLS no SMTP.');
                }

                self::command($socket, 'EHLO localhost', [250]);
            }

            self::command($socket, 'AUTH LOGIN', [334]);
            self::command($socket, base64_encode($config['username']), [334]);
            self::command($socket, base64_encode($config['password']), [235]);
            self::command($socket, 'MAIL FROM:<' . $config['from_email'] . '>', [250]);
            self::command($socket, 'RCPT TO:<' . $to . '>', [250, 251]);
            self::command($socket, 'DATA', [354]);

            fwrite($socket, self::message($config, $to, $subject, $body) . "\r\n.\r\n");
            self::expect($socket, [250]);
            self::command($socket, 'QUIT', [221]);
        } finally {
            fclose($socket);
        }
    }

    private static function config(): array
    {
        return require ROOT_PATH . '/config/mail.php';
    }

    private static function connect(array $config)
    {
        $transport = ($config['encryption'] ?? '') === 'ssl' ? 'ssl://' : '';
        $target = $transport . $config['host'] . ':' . $config['port'];
        $socket = @stream_socket_client($target, $errno, $error, (int) ($config['timeout'] ?? 20));

        if (!$socket) {
            throw new RuntimeException('Não foi possível conectar ao SMTP: ' . $error);
        }

        stream_set_timeout($socket, (int) ($config['timeout'] ?? 20));

        return $socket;
    }

    private static function command($socket, string $command, array $expectedCodes): string
    {
        fwrite($socket, $command . "\r\n");

        return self::expect($socket, $expectedCodes);
    }

    private static function expect($socket, array $expectedCodes): string
    {
        $response = '';

        while (($line = fgets($socket, 515)) !== false) {
            $response .= $line;

            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }

        $code = (int) substr($response, 0, 3);

        if (!in_array($code, $expectedCodes, true)) {
            throw new RuntimeException('Resposta SMTP inesperada: ' . trim($response));
        }

        return $response;
    }

    private static function message(array $config, string $to, string $subject, string $body): string
    {
        $fromName = self::encodedHeader($config['from_name'] ?? 'FilaClin');
        $subject = self::encodedHeader($subject);
        $body = str_replace(["\r\n", "\r"], "\n", $body);
        $body = preg_replace('/^\./m', '..', $body);
        $body = str_replace("\n", "\r\n", $body);

        $headers = [
            'From: ' . $fromName . ' <' . $config['from_email'] . '>',
            'To: <' . $to . '>',
            'Subject: ' . $subject,
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ];

        return implode("\r\n", $headers) . "\r\n\r\n" . $body;
    }

    private static function encodedHeader(string $value): string
    {
        return '=?UTF-8?B?' . base64_encode($value) . '?=';
    }
}
