<?php
require_once '../config.php';
require_once '../functions.php';

// Проверка админа
if (!isAuthenticated() || $_SESSION['role'] != 'admin') {
    header('Location: /admin/admin-login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] != 'POST' || !isset($_POST['order_id'])) {
    header('Location: /admin/admin-orders.php');
    exit;
}

$order_id = (int)$_POST['order_id'];
$action = $_POST['action'] ?? '';

if ($action == 'update' && isset($_POST['status'])) {
    $new_status = $_POST['status'];
    
    // Получаем текущий статус
    $check = $db->prepare("SELECT status FROM orders WHERE id = ?");
    $check->bind_param("i", $order_id);
    $check->execute();
    $current = $check->get_result()->fetch_assoc();
    
    if ($current['status'] == 'pending' && $new_status == 'cancelled') {
        // При отмене возвращаем товары
        $items = $db->prepare("SELECT product_id, size_id, quantity FROM order_items WHERE order_id = ?");
        $items->bind_param("i", $order_id);
        $items->execute();
        $result = $items->get_result();
        
        while ($item = $result->fetch_assoc()) {
            if ($item['size_id']) {
                $update = $db->prepare("
                    UPDATE product_sizes 
                    SET quantity = quantity + ? 
                    WHERE product_id = ? AND size_id = ?
                ");
                $update->bind_param("iii", $item['quantity'], $item['product_id'], $item['size_id']);
                $update->execute();
            }
        }
    }
    
    // Обновляем статус
    $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    
    $_SESSION['message'] = "Статус заказа обновлен";
    
} elseif ($action == 'cancel') {
    // Отмена заказа с возвратом товаров
    $db->begin_transaction();
    
    try {
        // Возвращаем товары
        $items = $db->prepare("SELECT product_id, size_id, quantity FROM order_items WHERE order_id = ?");
        $items->bind_param("i", $order_id);
        $items->execute();
        $result = $items->get_result();
        
        while ($item = $result->fetch_assoc()) {
            if ($item['size_id']) {
                $update = $db->prepare("
                    UPDATE product_sizes 
                    SET quantity = quantity + ? 
                    WHERE product_id = ? AND size_id = ?
                ");
                $update->bind_param("iii", $item['quantity'], $item['product_id'], $item['size_id']);
                $update->execute();
            }
        }
        
        // Обновляем статус
        $status = 'cancelled';
        $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $order_id);
        $stmt->execute();
        
        $db->commit();
        $_SESSION['message'] = "Заказ отменен, товары возвращены";
        
    } catch (Exception $e) {
        $db->rollback();
        $_SESSION['error'] = "Ошибка при отмене заказа";
    }
}

header('Location: /admin/admin-order-view.php?id=' . $order_id);
exit;