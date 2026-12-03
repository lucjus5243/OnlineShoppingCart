<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/controllers/ProductController.php';

$controller = new ProductController($conn);

$controller->index();