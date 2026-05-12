<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/includes/config.php';

function redirect_with_flash(string $type, string $text): void
{
    $_SESSION['contact_flash'] = ['type' => $type, 'text' => $text];
    header('Location: index.php#iletisim', true, 302);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php', true, 302);
    exit;
}

if (trim((string) ($_POST['hp_company'] ?? '')) !== '') {
    header('Location: index.php', true, 302);
    exit;
}

$csrf = (string) ($_POST['csrf_token'] ?? '');
$session_csrf = (string) ($_SESSION['csrf_token'] ?? '');
if ($session_csrf === '' || !hash_equals($session_csrf, $csrf)) {
    redirect_with_flash('error', 'Oturum doğrulanamadı. Lütfen sayfayı yenileyip tekrar deneyin.');
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || mb_strlen($name) > 120) {
    redirect_with_flash('error', 'Lütfen geçerli bir ad soyad girin.');
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect_with_flash('error', 'Lütfen geçerli bir e-posta adresi girin.');
}

if ($message === '' || mb_strlen($message) > 4000) {
    redirect_with_flash('error', 'Lütfen mesajınızı yazın (en fazla 4000 karakter).');
}

$safeName = preg_replace("/[\r\n]+/", ' ', $name);
$subject = 'Web sitesi iletişim: ' . $safeName;
$body = "Gönderen: {$name}\nE-posta: {$email}\n\n" . $message;
$host = $_SERVER['SERVER_NAME'] ?? 'localhost';
$headers = [
    'MIME-Version: 1.0',
    'Content-type: text/plain; charset=UTF-8',
    'From: ' . $site_name . ' <noreply@' . $host . '>',
    'Reply-To: ' . $email,
    'X-Mailer: PHP/' . PHP_VERSION,
];

$to = $contact_recipient;
$sent = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));

if ($sent) {
    redirect_with_flash('success', 'Teşekkürler! Mesajınız alındı. En kısa sürede dönüş yapacağım.');
}

redirect_with_flash(
    'error',
    'E-posta sunucusu şu an gönderimi tamamlayamadı. Lütfen bariscandasci1@gmail.com üzerinden veya doğrudan e-posta ile ulaşın.'
);
