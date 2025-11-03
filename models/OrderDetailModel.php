<?php
class OrderDetailModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    // ✅ Ambil semua detail dari 1 order
    public function getByOrderId($orderId) {
        $sql = "SELECT od.*, f.name AS field_name, f.price 
                FROM order_details od
                JOIN fields f ON od.field_id = f.id
                WHERE od.order_id = :order_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':order_id' => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Tambah detail order
    public function create($data) {
        $sql = "INSERT INTO order_details (order_id, field_id, quantity, subtotal) 
                VALUES (:order_id, :field_id, :quantity, :subtotal)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':order_id' => $data['order_id'],
            ':field_id' => $data['field_id'],
            ':quantity' => $data['quantity'],
            ':subtotal' => $data['subtotal']
        ]);
    }

    // ✅ Update detail order
    public function update($data) {
        $sql = "UPDATE order_details 
                SET field_id = :field_id, 
                    quantity = :quantity, 
                    subtotal = :subtotal 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':field_id' => $data['field_id'],
            ':quantity' => $data['quantity'],
            ':subtotal' => $data['subtotal'],
            ':id'       => $data['id']
        ]);
    }

    // ✅ Hapus detail
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM order_details WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    // ✅ Hapus semua detail berdasarkan order
    public function deleteByOrderId($orderId) {
        $stmt = $this->db->prepare("DELETE FROM order_details WHERE order_id = :order_id");
        $stmt->execute([':order_id' => $orderId]);
    }
}
?>
