<?php
require_once 'server.php';
require_login();

$where = '';
$params = [];
if ($_SESSION['role'] !== 'admin' && $_SESSION['institution_id']) {
    $where = " WHERE d.institution_id = ?";
    $params[] = $_SESSION['institution_id'];
}
$stmt = $pdo->prepare("SELECT d.*, i.name as institution_name FROM drivers d LEFT JOIN institutions i ON i.id=d.institution_id $where ORDER BY d.created_at DESC");
$stmt->execute($params);
$drivers = $stmt->fetchAll();

function drv_highlight($date) {
    if(!$date) return '';
    $d = new DateTime($date); 
    $now = new DateTime();
    $diff = (int)$now->diff($d)->format('%r%a');
    if ($diff < 0) return "class='text-danger fw-bold'";
    if ($diff <= 15) return "class='text-warning fw-bold'";
    return "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Driver List | Transport Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    background-color: #f0fdf4;
    font-family: 'Poppins', sans-serif;
  }
  .container {
    margin-top: 50px;
  }
  .card {
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-radius: 12px;
  }
  h2 {
    color: #0d6e1e;
    font-weight: 700;
  }
  .table thead {
    background-color: #198754;
    color: #fff;
  }
  .btn-success {
    background-color: #198754;
    border-color: #198754;
  }
  .btn-success:hover {
    background-color: #157347;
  }
  .table tbody tr:hover {
    background-color: #e9f9ee;
  }
  footer {
    text-align: center;
    margin-top: 40px;
    color: #6c757d;
  }
</style>
</head>
<body>

<div class="container">
  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2>Driver List</h2>
      <a href="add_driver.php" class="btn btn-success">+ Add Driver</a>
    </div>

    <?php if (empty($drivers)): ?>
      <div class="alert alert-warning text-center">No drivers found.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
          <thead>
            <tr>
              <th>ID</th>
              <th>Institution</th>
              <th>Name</th>
              <th>Contact</th>
              <th>Transport Expiry</th>
              <th>Non-Transport Expiry</th>
              <th>Pollution Expiry</th>
              <th>Photo</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($drivers as $d): ?>
            <tr>
              <td><?= $d['id'] ?></td>
              <td><?= htmlspecialchars($d['institution_name']) ?></td>
              <td><?= htmlspecialchars($d['name']) ?></td>
              <td><?= htmlspecialchars($d['contact']) ?></td>
              <td <?= drv_highlight($d['transport_license_expiry']) ?>><?= htmlspecialchars($d['transport_license_expiry']) ?></td>
              <td <?= drv_highlight($d['non_transport_license_expiry']) ?>><?= htmlspecialchars($d['non_transport_license_expiry']) ?></td>
              <td <?= drv_highlight($d['pollution_test_expiry']) ?>><?= htmlspecialchars($d['pollution_test_expiry']) ?></td>
              <td>
                <?php if ($d['photo']): ?>
                  <img src="<?= htmlspecialchars($d['photo']) ?>" width="60" height="60" class="rounded border">
                <?php else: ?>
                  <span class="text-muted">No Photo</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="download.php?driver_id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-primary">Files</a>
                <a href="delete.php?type=driver&id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this driver?')">Delete</a>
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
