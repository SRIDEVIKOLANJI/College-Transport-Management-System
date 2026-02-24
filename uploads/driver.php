<?php
require_once 'server.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $institution_id = $_POST['institution_id'];
    $name = $_POST['name'];
    $license_no = $_POST['license_no'];
    $contact = $_POST['contact'];

    $uploadDir = "uploads/drivers/";
    $fileName = basename($_FILES["photo"]["name"]);
    $targetPath = $uploadDir . time() . "_" . $fileName;

    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetPath)) {
        $stmt = $conn->prepare("INSERT INTO drivers (institution_id, name, license_no, contact, photo) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $institution_id, $name, $license_no, $contact, $targetPath);
        $stmt->execute();
        echo "<script>alert('Driver added successfully!');</script>";
    } else {
        echo "<script>alert('Upload failed!');</script>";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
  <label>Institution ID:</label>
  <input type="text" name="institution_id" required><br>

  <label>Driver Name:</label>
  <input type="text" name="name" required><br>

  <label>License Number:</label>
  <input type="text" name="license_no" required><br>

  <label>Contact Number:</label>
  <input type="text" name="contact" required><br>

  <label>Driver Photo:</label>
  <input type="file" name="photo" required><br>

  <button type="submit">Add Driver</button>
</form>
