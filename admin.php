<?php
require_once '../config.php';
require_once '../functions.php';

// Проверка админа
if (!isAuthenticated() || $_SESSION['role'] != 'admin') {
    header('Location: /admin/admin-login.php');
    exit;
}

// Статистика
$orders_count = $db->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$pending_orders = $db->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")->fetch_assoc()['count'];
$users_count = $db->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$products_count = $db->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];

// Последние заказы
$recent_orders = $db->query("
    SELECT o.*, u.full_name, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель | MONOCHROME</title>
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
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border: 1px solid #eaeaea;
        }
        .stat-card h3 {
            font-size: 14px;
            font-weight: 400;
            color: #737373;
            margin-bottom: 10px;
        }
        .stat-number {
            font-size: 32px;
            font-weight: 300;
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
        .status {
            display: inline-block;
            padding: 4px 8px;
            font-size: 12px;
            border-radius: 2px;
        }
        .status.pending {
            background: #fff3e0;
            color: #e65100;
        }
        .status.completed {
            background: #e8f5e9;
            color: #2e7d32;
        }
        .status.cancelled {
            background: #ffebee;
            color: #c62828;
        }
        .btn {
            display: inline-block;
            padding: 6px 12px;
            background: black;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }
        .btn-sm {
            padding: 4px 8px;
            font-size: 11px;
        }
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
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
                <a href="/admin/admin.php" class="active">Дашборд</a>
                <a href="/admin/admin-orders.php">Заказы</a>
                <a href="/admin/admin-users.php">Пользователи</a>
                <a href="/">← На сайт</a>
            </div>
        </div>
        <div class="content">
            <div class="header">
                <h1>Дашборд</h1>
                <a href="/admin/admin-logout.php" class="logout-btn">Выйти</a>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Всего заказов</h3>
                    <div class="stat-number"><?php echo $orders_count; ?></div>
                </div>
                <div class="stat-card">
                    <h3>В обработке</h3>
                    <div class="stat-number"><?php echo $pending_orders; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Пользователей</h3>
                    <div class="stat-number"><?php echo $users_count; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Товаров</h3>
                    <div class="stat-number"><?php echo $products_count; ?></div>
                </div>
            </div>
            
            <h2 style="margin-bottom: 20px; font-weight: 400;">Последние заказы</h2>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>№ заказа</th>
                        <th>Клиент</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $recent_orders->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['full_name'] ?: $order['email']); ?></td>
                        <td><?php echo number_format($order['total_amount'], 0, ',', ' '); ?> ₽</td>
                        <td>
                            <span class="status <?php echo $order['status']; ?>">
                                <?php 
                                switch($order['status']) {
                                    case 'pending': echo 'В обработке'; break;
                                    case 'completed': echo 'Выполнен'; break;
                                    case 'cancelled': echo 'Отменен'; break;
                                    default: echo $order['status'];
                                }
                                ?>
                            </span>
                        </td>
                        <td><?php echo date('d.m.Y', strtotime($order['created_at'])); ?></td>
                        <td>
                            <a href="/admin/admin-order-view.php?id=<?php echo $order['id']; ?>" class="btn btn-sm">Просмотр</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>