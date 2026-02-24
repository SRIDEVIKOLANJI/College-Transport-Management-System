<?php
require_once 'server.php';
require_login();

$instId = $_SESSION['institution_id'] ?? null;
$institutions = $pdo->query("SELECT id,name FROM institutions ORDER BY name")->fetchAll();

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $institution_id = ($_SESSION['role']=='admin' && !empty($_POST['institution_id'])) ? (int)$_POST['institution_id'] : $instId;
    if (!$institution_id) {
        $error = "Please select an institution.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO vehicles (institution_id, owner_name, vehicle_registration_no, vehicle_type, capacity, rc_expiry, insurance_expiry, permit_expiry, permit_district, pollution_expiry, chassis_no, engine_no, fastag_no, price, manufacturer, vehicle_no)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([
                $institution_id, $_POST['owner_name'] ?? null, $_POST['vehicle_registration_no'],
                $_POST['vehicle_type'] ?? '', (int)($_POST['capacity'] ?? 0),
                $_POST['rc_expiry'] ?: null, $_POST['insurance_expiry'] ?: null,
                $_POST['permit_expiry'] ?: null, $_POST['permit_district'] ?? null,
                $_POST['pollution_expiry'] ?: null, $_POST['chassis_no'] ?? null,
                $_POST['engine_no'] ?? null, $_POST['fastag_no'] ?? null,
                $_POST['price'] ?: null, $_POST['manufacturer'] ?? null,
                $_POST['vehicle_no'] ?? null
            ]);
            $vehicle_id = $pdo->lastInsertId();

            $uploadDir = __DIR__ . '/uploads/vehicles/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            if (!empty($_FILES['rc_file']['name'])) {
                $f = $_FILES['rc_file'];
                $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                $newName = 'rc_' . $vehicle_id . '_' . time() . '.' . $ext;
                if (move_uploaded_file($f['tmp_name'], $uploadDir . $newName)) {
                    $pdo->prepare("INSERT INTO vehicle_files (vehicle_id, file_path, file_type) VALUES (?,?,?)")
                        ->execute([$vehicle_id, 'uploads/vehicles/' . $newName, 'rc']);
                }
            }

            if (!empty($_FILES['vehicle_files'])) {
                foreach ($_FILES['vehicle_files']['name'] as $k => $name) {
                    if (empty($name)) continue;
                    $tmp = $_FILES['vehicle_files']['tmp_name'][$k];
                    $ext = pathinfo($name, PATHINFO_EXTENSION);
                    $newName = 'veh_' . $vehicle_id . '_' . $k . '_' . time() . '.' . $ext;
                    if (move_uploaded_file($tmp, $uploadDir . $newName)) {
                        $pdo->prepare("INSERT INTO vehicle_files (vehicle_id, file_path, file_type) VALUES (?,?,?)")
                            ->execute([$vehicle_id, 'uploads/vehicles/' . $newName, 'other']);
                    }
                }
            }

            $success = "✅ Vehicle added successfully!";
        } catch (Exception $e) {
            $error = "Error adding vehicle: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Add Vehicle | KVIT Transport System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f0fdf4;
    }
    header {
      background-color: #28a745;
      color: white;
      text-align: center;
      padding: 20px;
      font-size: 24px;
      font-weight: 600;
      letter-spacing: 0.5px;
    }
    .container {
      margin-top: 40px;
      max-width: 900px;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    label {
      font-weight: 500;
      color: #155724;
    }
    .btn-primary {
      background-color: #28a745;
      border: none;
    }
    .btn-primary:hover {
      background-color: #218838;
    }
    .btn-outline-success {
      border-color: #28a745;
      color: #28a745;
    }
    .btn-outline-success:hover {
      background-color: #28a745;
      color: white;
    }
    footer {
      text-align: center;
      margin-top: 50px;
      color: #6c757d;
    }
  </style>
</head>
<body>
<header>🚗 Add Vehicle</header>

<div class="container">
  <div class="card p-4">
    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <div class="row g-3">
        <?php if ($_SESSION['role'] == 'admin'): ?>
        <div class="col-md-6">
          <label>Institution</label>
          <select name="institution_id" class="form-select">
            <option value="">Select</option>
            <?php foreach($institutions as $i): ?>
              <option value="<?= $i['id'] ?>"><?= htmlspecialchars($i['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php endif; ?>

        <div class="col-md-6">
          <label>Vehicle Registration No</label>
          <input name="vehicle_registration_no" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label>Vehicle No</label>
          <input name="vehicle_no" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Owner Name</label>
          <input name="owner_name" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Vehicle Type</label>
          <select name="vehicle_type" class="form-select">
            <option>bus</option>
            <option>car</option>
            <option>bike</option>
            <option>tractor</option>
            <option>alumini car</option>
            <option>ambulance</option>
          </select>
        </div>

        <div class="col-md-6">
          <label>Capacity</label>
          <input type="number" name="capacity" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Manufacturer</label>
          <input name="manufacturer" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Price</label>
          <input type="number" step="0.01" name="price" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Chassis No</label>
          <input name="chassis_no" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Engine No</label>
          <input name="engine_no" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Fastag No</label>
          <input name="fastag_no" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Permit District</label>
          <input name="permit_district" class="form-control">
        </div>

        <div class="col-md-6">
          <label>RC Expiry</label>
          <input type="date" name="rc_expiry" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Insurance Expiry</label>
          <input type="date" name="insurance_expiry" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Permit Expiry</label>
          <input type="date" name="permit_expiry" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Pollution Expiry</label>
          <input type="date" name="pollution_expiry" class="form-control">
        </div>

        <div class="col-md-6">
          <label>RC File (PDF/Image)</label>
          <input type="file" name="rc_file" accept=".pdf,image/*" class="form-control">
        </div>

        <div class="col-md-6">
          <label>Other Files (Multiple)</label>
          <input type="file" name="vehicle_files[]" multiple class="form-control">
        </div>
      </div>

      <div class="d-flex justify-content-between mt-4">
        <a href="dashboard.php" class="btn btn-outline-success">← Back to Dashboard</a>
        <button type="submit" class="btn btn-primary px-4">Add Vehicle</button>
      </div>
    </form>
  </div>
</div>

<footer>
  <p>© <?= date('Y') ?> KVIT Trust | College Transport Management System</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
