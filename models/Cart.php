<?php

class Cart
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getItems()
    {
        $sql = "SELECT p.ProductID,
                       p.ProductName,
                       p.Price,
                       SUM(c.Quantity) AS Quantity,
                       p.Price * SUM(c.Quantity) AS ProductTotal
                FROM cartitems c
                JOIN products p
                ON c.ProductID = p.ProductID
                GROUP BY p.ProductID,
                         p.ProductName,
                         p.Price
                HAVING SUM(c.Quantity) > 0
                ORDER BY p.ProductID";

        return $this->conn->query($sql);
    }

    public function updateItem($productID, $action)
    {
        $stmt = $this->conn->prepare(
            "SELECT Quantity FROM cartitems
             WHERE ProductID = ?"
        );

        $stmt->bind_param("i", $productID);
        $stmt->execute();

        $item = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if ($action === "add") {

            if ($item) {
                $sql = "UPDATE cartitems
                        SET Quantity = Quantity + 1
                        WHERE ProductID = ?";
            } else {
                $sql = "INSERT INTO cartitems
                        (ProductID, Quantity)
                        SELECT ProductID, 1
                        FROM products
                        WHERE ProductID = ?";
            }

        } elseif ($action === "decrease" && $item) {

            if ($item["Quantity"] > 1) {
                $sql = "UPDATE cartitems
                        SET Quantity = Quantity - 1
                        WHERE ProductID = ?";
            } else {
                $sql = "DELETE FROM cartitems
                        WHERE ProductID = ?";
            }

        } elseif ($action === "remove") {

            $sql = "DELETE FROM cartitems
                    WHERE ProductID = ?";

        } else {
            return;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $productID);
        $stmt->execute();
        $stmt->close();
    }

    public function clearCart()
    {
        $this->conn->query("DELETE FROM cartitems");
    }
}