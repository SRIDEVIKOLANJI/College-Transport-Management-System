<?php
require_once 'server.php';
require_login();

$uid = $_SESSION['user_id'];
$role = $_SESSION['role'];
$instId = $_SESSION['institution_id'] ?? null;

// scope condition
$scope = "";
$params = [];
if ($role !== 'admin' && $instId) {
    $scope = " WHERE institution_id = ?";
    $params[] = $instId;
}

// counts
$totalVehiclesStmt = $pdo->prepare("SELECT COUNT(*) as c FROM vehicles $scope");
$totalVehiclesStmt->execute($params);
$totalVehicles = $totalVehiclesStmt->fetchColumn();

$totalDriversStmt = $pdo->prepare("SELECT COUNT(*) as c FROM drivers $scope");
$totalDriversStmt->execute($params);
$totalDrivers = $totalDriversStmt->fetchColumn();

// upcoming expiries
$query = "
SELECT v.*, i.name AS institution_name,
  LEAST(
    COALESCE(DATEDIFF(v.rc_expiry, CURDATE()),99999),
    COALESCE(DATEDIFF(v.insurance_expiry, CURDATE()),99999),
    COALESCE(DATEDIFF(v.permit_expiry, CURDATE()),99999),
    COALESCE(DATEDIFF(v.pollution_expiry, CURDATE()),99999)
  ) AS days_left
FROM vehicles v
LEFT JOIN institutions i ON i.id = v.institution_id
";
if ($scope) {
    $query .= " WHERE v.institution_id = ? AND (
        (v.rc_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY))
        OR (v.insurance_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY))
        OR (v.permit_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY))
        OR (v.pollution_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY))
    )";
    $upStmt = $pdo->prepare($query);
    $upStmt->execute($params);
} else {
    $query .= " WHERE (
        (v.rc_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY))
        OR (v.insurance_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY))
        OR (v.permit_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY))
        OR (v.pollution_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY))
    )";
    $upStmt = $pdo->query($query);
}
$expiringVehicles = $upStmt->fetchAll();

// driver expiries
$drvQuery = "SELECT d.*, i.name AS institution_name,
  LEAST(
    COALESCE(DATEDIFF(d.transport_license_expiry, CURDATE()),99999),
    COALESCE(DATEDIFF(d.non_transport_license_expiry, CURDATE()),99999),
    COALESCE(DATEDIFF(d.pollution_test_expiry, CURDATE()),99999)
  ) AS days_left
FROM drivers d
LEFT JOIN institutions i ON i.id = d.institution_id
";
if ($scope) {
    $drvQuery .= " WHERE d.institution_id = ? AND (
      d.transport_license_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY)
      OR d.non_transport_license_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY)
      OR d.pollution_test_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY)
    )";
    $drvStmt = $pdo->prepare($drvQuery);
    $drvStmt->execute($params);
} else {
    $drvQuery .= " WHERE (
      d.transport_license_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY)
      OR d.non_transport_license_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY)
      OR d.pollution_test_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 15 DAY)
    )";
    $drvStmt = $pdo->query($drvQuery);
}
$expiringDrivers = $drvStmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Dashboard</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  margin: 0;
  background: url('kectran.jpeg') no-repeat center center fixed;
  background-size: cover;
  position: relative;
  min-height: 100vh;
}

/* Removed only the background overlay */
body::before {
  content: none;
}

header {
  position: relative;
  z-index: 1;
  background-color: rgba(0,127,61,0.95);
  color: white;
  padding: 20px;
  text-align: center;
  font-size: 28px;
  font-weight: bold;
  box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
.container {
  position: relative;
  z-index: 1;
  padding: 40px;
  max-width: 1000px;
  margin: auto;
}
.card {
  background-color: rgba(255, 255, 255, 0.92);
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15);
  margin-bottom: 25px;
}
.card h3 {
  color: #007f3d;
  border-bottom: 2px solid #00a651;
  padding-bottom: 5px;
}
.card ul {
  list-style-type: none;
  padding: 0;
}
.card ul li {
  background: #e8f6ee;
  margin: 5px 0;
  padding: 8px 10px;
  border-radius: 5px;
  color: #1b5e20;
}
a.btn {
  display: inline-block;
  background-color: #007f3d;
  color: white;
  padding: 10px 15px;
  border-radius: 6px;
  text-decoration: none;
  margin: 5px 8px 5px 0;
  transition: background 0.3s;
}
a.btn:hover {
  background-color: #00a651;
}
</style>
</head>
<body>

<header>🚍 Transport Management Dashboard</header>
<div class="container">

<div class="card">
  <h2>Welcome, <?=htmlspecialchars($_SESSION['name'])?></h2>
  <p>Total Vehicles: <strong><?=$totalVehicles?></strong> | Total Drivers: <strong><?=$totalDrivers?></strong></p>
</div>

<div class="card">
  <h3>Alerts — Expiring Within 15 Days</h3>
  <?php if(empty($expiringVehicles) && empty($expiringDrivers)): ?>
    <p>No upcoming expiries.</p>
  <?php else: ?>
    <ul>
      <?php foreach($expiringVehicles as $v): ?>
        <li>[Vehicle] <strong><?=htmlspecialchars($v['vehicle_registration_no'])?></strong> (<?=$v['institution_name']?>)
        — expires in <?=$v['days_left']?> days.</li>
      <?php endforeach; ?>
      <?php foreach($expiringDrivers as $d): ?>
        <li>[Driver] <strong><?=htmlspecialchars($d['name'])?></strong> (<?=$d['institution_name']?>)
        — expires in <?=$d['days_left']?> days.</li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div>

<div class="card">
  <a href="vehicleadd.php" class="btn">➕ Add Vehicle</a>
  <a href="vehiclelist.php" class="btn">🚗 Vehicle List</a>
  <a href="driveradd.php" class="btn">👨‍✈️ Add Driver</a>
  <a href="driverlist.php" class="btn">🧾 Driver List</a>
  <a href="booking.php" class="btn">🚌 Make Booking</a>
  <a href="bookinglist.php" class="btn">📋 Booking List</a>
</div>

</div>
</body>
</html>
