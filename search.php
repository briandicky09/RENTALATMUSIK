<?php
require_once __DIR__ . '/config/database.php';
require_login();
header('Content-Type: application/json');

$q = trim($_GET['q'] ?? '');
$out = ['pelanggan'=>[], 'alat'=>[], 'transaksi'=>[]];
if ($q === '') { echo json_encode($out); exit; }

$like = '%' . addcslashes($q, '\\%_') . '%';
try {
  $s = $pdo->prepare("SELECT id,nama_lengkap,no_wa FROM pelanggan
      WHERE nama_lengkap LIKE ? ESCAPE '\\\\' OR no_wa LIKE ? ESCAPE '\\\\' OR no_identitas LIKE ? ESCAPE '\\\\' LIMIT 5");
  $s->execute([$like,$like,$like]);
  $out['pelanggan'] = $s->fetchAll();

  $s = $pdo->prepare("SELECT id,nama_alat,kategori,status FROM alat_musik
      WHERE nama_alat LIKE ? ESCAPE '\\\\' OR kategori LIKE ? ESCAPE '\\\\' LIMIT 5");
  $s->execute([$like,$like]);
  $out['alat'] = $s->fetchAll();

  $s = $pdo->prepare("SELECT r.id, p.nama_lengkap, a.nama_alat, r.status
      FROM rental r JOIN pelanggan p ON p.id=r.pelanggan_id
      JOIN alat_musik a ON a.id=r.alat_id
      WHERE p.nama_lengkap LIKE ? ESCAPE '\\\\' OR a.nama_alat LIKE ? ESCAPE '\\\\' OR r.status LIKE ? ESCAPE '\\\\'
      ORDER BY r.id DESC LIMIT 5");
  $s->execute([$like,$like,$like]);
  $out['transaksi'] = $s->fetchAll();
} catch (Throwable $e) {
  error_log('search.php query failed: ' . $e->getMessage());
  http_response_code(500);
  echo json_encode(['error' => 'Search query failed']);
  exit;
}
echo json_encode($out);
