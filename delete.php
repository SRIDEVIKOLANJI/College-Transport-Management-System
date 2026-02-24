<?php
require_once 'server.php';
require_login();

$type = $_GET['type'] ?? '';
$id = (int)($_GET['id'] ?? 0);
if (!$type || !$id) exit('Invalid');

if ($type === 'vehicle') {
    // delete files
    $files = $pdo->prepare("SELECT file_path FROM vehicle_files WHERE vehicle_id = ?");
    $files->execute([$id]);
    foreach($files->fetchAll() as $f) { if(file_exists($f['file_path'])) @unlink($f['file_path']); }
    // delete DB rows
    $pdo->prepare("DELETE FROM vehicles WHERE id = ?")->execute([$id]);
    header('Location: vehicle_list.php?deleted=1'); exit;
}
if ($type === 'driver') {
    $files = $pdo->prepare("SELECT file_path FROM driver_files WHERE driver_id = ?");
    $files->execute([$id]);
    foreach($files->fetchAll() as $f) { if(file_exists($f['file_path'])) @unlink($f['file_path']); }
    $photo = $pdo->prepare("SELECT photo FROM drivers WHERE id = ?");
    $photo->execute([$id]);
    $p = $photo->fetchColumn();
    if ($p && file_exists($p)) @unlink($p);
    $pdo->prepare("DELETE FROM drivers WHERE id = ?")->execute([$id]);
    header('Location: driver_list.php?deleted=1'); exit;
}
