<?php
require_once __DIR__ . '/../config/database.php';

class FieldModel
{
    private $conn;
    private $table = "field";

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll()
    {
        $stmt = $this->conn->query("SELECT * FROM {$this->table} ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT f.*, fd.size, fd.surface, fd.facilities, fd.image_url
            FROM field f
            LEFT JOIN field_detail fd ON fd.field_id = f.id
            WHERE f.id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare("INSERT INTO field (name, type, price_per_hour, location, is_available) VALUES (:name, :type, :price_per_hour, :location, :is_available) RETURNING id");
            $stmt->execute([
                'name' => $data['name'],
                'type' => $data['type'],
                'price_per_hour' => $data['price_per_hour'],
                'location' => $data['location'] ?? null,
                'is_available' => isset($data['is_available']) ? (bool) $data['is_available'] : true
            ]);
            $field_id = $stmt->fetchColumn();

            if (!empty($data['size']) || !empty($data['surface']) || !empty($data['facilities']) || !empty($data['image_url'])) {
                $stmt2 = $this->conn->prepare("INSERT INTO field_detail (field_id, size, surface, facilities, image_url) VALUES (:field_id, :size, :surface, :facilities, :image_url)");
                $stmt2->execute([
                    'field_id' => $field_id,
                    'size' => $data['size'] ?? null,
                    'surface' => $data['surface'] ?? null,
                    'facilities' => $data['facilities'] ?? null,
                    'image_url' => $data['image_url'] ?? null
                ]);
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function update($id, $data)
    {
        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare("UPDATE field SET name=:name, type=:type, price_per_hour=:price_per_hour, location=:location, is_available=:is_available WHERE id=:id");
            $stmt->execute([
                'name' => $data['name'],
                'type' => $data['type'],
                'price_per_hour' => $data['price_per_hour'],
                'location' => $data['location'] ?? null,
                'is_available' => isset($data['is_available']) ? (bool) $data['is_available'] : true,
                'id' => $id
            ]);

            // upsert field_detail (simple approach: delete existing then insert if provided)
            $stmtDel = $this->conn->prepare("DELETE FROM field_detail WHERE field_id = :field_id");
            $stmtDel->execute(['field_id' => $id]);

            if (!empty($data['size']) || !empty($data['surface']) || !empty($data['facilities']) || !empty($data['image_url'])) {
                $stmt2 = $this->conn->prepare("INSERT INTO field_detail (field_id, size, surface, facilities, image_url) VALUES (:field_id, :size, :surface, :facilities, :image_url)");
                $stmt2->execute([
                    'field_id' => $id,
                    'size' => $data['size'] ?? null,
                    'surface' => $data['surface'] ?? null,
                    'facilities' => $data['facilities'] ?? null,
                    'image_url' => $data['image_url'] ?? null
                ]);
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM field WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
?>
