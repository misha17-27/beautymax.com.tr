<?php
declare(strict_types=1);

/*
 * Outgoing mail. Uses the SMTP server from Admin → Почта when one is set,
 * otherwise PHP mail(). Small built-in SMTP client: SSL (465), STARTTLS (587)
 * or plain, AUTH PLAIN / LOGIN. No external libraries.
 */

function mail_uses_smtp(): bool
{
    return setting('smtp_host') !== '';
}

/** Strips CR/LF so a value can never inject extra mail headers. */
function mail_header_safe(string $value): string
{
    return trim(str_replace(["\r", "\n", "\0"], ' ', $value));
}

function mail_encode_header(string $value): string
{
    $value = mail_header_safe($value);
    return preg_match('/[^\x20-\x7E]/', $value) ? '=?UTF-8?B?' . base64_encode($value) . '?=' : $value;
}

function mail_site_host(): string
{
    $host = (string) parse_url(setting('site_url'), PHP_URL_HOST);
    $host = preg_replace('/[^a-z0-9.-]/i', '', $host) ?: 'localhost';
    return preg_replace('/^www\./i', '', $host);
}

function mail_from_address(): string
{
    $from = setting('mail_from');
    if (filter_var($from, FILTER_VALIDATE_EMAIL)) {
        return $from;
    }
    if (filter_var(setting('smtp_user'), FILTER_VALIDATE_EMAIL)) {
        return setting('smtp_user');
    }
    return 'no-reply@' . mail_site_host();
}

/**
 * Sends a plain-text UTF-8 e-mail. Returns null on success or an error message.
 */
function send_mail(string $to, string $subject, string $text, string $replyTo = ''): ?string
{
    $to = mail_header_safe($to);
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return 'Неверный адрес получателя.';
    }
    $replyTo = filter_var(mail_header_safe($replyTo), FILTER_VALIDATE_EMAIL) ? mail_header_safe($replyTo) : '';
    $from = mail_from_address();
    $fromName = setting('mail_from_name') !== '' ? setting('mail_from_name') : setting('site_name');

    $headers = [
        'Date: ' . date('r'),
        'From: ' . mail_encode_header($fromName) . ' <' . $from . '>',
        'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . mail_site_host() . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
        'X-Mailer: BeautyMax',
    ];
    if ($replyTo !== '') {
        $headers[] = 'Reply-To: ' . $replyTo;
    }
    $body = rtrim(chunk_split(base64_encode(str_replace(["\r\n", "\r"], "\n", $text)), 76, "\r\n"));

    if (!mail_uses_smtp()) {
        $ok = @mail($to, mail_encode_header($subject), $body, implode("\r\n", $headers), '-f' . $from);
        return $ok ? null : 'Функция mail() на сервере не смогла отправить письмо. Настройте SMTP.';
    }

    $message = implode("\r\n", array_merge($headers, ['To: <' . $to . '>', 'Subject: ' . mail_encode_header($subject)]))
        . "\r\n\r\n" . $body;
    try {
        smtp_send($from, $to, $message);
        return null;
    } catch (Throwable $ex) {
        error_log('SMTP: ' . $ex->getMessage());
        return $ex->getMessage();
    }
}

function smtp_send(string $from, string $to, string $message): void
{
    $host = setting('smtp_host');
    $secure = setting('smtp_secure');
    $port = (int) setting('smtp_port') ?: ($secure === 'ssl' ? 465 : 587);
    if (!preg_match('/^[a-z0-9.-]+$/i', $host)) {
        throw new RuntimeException('Неверный адрес SMTP-сервера.');
    }
    $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'peer_name' => $host, 'SNI_enabled' => true]]);
    $remote = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $fp = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) {
        throw new RuntimeException("Не удалось подключиться к $host:$port" . ($errstr ? " ($errstr)" : '') . '.');
    }
    stream_set_timeout($fp, 20);

    $read = function () use ($fp): string {
        $data = '';
        while (($line = fgets($fp, 1024)) !== false) {
            $data .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        return $data;
    };
    $cmd = function (?string $line, array $expect, ?string $logAs = null) use ($fp, $read): string {
        if ($line !== null) {
            fwrite($fp, $line . "\r\n");
        }
        $resp = $read();
        if (!in_array((int) substr($resp, 0, 3), $expect, true)) {
            $what = $logAs ?? ($line === null ? 'подключение' : strtok($line, ' :'));
            throw new RuntimeException("SMTP-сервер отклонил «{$what}»: " . trim(mb_substr($resp, 0, 300)));
        }
        return $resp;
    };

    try {
        $cmd(null, [220]);
        $helo = mail_site_host();
        $ehlo = $cmd("EHLO $helo", [250]);
        if ($secure === 'tls') {
            $cmd('STARTTLS', [220]);
            $method = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT') ? STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT : 0);
            if (!@stream_socket_enable_crypto($fp, true, $method)) {
                throw new RuntimeException('Не удалось включить шифрование STARTTLS.');
            }
            $ehlo = $cmd("EHLO $helo", [250]);
        }
        $user = setting('smtp_user');
        if ($user !== '') {
            $pass = setting('smtp_pass');
            if (preg_match('/AUTH[ =][^\r\n]*PLAIN/i', $ehlo)) {
                $cmd('AUTH PLAIN ' . base64_encode("\0" . $user . "\0" . $pass), [235], 'вход (логин или пароль)');
            } else {
                $cmd('AUTH LOGIN', [334]);
                $cmd(base64_encode($user), [334], 'логин');
                $cmd(base64_encode($pass), [235], 'вход (логин или пароль)');
            }
        }
        $cmd("MAIL FROM:<$from>", [250], 'адрес отправителя');
        $cmd("RCPT TO:<$to>", [250, 251], 'адрес получателя');
        $cmd('DATA', [354]);
        // Body is base64, so no line can start with a dot; headers never do either.
        $cmd($message . "\r\n.", [250], 'письмо');
        try {
            $cmd('QUIT', [221]);
        } catch (Throwable) {
        }
    } finally {
        fclose($fp);
    }
}
