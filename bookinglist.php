<?php
require_once 'server.php';
require_login(); // Ensure this function checks if user is logged in

$instId = $_SESSION['institution_id'] ?? null;
$where = "";
$params = [];

// Restrict non-admin users to their institution
if ($_SESSION['role'] !== 'admin' && $instId) {
    $where = " WHERE b.institution_id = ?";
    $params[] = $instId;
}

// Prepare and execute SQL query
$stmt = $pdo->prepare("
    SELECT b.*, 
           v.vehicle_registration_no, 
           i.name AS institution_name, 
           u.name AS user_name
    FROM bookings b
    LEFT JOIN vehicles v ON v.id = b.vehicle_id
    LEFT JOIN institutions i ON i.id = b.institution_id
    LEFT JOIN users u ON u.id = b.user_id
    $where
    ORDER BY b.created_at DESC
");
$stmt->execute($params);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Function to display booking status
function booking_status($start, $end) {
    $today = new DateTime();
    $s = new DateTime($start);
    $e = new DateTime($end);

    if ($today < $s) return "<span class='badge bg-info'>Upcoming</span>";
    elseif ($today > $e) return "<span class='badge bg-danger'>Completed</span>";
    else return "<span class='badge bg-success'>Active</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking List | Transport Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background-color: #f0fdf4; font-family: 'Poppins', sans-serif; }
  .container { margin-top: 60px; }
  h2 { color: #0d6e1e; font-weight: 700; text-align: center; margin-bottom: 20px; }
  .table { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
  th { background-color: #198754; color: white; text-align: center; }
  td { text-align: center; vertical-align: middle; }
  .btn-success { background-color: #198754; border-color: #198754; }
  .btn-success:hover { background-color: #157347; }
  footer { text-align: center; margin-top: 40px; color: #6c757d; }
</style>
</head>
<body>

<div class="container">
  <h2>🚐 Vehicle Booking List</h2>

  <?php if (isset($_GET['booked'])): ?>
    <div class="alert alert-success text-center">✅ Vehicle booked successfully!</div>
  <?php endif; ?>

  <div class="text-end mb-3">
    <a href="book_vehicle.php" class="btn btn-success">+ New Booking</a>
  </div>

  <table class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>ID</th>
        <th>Institution</th>
        <th>Vehicle</th>
        <th>Booked By</th>
        <th>Purpose</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($bookings): ?>
        <?php foreach ($bookings as $b): ?>
          <tr>
            <td><?= $b['id'] ?></td>
            <td><?= htmlspecialchars($b['institution_name']) ?></td>
            <td><?= htmlspecialchars($b['vehicle_registration_no']) ?></td>
            <td><?= htmlspecialchars($b['user_name']) ?></td>
            <td><?= htmlspecialchars($b['purpose']) ?></td>
            <td><?= htmlspecialchars($b['start_date']) ?></td>
            <td><?= htmlspecialchars($b['end_date']) ?></td>
            <td><?= booking_status($b['start_date'], $b['end_date']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center text-muted">No bookings found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="text-center mt-3">
    <a href="dashboard.php" class="btn btn-outline-secondary">← Back to Dashboard</a>
  </div>
</div>

<footer>
  <p>© <?= date('Y') ?> KVIT Trust | College Transport Management System</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
