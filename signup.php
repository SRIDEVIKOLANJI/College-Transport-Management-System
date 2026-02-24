<?php
require_once 'server.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'staff';
    $institution_id = !empty($_POST['institution_id']) ? (int)$_POST['institution_id'] : null;

    if (!$name || !$email || !$password) {
        $error = "Please fill all required fields";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email already registered";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role,institution_id) VALUES (?,?,?,?,?)");
            $stmt->execute([$name,$email,$hash,$role,$institution_id]);
            header('Location: login.php?signup=1');
            exit;
        }
    }
}

$ins = $pdo->query("SELECT id, name FROM institutions ORDER BY name")->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Sign Up | KVIT Transport Management System</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        margin: 0;
        height: 100vh;
        background: url('kectran.jpeg') no-repeat center center fixed, 
                    linear-gradient(135deg, #4CAF50, #81C784);
        background-size: cover;
        position: relative;
    }

    body::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(76, 175, 80, 0.4); /* light green overlay */
        z-index: 0;
    }

    .signup-container {
        position: relative;
        z-index: 1;
        background: rgba(255, 255, 255, 0.95);
        width: 400px;
        border-radius: 15px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.2);
        padding: 30px 40px;
        text-align: center;
        margin: 60px auto;
    }

    h2 {
        color: #2e7d32;
        margin-bottom: 25px;
        font-weight: 600;
    }

    form {
        text-align: left;
    }

    label {
        font-weight: 600;
        color: #1b5e20;
    }

    input, select {
        width: 100%;
        padding: 10px;
        margin: 8px 0 16px 0;
        border: 1px solid #a5d6a7;
        border-radius: 8px;
        font-size: 15px;
        transition: 0.3s;
        background-color: #f9fff9;
    }

    input:focus, select:focus {
        border-color: #388e3c;
        box-shadow: 0 0 6px rgba(56,142,60,0.4);
        outline: none;
    }

    button {
        width: 100%;
        background-color: #43a047;
        color: white;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }

    button:hover {
        background-color: #2e7d32;
    }

    .error {
        color: red;
        font-size: 14px;
        margin-bottom: 10px;
        text-align: center;
    }

    .login-link {
        display: block;
        margin-top: 15px;
        color: #1b5e20;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
    }

    .login-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 480px) {
        .signup-container {
            width: 90%;
            padding: 25px;
        }
    }
</style>
</head>
<body>

<div class="signup-container">
    <h2>Sign Up</h2>
    <?php if(!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Name</label>
        <input name="name" required>

        <label>Email</label>
        <input name="email" type="email" required>

        <label>Password</label>
        <input name="password" type="password" required>

        <label>Role</label>
        <select name="role">
            <option value="staff">Staff</option>
            <option value="admin">Admin</option>
        </select>

        <label>Institution</label>
        <select name="institution_id">
            <option value="">-- Select Institution --</option>
            <?php foreach($ins as $i): ?>
                <option value="<?=htmlspecialchars($i['id'])?>"><?=htmlspecialchars($i['name'])?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Create Account</button>
    </form>

    <a class="login-link" href="login.php">Already have an account? Login</a>
</div>

</body>
</html>
