<?php
require_once 'server.php';
require_login();

$instId = $_SESSION['institution_id'] ?? null;
$institutions = $pdo->query("SELECT id,name FROM institutions ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $institution_id = ($_SESSION['role']=='admin' && !empty($_POST['institution_id'])) ? (int)$_POST['institution_id'] : $instId;
    if (!$institution_id) {
        $error = "Please select an institution.";
    } else {
        $name = $_POST['name'];
        $dob = $_POST['dob'] ?: null;
        $aadhar = $_POST['aadhar_no'] ?: null;
        $license_no = $_POST['license_no'] ?: null;
        $transport_exp = $_POST['transport_license_expiry'] ?: null;
        $non_transport_exp = $_POST['non_transport_license_expiry'] ?: null;
        $pollution_exp = $_POST['pollution_test_expiry'] ?: null;
        $contact = $_POST['contact'] ?: null;

        $stmt = $pdo->prepare("INSERT INTO drivers (institution_id,name,dob,aadhar_no,license_no,transport_license_expiry,non_transport_license_expiry,pollution_test_expiry,contact) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$institution_id,$name,$dob,$aadhar,$license_no,$transport_exp,$non_transport_exp,$pollution_exp,$contact]);
        $driver_id = $pdo->lastInsertId();

        $uploadDir = __DIR__.'/uploads/drivers/';
        if (!is_dir($uploadDir)) mkdir($uploadDir,0755,true);

        // photo upload
        if (!empty($_FILES['photo']['name'])) {
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $newName = 'drv_'.$driver_id.'_photo_'.time().'.'.$ext;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir.$newName)) {
                $pdo->prepare("UPDATE drivers SET photo = ? WHERE id = ?")->execute(['uploads/drivers/'.$newName, $driver_id]);
            }
        }

        // multiple files upload
        if (!empty($_FILES['driver_files'])) {
            foreach ($_FILES['driver_files']['name'] as $k => $namef) {
                if (empty($namef)) continue;
                $tmp = $_FILES['driver_files']['tmp_name'][$k];
                $ext = pathinfo($namef, PATHINFO_EXTENSION);
                $newName = 'drv_'.$driver_id.'_'.$k.'_'.time().'.'.$ext;
                if (move_uploaded_file($tmp, $uploadDir.$newName)) {
                    $pdo->prepare("INSERT INTO driver_files (driver_id, file_path, file_type) VALUES (?,?,?)")
                        ->execute([$driver_id, 'uploads/drivers/'.$newName, 'other']);
                }
            }
        }

        header('Location: driver_list.php?added=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Add Driver | Transport System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #f0fdf4;
}
header {
  background-color: #007f3d;
  color: white;
  text-align: center;
  padding: 20px;
  font-size: 24px;
  font-weight: bold;
}
.container {
  max-width: 800px;
  margin-top: 40px;
}
.card {
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
label {
  font-weight: 600;
  color: #007f3d;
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
  margin-top: 40px;
  color: #666;
}
</style>
</head>
<body>
<header>👷‍♂️ Add Driver</header>

<div class="container">
  <div class="card p-4">
    <h3 class="text-success text-center mb-4">Driver Registration Form</h3>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <?php if($_SESSION['role']=='admin'): ?>
      <div class="mb-3">
        <label class="form-label">Institution</label>
        <select name="institution_id" class="form-select" required>
          <option value="">Select Institution</option>
          <?php foreach($institutions as $i): ?>
            <option value="<?= $i['id'] ?>"><?= htmlspecialchars($i['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Driver Name</label>
          <input type="text" name="name" class="form-control" placeholder="Enter driver name" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Date of Birth</label>
          <input type="date" name="dob" class="form-control">
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Aadhar Number</label>
          <input type="text" name="aadhar_no" class="form-control" placeholder="Enter Aadhar number">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">License Number</label>
          <input type="text" name="license_no" class="form-control" placeholder="Enter License number">
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Transport License Expiry</label>
          <input type="date" name="transport_license_expiry" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Non-Transport License Expiry</label>
          <input type="date" name="non_transport_license_expiry" class="form-control">
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Pollution Test Expiry</label>
          <input type="date" name="pollution_test_expiry" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Contact Number</label>
          <input type="text" name="contact" class="form-control" placeholder="Enter contact number">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Driver Photo</label>
        <input type="file" name="photo" accept="image/*" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Additional Files (License, Pollution, RC Copies)</label>
        <input type="file" name="driver_files[]" multiple class="form-control">
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-success">Add Driver</button>
      </div>
    </form>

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
