<?php
class OrderModel
{
    private $conn;
    private $table = 'orders';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $query = "
            SELECT 
                o.id,
                c.nama AS customer_name,
                o.order_date,
                o.status,
                f.name AS field_name,
                od.tanggal,
                od.jam_mulai,
                od.durasi_jam,
                od.subtotal
            FROM {$this->table} o
            JOIN customer c ON o.customer_id = c.id
            JOIN order_detail od ON od.order_id = o.id
            JOIN field f ON od.field_id = f.id
            ORDER BY o.id ASC
        ";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "
            SELECT 
                o.id,
                c.nama AS customer_name,
                o.order_date,
                o.status,
                f.name AS field_name,
                od.tanggal,
                od.jam_mulai,
                od.durasi_jam,
                od.subtotal
            FROM {$this->table} o
            JOIN customer c ON o.customer_id = c.id
            JOIN order_detail od ON od.order_id = o.id
            JOIN field f ON od.field_id = f.id
            WHERE o.id = :id
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        $stmt2 = $this->conn->prepare("SELECT od.*, f.name as field_name FROM order_detail od JOIN field f ON f.id = od.field_id WHERE od.order_id = :order_id");
        $stmt2->execute(['order_id' => $id]);
        $order['details'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        
        return $order;
    }

    public function create($data)
    {
        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare("INSERT INTO orders (customer_id, field_id, order_date, status, total_amount) VALUES (:customer_id, :field_id, :order_date, :status, :total_amount) RETURNING id");
            $stmt->execute([
                'customer_id' => $data['customer_id'],
                'field_id' => $data['field_id'],
                'order_date' => $data['order_date'] ?? date('Y-m-d'),
                'status' => $data['status'] ?? 'pending',
                'total_amount' => $data['total_amount'] ?? 0
            ]);
            $order_id = $stmt->fetchColumn();

            if (!empty($data['details']) && is_array($data['details'])) {
                $stmt2 = $this->conn->prepare("INSERT INTO order_detail (order_id, field_id, tanggal, jam_mulai, durasi_jam, harga_per_jam) VALUES (:order_id, :field_id, :tanggal, :jam_mulai, :durasi_jam, :harga_per_jam)");
                $total = 0;
                foreach ($data['details'] as $d) {
                    $stmt2->execute([
                        'order_id' => $order_id,
                        'field_id' => $d['field_id'],
                        'tanggal' => $d['tanggal'],
                        'jam_mulai' => $d['jam_mulai'],
                        'durasi_jam' => $d['durasi_jam'],
                        'harga_per_jam' => $d['harga_per_jam']
                    ]);
                    $total += ($d['durasi_jam'] * $d['harga_per_jam']);
                }
                // update total
                $stmtUpd = $this->conn->prepare("UPDATE orders SET total_amount = :total WHERE id = :id");
                $stmtUpd->execute(['total' => $total, 'id' => $order_id]);
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function updateStatus($id, $status)
    {
        $stmt = $this->conn->prepare("UPDATE orders SET status = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM orders WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getTotalPendapatan()
    {
        $stmt = $this->conn->query("SELECT COALESCE(SUM(total_amount), 0) AS total FROM orders");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}
