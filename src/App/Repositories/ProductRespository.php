<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database;
use PDO;

class ProductRespository
{
    public function __construct(
        private Database $database,
    ) {}
    public function getAll(): array
    {
        $pdo = $this->database->connection();
        $stmt = $pdo->prepare("SELECT * FROM products");
        $stmt->execute();
        $products = []; // $stmt->fetchAll(PDO::FETCH_ASSOC);

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $row["is_available"] = (bool)($row["is_available"]);
            $products[] = $row;
        }
        //  $stmt->fetchAll(PDO::FETCH_ASSOC);
        // foreach ($products  as $product) {
        //     $product["is_available"] = (bool)($product["is_available"]);
        //     $products[] = $product;
        // }
        return $products;
    }

    public function getById(int $id): array|false
    {
        $pdo = $this->database->connection();
        $sql = "SELECT * FROM products WHERE product_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data): string
    {
        $pdo = $this->database->connection();
        $sql = "INSERT INTO products(product_name,product_price,is_available)
              VALUES (:product_name, :product_price, :is_available)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(":product_name", $data["name"], PDO::PARAM_STR);
        $stmt->bindValue(":product_price", $data["price"] ?? 0, PDO::PARAM_INT);
        $stmt->bindValue(":is_available", (bool)($data["is_available"] ?? false), PDO::PARAM_BOOL);

        $stmt->execute();
        return $pdo->lastInsertId();
    }

    public function update(int $id, array $data): int
    {

        $sql = "UPDATE products 
      SET product_name = :product_name,product_price = :price,is_available = :is_available
      WHERE product_id = :id ";

        $pdo = $this->database->connection();
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(":product_name", $data["name"], PDO::PARAM_STR);
        $stmt->bindValue(":price", $data["price"], PDO::PARAM_INT);
        $stmt->bindValue(":is_available", $data["is_available"], PDO::PARAM_BOOL);

        $stmt->bindValue(":id", $id, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->rowCount();
    }

    public function delete(int $id)
    {
        $sql = "DELETE FROM `products` WHERE `product_id` = :id";
        $pdo = $this->database->connection();
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }
}
