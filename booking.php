<?php
require_once 'server.php';
require_login();

$instId = $_SESSION['institution_id'] ?? null;

// fetch all vehicles for the institution (admin sees all)
$vehiclesQuery = "SELECT v.id, v.vehicle_registration_no, v.vehicle_type, i.name as institution_name 
                  FROM vehicles v 
                  LEFT JOIN institutions i ON i.id=v.institution_id";
$params = [];

if ($_SESSION['role'] !== 'admin' && $instId) {
    $vehiclesQuery .= " WHERE v.institution_id = ?";
    $params[] = $instId;
}

$stmt = $pdo->prepare($vehiclesQuery);
$stmt->execute($params);
$vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$vehiclesByType = [];
foreach ($vehicles as $v) {
    $vehiclesByType[$v['vehicle_type']][] = $v;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_id = (int)$_POST['vehicle_id'];
    $purpose = $_POST['purpose'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // get institution_id for selected vehicle
    $inst = $pdo->prepare("SELECT institution_id FROM vehicles WHERE id = ?");
    $inst->execute([$vehicle_id]);
    $row = $inst->fetch();
    $institution_id = $row ? $row['institution_id'] : $instId;

    $stmt = $pdo->prepare("INSERT INTO bookings (institution_id, vehicle_id, user_id, purpose, start_date, end_date) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$institution_id, $vehicle_id, $_SESSION['user_id'], $purpose, $start_date, $end_date]);

    header('Location: booking_list.php?booked=1');
    exit;
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Book Vehicle</title>
<style>
body {
    font-family: "Segoe UI", sans-serif;
    background-color: #eaf7ed;
    margin: 0;
    padding: 0;
}
.container {
    width: 400px;
    background: white;
    padding: 25px;
    margin: 80px auto;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #146c43;
}
label {
    font-weight: bold;
    color: #146c43;
    display: block;
    margin-top: 10px;
}
select, input, textarea {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
button {
    background: #198754;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 15px;
    width: 100%;
    font-size: 16px;
}
button:hover {
    background: #146c43;
}
.note {
    text-align: center;
    color: red;
    margin-top: 10px;
    font-weight: bold;
}
</style>
<script>
function filterVehicles() {
    const type = document.getElementById("vehicle_type").value;
    const all = document.querySelectorAll(".vehicle-option");
    all.forEach(opt => {
        opt.style.display = (opt.dataset.type === type || type === "") ? "block" : "none";
    });
    document.getElementById("vehicle_id").value = "";
}
</script>
</head>
<body>
<div class="container">
<h2>Book a Vehicle</h2>

<form method="post">
  <label>Select Vehicle Type:</label>
  <select id="vehicle_type" onchange="filterVehicles()">
      <option value="">-- Select Vehicle Type --</option>
      <option value="Bus">Bus</option>
      <option value="Car">Car</option>
      <option value="Bike">Bike</option>
  </select>

  <label>Select Vehicle (Bus / Car / Bike):</label>
  <select name="vehicle_id" id="vehicle_id" required>
      <option value="">-- Select Vehicle --</option>
      <?php foreach ($vehicles as $v): ?>
          <option class="vehicle-option"
                  data-type="<?=htmlspecialchars($v['vehicle_type'])?>"
                  value="<?=$v['id']?>"
                  style="display:none;">
              <?=htmlspecialchars(strtoupper($v['vehicle_type']))?> - <?=htmlspecialchars($v['vehicle_registration_no'])?> (<?=htmlspecialchars($v['institution_name'])?>)
          </option>
      <?php endforeach; ?>
  </select>

  <label>Purpose:</label>
  <textarea name="purpose" placeholder="Enter the reason for booking" required></textarea>

  <label>Start Date:</label>
  <input type="date" name="start_date" required>

  <label>End Date:</label>
  <input type="date" name="end_date" required>

  <button type="submit">Book Now</button>
</form>

<?php if(empty($vehicles)): ?>
  <p class="note">⚠️ No vehicles found for your institution. Please contact admin.</p>
<?php endif; ?>

</div>
</body>
</html>
