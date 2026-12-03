<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<h1>Shopping Cart</h1>

<a href="index.php">Continue Shopping</a>

<table>
    <tr>
        <th>Product ID</th>
        <th>Product Name</th>
        <th>Quantity</th>
        <th>Individual Price</th>
        <th>Product Total</th>
    </tr>

    <?php if (empty($items)): ?>

    <tr>
        <td colspan="5">
            Your shopping cart is empty.
        </td>
    </tr>

    <?php endif; ?>

    <?php foreach ($items as $row): ?>

    <tr>
        <td><?= $row["ProductID"] ?></td>

        <td>
            <?= htmlspecialchars($row["ProductName"]) ?>
        </td>

        <td><?= $row["Quantity"] ?></td>

        <td>
            $<?= number_format($row["Price"], 2) ?>
        </td>

        <td>
            $<?= number_format($row["ProductTotal"], 2) ?>
        </td>
    </tr>

    <?php endforeach; ?>

</table>

<h2>Order Summary</h2>

<p>Total Items: <?= $totalItems ?></p>

<p>
    Subtotal: $<?= number_format($subtotal, 2) ?>
</p>

<p>
    Tax (5%): $<?= number_format($tax, 2) ?>
</p>

<p>
    Shipping & Handling (10%):
    $<?= number_format($shipping, 2) ?>
</p>

<h3>
    Order Total: $<?= number_format($total, 2) ?>
</h3>

<form action="checkout.php" method="post">
    <button type="submit">Check Out</button>
</form>

</body>
</html>