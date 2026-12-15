<?php
declare(strict_types=1);

ini_set('session.use_strict_mode', '1');
session_start();
$id = $_GET['id'] ?? null;
if (!is_string($id) || !array_key_exists($id, $_SESSION['challenges'] ?? [])) {
    http_response_code(404);
    exit;
}

$fontCandidates = [
    getenv('CAPTCHA_FONT'),
    (getenv('WINDIR') ?: 'C:/Windows') . '/Fonts/arialbd.ttf',
    '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
    '/usr/share/fonts/dejavu-sans-fonts/DejaVuSans-Bold.ttf',
];
$font = null;
foreach ($fontCandidates as $path) {
    if (is_string($path) && is_file($path) && is_readable($path)) {
        $font = $path;
        break;
    }
}

if ($font === null || !function_exists('imagettftext')) {
    http_response_code(500);
    error_log('CAPTCHA requires GD with FreeType and a readable TrueType font.');
    exit;
}

$code = $_SESSION['challenges'][$id];
if ($code === null) {
    $alphabet = '23456789abcdefghjkmnpqrstuvwxyz';
    $code = '';
    for ($i = 0; $i < 5; $i++) {
        $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
}

$image = imagecreatefromjpeg(__DIR__ . '/noise.jpg');
$ink = imagecolorallocate($image, 28, 33, 23);
for ($i = 0; $i < strlen($code); $i++) {
    imagettftext($image, random_int(18, 20), random_int(-12, 12), 12 + $i * 40, 29, $ink, $font, $code[$i]);
}

$_SESSION['challenges'][$id] = $code;
session_write_close();
header('Content-Type: image/png');
header('Cache-Control: no-store');
imagepng($image);
