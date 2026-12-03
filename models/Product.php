<?php

class Product
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAllProducts()
    {
        $sql = "SELECT p.ProductID,
                       p.ProductName,
                       p.Description,
                       p.Price,
                       COALESCE(c.Quantity, 0) AS Quantity
                FROM products p
                LEFT JOIN (
                    SELECT ProductID,
                           SUM(Quantity) AS Quantity
                    FROM cartitems
                    GROUP BY ProductID
                ) c ON p.ProductID = c.ProductID
                ORDER BY p.ProductID";

        return $this->conn->query($sql);
    }
}