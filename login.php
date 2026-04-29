<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = "Please enter both username and password.";
    } else {
        // Basic login flow: store username in session. Replace with real authentication when ready.
        $_SESSION['username'] = $username;
        header('Location: dashboard.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Car Wash Login</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            background: #ffffff;
            width: 320px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            text-align: center;
        }

        .login-box h2 {
            margin-bottom: 20px;
            color: #0f172a;
        }

        .login-box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
        }

        .login-box input:focus {
            border-color: #2563eb;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .login-box button:hover {
            background: #1d4ed8;
        }

        .error {
            color: red;
            margin-top: 10px;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #2563eb;
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="logo">Car Wash System</div>

    <h2>Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
</div>

</body>
</html>