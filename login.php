<?php
require_once 'server.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['institution_id'] = $user['institution_id'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Invalid credentials";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Login | KVIT Transport Management System</title>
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
        background: rgba(76, 175, 80, 0.4); /* green overlay */
        z-index: 0;
    }

    .login-container {
        position: relative;
        z-index: 1;
        background: rgba(255, 255, 255, 0.95);
        width: 400px;
        border-radius: 15px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.2);
        padding: 30px 40px;
        text-align: center;
        margin: 80px auto;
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

    input {
        width: 100%;
        padding: 10px;
        margin: 8px 0 16px 0;
        border: 1px solid #a5d6a7;
        border-radius: 8px;
        font-size: 15px;
        transition: 0.3s;
        background-color: #f9fff9;
    }

    input:focus {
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

    .signup-link {
        display: block;
        margin-top: 15px;
        color: #1b5e20;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
    }

    .signup-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 480px) {
        .login-container {
            width: 90%;
            padding: 25px;
        }
    }
</style>
</head>
<body>

<div class="login-container">
    <h2>Login</h2>
    <?php if(!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Email</label>
        <input name="email" type="email" required>

        <label>Password</label>
        <input name="password" type="password" required>

        <button type="submit">Login</button>
    </form>

    <a class="signup-link" href="signup.php">Don’t have an account? Sign Up</a>
</div>

</body>
</html>
