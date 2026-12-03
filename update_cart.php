<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/controllers/CartController.php';

$controller = new CartController($conn);

$controller->update();
