<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/OrderModel.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // izinkan request dari folder user
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        echo json_encode(['status' => 'error', 'message' => 'Data tidak valid']);
        exit;
    }
    $db = new Database();
    $conn = $db->connect();
    $orderModel = new OrderModel($conn);

    $orderData = [
        'customer_id' => $data['customer_id'],
        'field_id' => $data['field_id'],
        'order_date' => $data['order_date'] ?? date('Y-m-d'),
        'status' => $data['status'] ?? 'pending',
        'details' => $data['details'] ?? []
    ];

    $orderModel->create($orderData);

    echo json_encode(['status' => 'success', 'message' => 'Pemesanan berhasil disimpan']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
