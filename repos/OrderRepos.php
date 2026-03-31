<?php

class OrderRepository
{
    public function __construct(private PDO $db) {}

    public function porudzbineIKorisnici(): array
    {
        $sql = "
            SELECT
                o.id,
                o.value,
                o.dateCreate,
                u.id AS user_id,
                u.firstname,
                u.lastname,
                u.phone,
                u.email
            FROM orders o
            JOIN users u ON u.id = o.userId
            ORDER BY o.dateCreate DESC
        ";

        return $this->db->query($sql)->fetchAll();
    }

    public function stavkePorudzbina(array $orderIds): array
    {
        if (count($orderIds) === 0) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($orderIds), '?'));

        $sql = "
            SELECT
                oi.id,
                oi.orderId,
                oi.value,
                p.id AS product_id,
                p.name,
                p.price
            FROM order_items oi
            JOIN products p ON p.id = oi.productId
            WHERE oi.orderId IN ($placeholders)
            ORDER BY oi.orderId, oi.id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($orderIds);

        return $stmt->fetchAll();
    }
}
