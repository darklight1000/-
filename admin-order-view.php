<?php
require_once '../config.php';
require_once '../functions.php';

// Проверка админа
if (!isAuthenticated() || $_SESSION['role'] != 'admin') {
    header('Location: /admin/admin-login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: /admin/admin-orders.php');
    exit;
}

$order_id = (int)$_GET['id'];

// Получаем заказ
$order_query = $db->prepare("
    SELECT o.*, u.full_name, u.email, u.phone, u.address 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");
$order_query->bind_param("i", $order_id);
$order_query->execute();
$order = $order_query->get_result()->fetch_assoc();

if (!$order) {
    header('Location: /admin/admin-orders.php');
    exit;
}

// Получаем товары в заказе
$items_query = $db->prepare("
    SELECT oi.*, p.name, p.image, s.name as size_name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    LEFT JOIN sizes s ON oi.size_id = s.id
    WHERE oi.order_id = ?
");
$items_query->bind_param("i", $order_id);
$items_query->execute();
$items = $items_query->get_result();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказ #<?php echo $order_id; ?> | Админ-панель</title>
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
        .card {
            background: white;
            border: 1px solid #eaeaea;
            padding: 30px;
            margin-bottom: 30px;
        }
        .card h2 {
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eaeaea;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .info-item {
            margin-bottom: 15px;
        }
        .info-label {
            font-size: 12px;
            color: #737373;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .info-value {
            font-size: 16px;
        }
        .status {
            display: inline-block;
            padding: 6px 12px;
            font-size: 13px;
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
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th {
            text-align: left;
            padding: 12px 0;
            border-bottom: 1px solid #eaeaea;
            font-weight: 500;
            font-size: 13px;
        }
        .table td {
            padding: 15px 0;
            border-bottom: 1px solid #eaeaea;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: black;
            color: white;
            text-decoration: none;
            font-size: 13px;
            border: none;
            cursor: pointer;
            margin-right: 10px;
        }
        .btn-outline {
            background: white;
            color: black;
            border: 1px solid black;
        }
        .btn-danger {
            background: #c62828;
        }
        .btn-success {
            background: #2e7d32;
        }
        .back-link {
            margin-top: 20px;
            display: inline-block;
            color: #737373;
            text-decoration: none;
        }
        .back-link:hover {
            color: black;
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
                <h1>Заказ #<?php echo $order_id; ?></h1>
                <a href="/admin/admin-logout.php" class="logout-btn">Выйти</a>
            </div>
            
            <div class="card">
                <h2>Информация о заказе</h2>
                <div class="info-grid">
                    <div>
                        <div class="info-item">
                            <div class="info-label">Статус</div>
                            <div class="info-value">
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
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Дата заказа</div>
                            <div class="info-value"><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Сумма</div>
                            <div class="info-value"><?php echo number_format($order['total_amount'], 0, ',', ' '); ?> ₽</div>
                        </div>
                    </div>
                    <div>
                        <div class="info-item">
                            <div class="info-label">Клиент</div>
                            <div class="info-value"><?php echo htmlspecialchars($order['full_name'] ?: 'Не указано'); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value"><?php echo htmlspecialchars($order['email']); ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Телефон</div>
                            <div class="info-value"><?php echo htmlspecialchars($order['phone'] ?: 'Не указан'); ?></div>
                        </div>
                    </div>
                </div>
                <div class="info-item" style="margin-top: 20px;">
                    <div class="info-label">Адрес доставки</div>
                    <div class="info-value"><?php echo nl2br(htmlspecialchars($order['address'] ?: 'Не указан')); ?></div>
                </div>
                
                <div style="margin-top: 30px;">
                    <form method="POST" action="/admin/admin-order-update.php" style="display: inline;">
                        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                        <input type="hidden" name="action" value="update">
                        
                        <select name="status" style="padding: 10px; border: 1px solid #eaeaea; margin-right: 10px;">
                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>В обработке</option>
                            <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Выполнен</option>
                            <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Отменен</option>
                        </select>
                        
                        <button type="submit" class="btn">Обновить статус</button>
                    </form>
                    
                    <?php if ($order['status'] == 'pending'): ?>
                    <form method="POST" action="/admin/admin-order-update.php" style="display: inline;">
                        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                        <input type="hidden" name="action" value="cancel">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Отменить заказ? Товары вернутся в наличие.')">Отменить заказ</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card">
                <h2>Состав заказа</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Товар</th>
                            <th>Размер</th>
                            <th>Кол-во</th>
                            <th>Цена</th>
                            <th>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = 0;
                        while ($item = $items->fetch_assoc()): 
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo $item['size_name'] ?: '-'; ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo number_format($item['price'], 0, ',', ' '); ?> ₽</td>
                            <td><?php echo number_format($subtotal, 0, ',', ' '); ?> ₽</td>
                        </tr>
                        <?php endwhile; ?>
                        <tr style="font-weight: 600;">
                            <td colspan="4" style="text-align: right;">Итого:</td>
                            <td><?php echo number_format($total, 0, ',', ' '); ?> ₽</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <a href="/admin/admin-orders.php" class="back-link">← Вернуться к списку заказов</a>
        </div>
    </div>
</body>
</html>