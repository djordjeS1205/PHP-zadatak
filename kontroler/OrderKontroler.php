<?php

class OrderController
{
    public function __construct(private OrderRepository $repo) {}

    public function index(): void
    {
        header("Content-Type: application/json; charset=utf-8");

        $ordersRows = $this->repo->porudzbineIKorisnici();

        if (count($ordersRows) === 0) {
            echo json_encode([], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            return;
        }

        $orderIds = array_map(fn($r) => (int)$r['id'], $ordersRows);

        $itemsRows = $this->repo->stavkePorudzbina($orderIds);

        $itemsByOrderId = [];
        foreach ($itemsRows as $row) {
            $oid = (int)$row['orderId'];
            $itemsByOrderId[$oid][] = [
                "id" => (int)$row["id"],
                "value" => (float)$row["value"],
                "product" => [
                    "id" => (int)$row["product_id"],
                    "name" => $row["name"],
                    "price" => (float)$row["price"],
                ],
            ];
        }

        $result = [];
        foreach ($ordersRows as $o) {
            $oid = (int)$o["id"];
            $result[] = [
                "id" => $oid,
                "value" => (float)$o["value"],
                "dateCreate" => $o["dateCreate"],
                "user" => [
                    "id" => (int)$o["user_id"],
                    "firstname" => $o["firstname"],
                    "lastname" => $o["lastname"],
                    "email" => $o["email"],
                    "phone" => $o["phone"],
                ],
                "items" => $itemsByOrderId[$oid] ?? [],
            ];
        }

        echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
