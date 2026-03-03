<?php
require_once '../config.php';
require_once '../functions.php';

// Проверка админа
if (!isAuthenticated() || $_SESSION['role'] != 'admin') {
    header('Location: /admin/admin-login.php');
    exit;
}

$users = $db->query("SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пользователи | Админ-панель</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f5;
        }
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: white;
            border-right: 1px solid #eaeaea;
        }
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid #eaeaea;
        }
        .sidebar-header h2 {
            font-size: 18px;
            font-weight: 500;
            letter-spacing: 2px;
        }
        .sidebar-menu {
            padding: 20px 0;
        }
        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: #404040;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
        }
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #f5f5f5;
            color: black;
            border-left: 3px solid black;
        }
        .content {
            flex: 1;
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 24px;
            font-weight: 300;
        }
        .logout-btn {
            padding: 8px 16px;
            background: black;
            color: white;
            text-decoration: none;
            font-size: 13px;
        }
        .table {
            background: white;
            border: 1px solid #eaeaea;
            width: 100%;
            border-collapse: collapse;
        }
        .table th {
            text-align: left;
            padding: 15px;
            border-bottom: 1px solid #eaeaea;
            font-weight: 500;
            font-size: 13px;
        }
        .table td {
            padding: 15px;
            border-bottom: 1px solid #eaeaea;
            font-size: 14px;
        }
        .role-badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 12px;
            border-radius: 2px;
        }
        .role-badge.admin {
            background: black;
            color: white;
        }
        .role-badge.user {
            background: #f5f5f5;
            color: #404040;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>MONOCHROME</h2>
            </div>
            <div class="sidebar-menu">
                <a href="/admin/admin.php">Дашборд</a>
                <a href="/admin/admin-orders.php">Заказы</a>
                <a href="/admin/admin-users.php" class="active">Пользователи</a>
                <a href="/">← На сайт</a>
            </div>
        </div>
        <div class="content">
            <div class="header">
                <h1>Пользователи</h1>
                <a href="/admin/admin-logout.php" class="logout-btn">Выйти</a>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Телефон</th>
                        <th>Роль</th>
                        <th>Дата регистрации</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['full_name'] ?: '-'); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone'] ?: '-'); ?></td>
                        <td>
                            <span class="role-badge <?php echo $user['role']; ?>">
                                <?php echo $user['role'] == 'admin' ? 'Админ' : 'Пользователь'; ?>
                            </span>
                        </td>
                        <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>