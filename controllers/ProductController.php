<?php

require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private $product;

    public function __construct($conn)
    {
        $this->product = new Product($conn);
    }

    public function index()
    {
        $result = $this->product->getAllProducts();

        require __DIR__ . '/../views/products.php';
    }
}