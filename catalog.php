<?php
$database = new mysqli("localhost", "root", "", "music_store");
$database->set_charset("utf8mb4");

$sql = "SELECT product_name, category, description, price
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
        :root {
            color-scheme: dark;
            --black: #0d0c0a;
            --charcoal: #191713;
            --antique-gold: #c6a15b;
            --cream: #eee4d1;
            --gold-border: rgba(198, 161, 91, 0.32);
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: clamp(24px, 6vw, 80px);
            background-color: var(--black);
            background-image: radial-gradient(
                ellipse at top left,
                rgba(198, 161, 91, 0.09),
                transparent 55%
            );
            color: var(--cream);
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 960px;
            margin: 0 auto;
        }

        h1 {
            margin: 0 0 24px;
            color: var(--antique-gold);
            font-family: Georgia, serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 500;
        }

        .catalog-panel {
            overflow-x: auto;
            border: 1px solid var(--gold-border);
            border-radius: 18px;
            background-color: var(--charcoal);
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
            background-color: rgba(198, 161, 91, 0.14);
            color: #e0c690;
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        td {
            border-top: 1px solid rgba(198, 161, 91, 0.13);
        }

        tbody tr:nth-child(even) {
            background-color: rgba(198, 161, 91, 0.04);
        }

        tbody tr:hover {
            background-color: rgba(198, 161, 91, 0.10);
        }

        tbody td:first-child {
            font-weight: 600;
        }

        th:last-child,
        td:last-child {
            text-align: right;
        }

        td:last-child {
            color: #e0bf7c;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        @media (max-width: 600px) {
            body {
                padding: 24px 12px;
            }

            th,
            td {
                padding: 10px 6px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <main>
        <h1>Music Equipment Catalog</h1>

        <div class="catalog-panel">
            <table aria-label="Music equipment catalog">
                <thead>
                    <tr>
                        <th scope="col">Product</th>
                        <th scope="col">Category</th>
                        <th scope="col">Description</th>
                        <th scope="col">Price</th>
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
        </div>
    </main>
</body>
</html>
