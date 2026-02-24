<?php
require_once 'server.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $institution_id = $_POST['institution_id'];
    $vehicle_no = $_POST['vehicle_no'];
    $rc_expiry = $_POST['rc_expiry'];

    // 📂 Folder for uploads
    $uploadDir = "uploads/vehicles/";
    $fileName = basename($_FILES["rc_file"]["name"]);
    $targetPath = $uploadDir . time() . "_" . $fileName;

    if (move_uploaded_file($_FILES["rc_file"]["tmp_name"], $targetPath)) {
        // ✅ Insert into database
        $stmt = $conn->prepare("INSERT INTO vehicles (institution_id, vehicle_no, rc_registration, rc_expiry) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $institution_id, $vehicle_no, $targetPath, $rc_expiry);
        $stmt->execute();
        echo "<script>alert('Vehicle added successfully!');</script>";
    } else {
        echo "<script>alert('File upload failed!');</script>";
    }
}
?>

<!-- Simple upload form -->
<form method="POST" enctype="multipart/form-data">
  <label>Institution ID:</label>
  <input type="text" name="institution_id" required><br>

  <label>Vehicle Number:</label>
  <input type="text" name="vehicle_no" required><br>

  <label>RC Expiry Date:</label>
  <input type="date" name="rc_expiry" required><br>

  <label>Upload RC File:</label>
  <input type="file" name="rc_file" required><br>

  <button type="submit">Add Vehicle</button>
</form>
