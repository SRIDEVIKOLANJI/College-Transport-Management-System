<?php
require_once 'server.php';
require_login();

if (!empty($_GET['vehicle_id'])) {
    $vid = (int)$_GET['vehicle_id'];
    $files = $pdo->prepare("SELECT * FROM vehicle_files WHERE vehicle_id = ? ORDER BY uploaded_at DESC");
    $files->execute([$vid]);
    $list = $files->fetchAll();
    echo "<h3>Files for vehicle $vid</h3><ul>";
    foreach($list as $f) echo "<li><a href='".htmlspecialchars($f['file_path'])."' target='_blank'>".basename($f['file_path'])."</a></li>";
    echo "</ul><a href='vehicle_list.php'>Back</a>";
    exit;
}

if (!empty($_GET['driver_id'])) {
    $did = (int)$_GET['driver_id'];
    $files = $pdo->prepare("SELECT * FROM driver_files WHERE driver_id = ? ORDER BY uploaded_at DESC");
    $files->execute([$did]);
    $list = $files->fetchAll();
    echo "<h3>Files for driver $did</h3><ul>";
    foreach($list as $f) echo "<li><a href='".htmlspecialchars($f['file_path'])."' target='_blank'>".basename($f['file_path'])."</a></li>";
    echo "</ul><a href='driver_list.php'>Back</a>";
    exit;
}
