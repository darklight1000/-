<?php
require_once '../config.php';
require_once '../functions.php';

// Проверка админа
if (!isAuthenticated() || $_SESSION['role'] != 'admin') {
    header('Location: /admin/admin-login.php');
    exit;
}

$status_filter = $_GET['status'] ?? 'all';

$sql = "SELECT o.*, u.full_name, u.email FROM orders o JOIN users u ON o.user_id = u.id";
if ($status_filter != 'all') {
    $sql .= " WHERE o.status = '$status_filter'";
}
$sql .= " ORDER BY o.created_at DESC";

$orders = $db->query($sql);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказы | Админ-панель</title>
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
        .filters {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        .filter-btn {
            padding: 8px 16px;
            background: white;
            border: 1px solid #eaeaea;
            color: #404040;
            text-decoration: none;
            font-size: 13px;
        }
        .filter-btn.active {
            background: black;
            color: white;
            border-color: black;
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
                <a href="/admin/admin-orders.php" class="active">Заказы</a>
                <a href="/admin/admin-users.php">Пользователи</a>
                <a href="/">← На сайт</a>
            </div>
        </div>
        <div class="content">
            <div class="header">
                <h1>Управление заказами</h1>
                <a href="/admin/admin-logout.php" class="logout-btn">Выйти</a>
            </div>
            
            <div class="filters">
                <a href="/admin/admin-orders.php?status=all" class="filter-btn <?php echo $status_filter == 'all' ? 'active' : ''; ?>">Все</a>
                <a href="/admin/admin-orders.php?status=pending" class="filter-btn <?php echo $status_filter == 'pending' ? 'active' : ''; ?>">В обработке</a>
                <a href="/admin/admin-orders.php?status=completed" class="filter-btn <?php echo $status_filter == 'completed' ? 'active' : ''; ?>">Выполненные</a>
                <a href="/admin/admin-orders.php?status=cancelled" class="filter-btn <?php echo $status_filter == 'cancelled' ? 'active' : ''; ?>">Отмененные</a>
            </div>
            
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
                    <?php if ($orders->num_rows == 0): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #737373;">
                            Заказы не найдены
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php while ($order = $orders->fetch_assoc()): ?>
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
                        <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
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