<?php
require_once 'server.php';
require_login();

if ($_SESSION['role'] !== 'admin') {
    echo "Only admin can add institutions";
    exit;
}

$msg = $err = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $short_code = trim($_POST['short_code'] ?? '');

    if ($name) {
        $stmt = $pdo->prepare("INSERT INTO institutions (name, short_code) VALUES (?, ?)");
        $stmt->execute([$name, $short_code]);
        $msg = "✅ Institution added successfully!";
    } else {
        $err = "❌ Please enter the institution name.";
    }
}

$institutions = $pdo->query("SELECT * FROM institutions ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Institution | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f0fdf4;
      font-family: 'Poppins', sans-serif;
    }
    .container {
      margin-top: 50px;
      max-width: 750px;
    }
    .card {
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      border-radius: 12px;
      border: none;
    }
    h2 {
      color: #28a745;
      font-weight: 600;
    }
    .btn-primary {
      background-color: #28a745;
      border-color: #28a745;
    }
    .btn-primary:hover {
      background-color: #218838;
      border-color: #218838;
    }
    .table th {
      background-color: #28a745;
      color: white;
      text-align: center;
    }
    .table td {
      text-align: center;
      vertical-align: middle;
    }
    footer {
      text-align: center;
      margin-top: 50px;
      color: #6c757d;
    }
    .alert-success {
      background-color: #d4edda;
      color: #155724;
    }
    .alert-danger {
      background-color: #f8d7da;
      color: #721c24;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="card p-4">
      <h2 class="text-center mb-4">Add New Institution</h2>

      <?php if ($msg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
      <?php elseif ($err): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
      <?php endif; ?>

      <form method="post" class="mb-4">
        <div class="mb-3">
          <label class="form-label fw-semibold">Institution Name</label>
          <input type="text" name="name" class="form-control" placeholder="Enter institution name" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Short Code (optional)</label>
          <input type="text" name="short_code" class="form-control" placeholder="Enter short code">
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">Add Institution</button>
      </form>

      <h4 class="text-success mt-4">Existing Institutions</h4>
      <?php if (empty($institutions)): ?>
        <p class="text-muted">No institutions added yet.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-bordered mt-3 align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Short Code</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($institutions as $index => $i): ?>
              <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($i['name']) ?></td>
                <td><?= htmlspecialchars($i['short_code']) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>

      <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-outline-success">← Back to Dashboard</a>
      </div>
    </div>
  </div>

  <footer>
    <p>© <?= date('Y') ?> KVIT Trust | College Transport Management System</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
