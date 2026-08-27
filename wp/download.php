<?php
declare(strict_types=1);

// ===== 設定 =====
// ドキュメントルート外を推奨
$baseDir = __DIR__ . '/dl/';

// 例: download.php?f=whitepaper.mp4
$file = $_GET['f'] ?? '';

// ファイル名の最低限のバリデーション（ディレクトリトラバーサル対策）
if (!preg_match('/\A[a-zA-Z0-9_\-]+\.(mp4)\z/', $file)) {
  http_response_code(400);
  exit('Bad Request');
}

$path = realpath($baseDir . $file);
if ($path === false || strpos($path, realpath($baseDir)) !== 0 || !is_file($path)) {
  http_response_code(404);
  exit('Not Found');
}

// ダウンロードさせたい表示ファイル名（日本語OK）
$downloadName = $file;

// ===== ヘッダー =====
$filesize = filesize($path);
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . rawurlencode($downloadName) . '"; filename*=UTF-8\'\'' . rawurlencode($downloadName));
header('Content-Length: ' . $filesize);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// 出力バッファがあればクリア
while (ob_get_level()) {
  ob_end_clean();
}

// ===== 送信 =====
$fp = fopen($path, 'rb');
if ($fp === false) {
  http_response_code(500);
  exit('Server Error');
}
fpassthru($fp);
fclose($fp);
exit;
