<?php
require_once '../config.php';
require_once '../functions.php';

// Если уже админ - редирект
if (isAuthenticated() && isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    header('Location: /admin/admin.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    
    if ($user && password_verify($password, $user['password'])) {
        if ($user['role'] == 'admin') {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            header('Location: /admin/admin.php');
            exit;
        } else {
            $error = 'У вас нет прав администратора';
        }
    } else {
        $error = 'Неверный email или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админку | MONOCHROME</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-form {
            background: white;
            padding: 40px;
            width: 360px;
            border: 1px solid #eaeaea;
        }
        h1 {
            font-size: 24px;
            font-weight: 300;
            letter-spacing: 2px;
            margin-bottom: 30px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            text-transform: uppercase;
            color: #404040;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #eaeaea;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: black;
        }
        button {
            width: 100%;
            padding: 12px;
            background: black;
            color: white;
            border: none;
            font-size: 14px;
            text-transform: uppercase;
            cursor: pointer;
        }
        button:hover {
            background: #262626;
        }
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        .back-link {
            margin-top: 20px;
            text-align: center;
        }
        .back-link a {
            color: #737373;
            text-decoration: none;
            font-size: 13px;
        }
        .back-link a:hover {
            color: black;
        }
    </style>
</head>
<body>
    <div class="login-form">
        <h1>ADMIN PANEL</h1>
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Войти</button>
        </form>
        <div class="back-link">
            <a href="/">← На сайт</a>
        </div>
    </div>
</body>
</html>