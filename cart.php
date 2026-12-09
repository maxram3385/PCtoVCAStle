<?php
session_start();

if (!isset($_SESSION["cart_token"])) {
    $_SESSION["cart_token"] = bin2hex(random_bytes(32));
}

if (!isset($_SESSION["cart_id"])) {
    $_SESSION["cart_id"] = bin2hex(random_bytes(16));
}

$cartId = $_SESSION["cart_id"];

$database = new mysqli("localhost", "root", "", "music_store");
$database->set_charset("utf8mb4");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST["cart_token"] ?? "";

    if (!is_string($token) || !hash_equals($_SESSION["cart_token"], $token)) {
        http_response_code(403);
        exit("Please reopen the catalog and try again.");
    }

    $productId = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);
    $action = $_POST["action"] ?? "";

    if (!$productId || $productId < 1) {
        http_response_code(400);
        exit("Please choose a valid product.");
    }

    if ($action === "add") {
        $sql = "INSERT INTO cart_items (cart_id, product_id, quantity)
                SELECT ?, product_id, 1
                FROM products
                WHERE product_id = ?
                ON DUPLICATE KEY UPDATE quantity = quantity + 1";
    } elseif ($action === "remove") {
        $sql = "DELETE FROM cart_items
                WHERE cart_id = ? AND product_id = ?";
    } elseif ($action === "decrease") {
        $database->begin_transaction();

        try {
            $decrease = $database->prepare(
                "UPDATE cart_items
                 SET quantity = quantity - 1
                 WHERE cart_id = ? AND product_id = ? AND quantity > 0"
            );
            $decrease->bind_param("si", $cartId, $productId);
            $decrease->execute();

            $removeEmpty = $database->prepare(
                "DELETE FROM cart_items
                 WHERE cart_id = ? AND product_id = ? AND quantity = 0"
            );
            $removeEmpty->bind_param("si", $cartId, $productId);
            $removeEmpty->execute();

            $database->commit();
        } catch (Throwable $error) {
            $database->rollback();
            throw $error;
        }
    } else {
        http_response_code(400);
        exit("Please choose a valid cart action.");
    }

    if ($action === "add" || $action === "remove") {
        $statement = $database->prepare($sql);
        $statement->bind_param("si", $cartId, $productId);
        $statement->execute();
    }

    header("Location: cart.php", true, 303);
    exit;
}

$sql = "SELECT products.product_id, products.product_name, products.price,
               cart_items.quantity,
               products.price * cart_items.quantity AS subtotal
        FROM cart_items
        JOIN products ON cart_items.product_id = products.product_id
        WHERE cart_items.cart_id = ?
        ORDER BY products.product_id";

$statement = $database->prepare($sql);
$statement->bind_param("s", $cartId);
$statement->execute();
$cartItems = $statement->get_result();

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>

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

        a,
        .money {
            color: #e0bf7c;
        }

        .cart-panel {
            overflow-x: auto;
            border: 1px solid rgba(198, 161, 91, 0.32);
            border-radius: 18px;
            background: #191713;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4);
        }

        .empty {
            margin: 0;
            padding: 20px;
        }

        table {
            width: 100%;
            border-spacing: 0;
        }

        th,
        td {
            padding: 16px;
            text-align: left;
        }

        thead th {
            background: rgba(198, 161, 91, 0.14);
            color: #e0c690;
            font-size: 0.78rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        td,
        tfoot th {
            border-top: 1px solid rgba(198, 161, 91, 0.13);
        }

        tbody tr:nth-child(even) {
            background: rgba(198, 161, 91, 0.04);
        }

        .money {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        button {
            padding: 7px 12px;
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
        <h1>Shopping Cart</h1>
        <p><a href="catalog.php">&larr; Back to Catalog</a></p>

        <div class="cart-panel">
            <?php if ($cartItems->num_rows === 0) { ?>
                <p class="empty">Your cart is empty.</p>
            <?php } else { ?>
                <table aria-label="Shopping cart">
                    <thead>
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Subtotal</th>
                            <th scope="col">Manage item</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = $cartItems->fetch_assoc()) { ?>
                            <?php $total += $item["subtotal"]; ?>
                            <tr>
                                <td><?= htmlspecialchars($item["product_name"]) ?></td>
                                <td class="money">$<?= number_format($item["price"], 2) ?></td>
                                <td><?= (int) $item["quantity"] ?></td>
                                <td class="money">$<?= number_format($item["subtotal"], 2) ?></td>
                                <td>
                                    <form method="post" action="cart.php" class="controls">
                                        <input type="hidden" name="cart_token" value="<?= $_SESSION["cart_token"] ?>">
                                        <input type="hidden" name="product_id" value="<?= (int) $item["product_id"] ?>">
                                        <button type="submit" name="action" value="decrease" aria-label="Decrease quantity">&minus;</button>
                                        <button type="submit" name="action" value="add" aria-label="Increase quantity">+</button>
                                        <button type="submit" name="action" value="remove">Remove from Cart</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th scope="row" colspan="3">Cart total</th>
                            <td class="money">$<?= number_format($total, 2) ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            <?php } ?>
        </div>
    </main>
</body>
</html>