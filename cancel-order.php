<?php
require_once 'config/config.php';

// Require login
requireLogin();

// Get order ID
$orderId = intval($_GET['order_id'] ?? 0);

if ($orderId <= 0) {
    flashMessage('danger', 'Invalid order ID.');
    redirect('cart.php');
}

// Get order details
$order = getOrderById($orderId, $_SESSION['user_id']);

if (!$order) {
    flashMessage('danger', 'Order not found.');
    redirect('cart.php');
}

// Only allow cancellation of pending orders
if ($order['order_status'] !== 'pending') {
    flashMessage('danger', 'This order cannot be cancelled.');
    redirect('payment.php?order_id=' . $orderId);
}

// Cancel the order
if (deleteRecord('orders', 'id = ? AND user_id = ?', [$orderId, $_SESSION['user_id']])) {
    // Also delete order items
    deleteRecord('order_items', 'order_id = ?', [$orderId]);
    
    logActivity('order_cancel', 'User cancelled order: ' . $order['order_number']);
    flashMessage('info', 'Order cancelled successfully.');
    redirect('cart.php');
} else {
    flashMessage('danger', 'Failed to cancel order. Please try again.');
    redirect('payment.php?order_id=' . $orderId);
}
?>
