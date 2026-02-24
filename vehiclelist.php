<?php
require_once 'server.php';
require_login();

$instFilter = $_GET['inst'] ?? null;
$where = "";
$params = [];

if ($_SESSION['role'] !== 'admin' && $_SESSION['institution_id']) {
    $where = " WHERE v.institution_id = ?";
    $params[] = $_SESSION['institution_id'];
} elseif ($instFilter) {
    $where = " WHERE v.institution_id = ?";
    $params[] = (int)$instFilter;
}

$stmt = $pdo->prepare("SELECT v.*, i.name AS institution_name FROM vehicles v 
    LEFT JOIN institutions i ON i.id = v.institution_id 
    $where ORDER BY v.created_at DESC");
$stmt->execute($params);
$vehicles = $stmt->fetchAll();

function highlight($date) {
    if (!$date) return '';
    $d = new DateTime($date);
    $now = new DateTime();
    $diff = (int)$now->diff($d)->format('%r%a');
    if ($diff < 0) return "table-danger"; // expired - red
    if ($diff <= 15) return "table-warning"; // expiring soon - orange
    return "table-success"; // valid - green
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Vehicle List | Transport System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #f0fdf4;
}
header {
  background-color: #007f3d;
  color: white;
  padding: 20px;
  text-align: center;
  font-weight: bold;
  font-size: 24px;
}
.container {
  margin-top: 40px;
}
.card {
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
.table th {
  background-color: #007f3d;
  color: white;
  text-align: center;
}
.table td {
  text-align: center;
  vertical-align: middle;
}
.btn-success {
  background-color: #007f3d;
  border: none;
}
.btn-success:hover {
  background-color: #00994d;
}
footer {
  text-align: center;
  margin-top: 30px;
  color: #666;
}
</style>
</head>
<body>
<header>🚍 Vehicle List</header>

<div class="container">
  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="text-success m-0">Registered Vehicles</h3>
      <a href="add_vehicle.php" class="btn btn-success">➕ Add New Vehicle</a>
    </div>

    <?php if (empty($vehicles)): ?>
      <div class="alert alert-info text-center">No vehicles found.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Institution</th>
              <th>Reg No</th>
              <th>Type</th>
              <th>Capacity</th>
              <th>RC Expiry</th>
              <th>Insurance Expiry</th>
              <th>Permit Expiry</th>
              <th>Pollution Expiry</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($vehicles as $v): ?>
            <tr>
              <td><?= $v['id'] ?></td>
              <td><?= htmlspecialchars($v['institution_name']) ?></td>
              <td><?= htmlspecialchars($v['vehicle_registration_no']) ?></td>
              <td><?= htmlspecialchars($v['vehicle_type']) ?></td>
              <td><?= htmlspecialchars($v['capacity']) ?></td>
              <td class="<?= highlight($v['rc_expiry']) ?>"><?= htmlspecialchars($v['rc_expiry']) ?></td>
              <td class="<?= highlight($v['insurance_expiry']) ?>"><?= htmlspecialchars($v['insurance_expiry']) ?></td>
              <td class="<?= highlight($v['permit_expiry']) ?>"><?= htmlspecialchars($v['permit_expiry']) ?></td>
              <td class="<?= highlight($v['pollution_expiry']) ?>"><?= htmlspecialchars($v['pollution_expiry']) ?></td>
              <td>
                <a href="download.php?vehicle_id=<?= $v['id'] ?>" class="btn btn-sm btn-outline-primary">📂 Files</a>
                <a href="booking.php?vehicle_id=<?= $v['id'] ?>" class="btn btn-sm btn-outline-success">🚌 Book</a>
                <a href="delete.php?type=vehicle&id=<?= $v['id'] ?>" onclick="return confirm('Are you sure to delete this vehicle?')" class="btn btn-sm btn-outline-danger">🗑 Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <div class="text-center mt-3">
      <a href="dashboard.php" class="btn btn-outline-secondary">← Back to Dashboard</a>
    </div>
  </div>
</div>

<footer>
  <p>© <?= date('Y') ?> KVIT Trust | College Transport Management System</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
