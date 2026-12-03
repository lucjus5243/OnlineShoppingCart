<?php

require_once __DIR__ . '/../models/Cart.php';

class CartController
{
    private $cart;

    public function __construct($conn)
    {
        $this->cart = new Cart($conn);
    }

    public function index()
    {
        $result = $this->cart->getItems();

        $items = [];
        $subtotal = 0;
        $totalItems = 0;

        while ($row = $result->fetch_assoc()) {
            $items[] = $row;

            $subtotal += $row["ProductTotal"];
            $totalItems += $row["Quantity"];
        }

        $tax = round($subtotal * 0.05, 2);
        $shipping = round($subtotal * 0.10, 2);
        $total = $subtotal + $tax + $shipping;

        require __DIR__ . '/../views/cart.php';
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $productID = (int) ($_POST["product_id"] ?? 0);
            $action = $_POST["action"] ?? "";

            if ($productID > 0) {
                $this->cart->updateItem($productID, $action);
            }
        }

        header("Location: index.php");
        exit;
    }

    public function checkout()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->cart->clearCart();
        }

        header("Location: index.php");
        exit;
    }
}