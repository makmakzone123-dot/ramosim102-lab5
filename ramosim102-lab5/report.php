<?php
require_once 'auth.php';
requireLogin();
include 'config.php';

// --- Overall stats ---
$overall_sql = "
    SELECT
        COUNT(*) AS total_products,
        SUM(stock) AS total_stock,
        SUM(price * stock) AS total_value,
        SUM(CASE WHEN stock < 20 THEN 1 ELSE 0 END) AS low_stock,
        AVG(price) AS avg_price
    FROM products
";
$overall = mysqli_fetch_assoc(mysqli_query($conn, $overall_sql));

// --- Breakdown by category ---
$by_category_sql = "
    SELECT
        c.name AS category,
        COUNT(p.id) AS product_count,
        SUM(p.stock) AS total_stock,
        SUM(p.price * p.stock) AS total_value
    FROM categories c
    LEFT JOIN products p ON p.category_id = c.id
    GROUP BY c.id, c.name
    ORDER BY total_value DESC
";
$by_category = mysqli_query($conn, $by_category_sql);

// --- Breakdown by supplier ---
$by_supplier_sql = "
    SELECT
        s.name AS supplier,
        COUNT(p.id) AS product_count,
        SUM(p.stock) AS total_stock,
        SUM(p.price * p.stock) AS total_value
    FROM suppliers s
    LEFT JOIN products p ON p.supplier_id = s.id
    GROUP BY s.id, s.name
    ORDER BY total_value DESC
";
$by_supplier = mysqli_query($conn, $by_supplier_sql);

// --- Low stock list ---
$low_stock_sql = "
    SELECT p.name, p.stock, c.name AS category
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.stock < 20
    ORDER BY p.stock ASC
";
$low_stock = mysqli_query($conn, $low_stock_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

    <h1>Inventory Reports</h1>

    <div class="cards">

        <div class="card">
            <h3>Total Products</h3>
            <p><?= $overall['total_products'] ?></p>
        </div>

        <div class="card">
            <h3>Total Stock</h3>
            <p><?= $overall['total_stock'] ?></p>
        </div>

        <div class="card">
            <h3>Inventory Value</h3>
            <p>₱<?= number_format($overall['total_value'], 2) ?></p>
        </div>

        <div class="card">
            <h3>Avg. Price</h3>
            <p>₱<?= number_format($overall['avg_price'], 2) ?></p>
        </div>

        <div class="card">
            <h3>Low Stock Items</h3>
            <p><?= $overall['low_stock'] ?></p>
        </div>

    </div>

    <br>

    <h2>By Category</h2>
    <table>
        <tr>
            <th>Category</th>
            <th>Products</th>
            <th>Total Stock</th>
            <th>Total Value</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($by_category)): ?>
        <tr>
            <td><?= htmlspecialchars($row['category']) ?></td>
            <td><?= $row['product_count'] ?></td>
            <td><?= $row['total_stock'] ?? 0 ?></td>
            <td>₱<?= number_format($row['total_value'] ?? 0, 2) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>

    <h2>By Supplier</h2>
    <table>
        <tr>
            <th>Supplier</th>
            <th>Products</th>
            <th>Total Stock</th>
            <th>Total Value</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($by_supplier)): ?>
        <tr>
            <td><?= htmlspecialchars($row['supplier']) ?></td>
            <td><?= $row['product_count'] ?></td>
            <td><?= $row['total_stock'] ?? 0 ?></td>
            <td>₱<?= number_format($row['total_value'] ?? 0, 2) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>

    <h2>Low Stock Items (&lt; 20 units)</h2>
    <table>
        <tr>
            <th>Product</th>
            <th>Category</th>
            <th>Stock</th>
        </tr>
        <?php if (mysqli_num_rows($low_stock) === 0): ?>
        <tr>
            <td colspan="3">No low stock items. Inventory looks healthy.</td>
        </tr>
        <?php else: ?>
            <?php while ($row = mysqli_fetch_assoc($low_stock)): ?>
            <tr style="background:#ffcccc;">
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['category']) ?></td>
                <td><?= $row['stock'] ?></td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </table>

</div>

</body>
</html>