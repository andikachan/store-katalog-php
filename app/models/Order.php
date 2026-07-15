<?php

class Order
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(array $data, array $items): int
    {
        $this->db->beginTransaction();
        try {
            $orderCode = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

            $stmt = $this->db->prepare(
                "INSERT INTO orders (order_code, customer_name, whatsapp, email, address, notes, total, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'Baru')"
            );
            $stmt->execute([
                $orderCode,
                $data['customer_name'],
                $data['whatsapp'],
                $data['email'],
                $data['address'],
                $data['notes'] ?? null,
                $data['total'],
            ]);
            $orderId = (int)$this->db->lastInsertId();

            $itemStmt = $this->db->prepare(
                "INSERT INTO order_details (order_id, product_id, product_name, size, color, quantity, price)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            foreach ($items as $item) {
                $itemStmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['name'],
                    $item['size'] ?? null,
                    $item['color'] ?? null,
                    $item['qty'],
                    $item['price'],
                ]);
            }

            $this->db->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if (!$order) return null;
        $order['items'] = $this->getItems($id);
        return $order;
    }

    public function getItems(int $orderId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM order_details WHERE order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function all(?string $status = null, int $limit = 50, int $offset = 0): array
    {
        if ($status) {
            $stmt = $this->db->prepare("SELECT * FROM orders WHERE status = ? ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
            $stmt->execute([$status]);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM orders ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        $allowed = ['Baru', 'Diproses', 'Dikirim', 'Selesai', 'Cancel'];
        if (!in_array($status, $allowed, true)) {
            throw new InvalidArgumentException('Status tidak valid');
        }
        $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }

    public function count(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    }

    public function totalSales(): float
    {
        return (float)$this->db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status != 'Cancel'")->fetchColumn();
    }

    public function salesLast7Days(): array
    {
        $stmt = $this->db->query(
            "SELECT DATE(created_at) as day, SUM(total) as total FROM orders
             WHERE status != 'Cancel' AND created_at >= (CURDATE() - INTERVAL 6 DAY)
             GROUP BY DATE(created_at) ORDER BY day ASC"
        );
        return $stmt->fetchAll();
    }
}
