<?php
$database = new mysqli("localhost", "root", "", "music_store");
$database->set_charset("utf8mb4");

$sql = "SELECT product_name, category, description, price
        FROM products
        ORDER BY product_id";

$products = $database->query($sql);
?>

<h1>Music Equipment Catalog</h1>

<table>
    <thead>
        <tr>
            <th>Product</th>
            <th>Category</th>
            <th>Description</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($product = $products->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($product["product_name"]) ?></td>
                <td><?= htmlspecialchars($product["category"]) ?></td>
                <td><?= htmlspecialchars($product["description"]) ?></td>
                <td>$<?= number_format($product["price"], 2) ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
