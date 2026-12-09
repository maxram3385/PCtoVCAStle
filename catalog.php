<?php
session_start();

if (!isset($_SESSION["cart_token"])) {
    $_SESSION["cart_token"] = bin2hex(random_bytes(32));
}

$database = new mysqli("localhost", "root", "", "music_store");
$database->set_charset("utf8mb4");

$sql = "SELECT product_id, product_name, category, description, price
        FROM products
        ORDER BY product_id";

$products = $database->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Equipment Catalog</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: clamp(24px, 6vw, 80px);
            background: radial-gradient(
                ellipse at top left,
                rgba(198, 161, 91, 0.09),
                transparent 55%
            ), #0d0c0a;
            color: #eee4d1;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 960px;
            margin: 0 auto;
        }

        h1 {
            margin: 0 0 24px;
            color: #c6a15b;
            font-family: Georgia, serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 500;
        }

        a {
            color: #e0bf7c;
        }

        .catalog-panel {
            overflow-x: auto;
            border: 1px solid rgba(198, 161, 91, 0.32);
            border-radius: 18px;
            background: #191713;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4);
        }

        table {
            width: 100%;
            border-spacing: 0;
        }

        th,
        td {
            padding: 16px 20px;
            text-align: left;
            line-height: 1.45;
        }

        th {
            background: rgba(198, 161, 91, 0.14);
            color: #e0c690;
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        td {
            border-top: 1px solid rgba(198, 161, 91, 0.13);
        }

        tbody tr:nth-child(even) {
            background: rgba(198, 161, 91, 0.04);
        }

        tbody tr:hover {
            background: rgba(198, 161, 91, 0.10);
        }

        tbody td:first-child {
            font-weight: 600;
        }

        .price {
            text-align: right;
            color: #e0bf7c;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        button {
            padding: 8px 12px;
            border: 1px solid rgba(198, 161, 91, 0.5);
            border-radius: 9px;
            background: rgba(198, 161, 91, 0.10);
            color: #e0bf7c;
            font: inherit;
            white-space: nowrap;
            cursor: pointer;
        }

        button:hover {
            background: rgba(198, 161, 91, 0.22);
        }

        @media (max-width: 600px) {
            body {
                padding: 24px 12px;
            }

            th,
            td {
                padding: 10px 8px;
            }
        }
    </style>
</head>
<body>
    <main>
        <h1>Music Equipment Catalog</h1>
        <p><a href="cart.php">View Cart &gt;</a></p>

        <div class="catalog-panel">
            <table aria-label="Music equipment catalog">
                <thead>
                    <tr>
                        <th scope="col">Product</th>
                        <th scope="col">Category</th>
                        <th scope="col">Description</th>
                        <th scope="col" class="price">Price</th>
                        <th scope="col">Cart</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = $products->fetch_assoc()) { ?>
                        <tr>
                            <td><?= htmlspecialchars($product["product_name"]) ?></td>
                            <td><?= htmlspecialchars($product["category"]) ?></td>
                            <td><?= htmlspecialchars($product["description"]) ?></td>
                            <td class="price">$<?= number_format($product["price"], 2) ?></td>
                            <td>
                                <form method="post" action="cart.php">
                                    <input type="hidden" name="cart_token" value="<?= $_SESSION["cart_token"] ?>">
                                    <input type="hidden" name="product_id" value="<?= (int) $product["product_id"] ?>">
                                    <button type="submit" name="action" value="add">Add to Cart</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>