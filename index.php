<?php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/helpers.php';
requireAuth();

// Get data
$inventory = db()->query('SELECT ID_Num, Product_Name, Product_Description, Product_Purchase_Price, Product_Sales_Price FROM inventory ORDER BY ID_Num');
$purchases = db()->query('SELECT ID_Num, Product_Name, Product_Description, Quantity, Product_Purchase_Price, Purchase_Date, Purchase_Time FROM purchase_table ORDER BY ID_Num');
$sales = db()->query('SELECT ID_Num, Product_Name, Product_Description, Quantity, Product_Sales_Price FROM sales_table ORDER BY ID_Num');

$stocksQuery = 'SELECT ID_Num, Product_Name, Product_Description, purchase_quantity, sales_quantity, stocks, gross_income FROM stocks_inventory ORDER BY ID_Num';
$stocks = @db()->query($stocksQuery);
if ($stocks === false) {
    $stocks = db()->query('
        SELECT i.ID_Num, i.Product_Name, i.Product_Description,
               IFNULL(p.total_purchase_qty,0) AS purchase_quantity,
               IFNULL(s.total_sales_qty,0) AS sales_quantity,
               IFNULL(p.total_purchase_qty,0) - IFNULL(s.total_sales_qty,0) AS stocks,
               IFNULL(s.total_sales_qty,0) * i.Product_Sales_Price AS gross_income
        FROM inventory i
        LEFT JOIN (SELECT ID_Num, SUM(Quantity) AS total_purchase_qty FROM purchase_table GROUP BY ID_Num) p ON p.ID_Num = i.ID_Num
        LEFT JOIN (SELECT ID_Num, SUM(Quantity) AS total_sales_qty FROM sales_table GROUP BY ID_Num) s ON s.ID_Num = i.ID_Num
        ORDER BY i.ID_Num
    ');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - My Store</title>
    <link rel="stylesheet" href="assets/win7.css">
</head>
<body class="<?= e((db()->query('SELECT theme FROM settings LIMIT 1')->fetch_assoc()['theme'] ?? 'light') === 'dark' ? 'dark' : '') ?>">
    <div class="window">
        <div class="titlebar">
            <span>Dashboard</span>
            <span class="right">Welcome, <?= e(currentUser()['username']) ?></span>
        </div>
        <div class="content">
            <div class="nav">
                <a href="index.php">Dashboard</a>
                <a href="config.php">Edit</a>
                <a href="logout.php">Logout</a>
            </div>

            <div class="grid">
                <div class="panel">
                    <h3>Inventory <a class="btn right" href="inventory.php" style="font-size:12px;padding:4px 8px;">Manage</a></h3>
                    <div class="muted">Products and prices</div>
                    <div style="max-height:380px;overflow:auto">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th><th>Name</th><th>Description</th><th>Purchase Price</th><th>Sales Price</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php while($row = $inventory->fetch_assoc()): ?>
                                <tr>
                                    <td><?= e($row['ID_Num']) ?></td>
                                    <td><?= e($row['Product_Name']) ?></td>
                                    <td><?= e($row['Product_Description']) ?></td>
                                    <td><?= e((string)$row['Product_Purchase_Price']) ?></td>
                                    <td><?= e((string)$row['Product_Sales_Price']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="panel">
                    <h3>Purchases <a class="btn right" href="purchases.php" style="font-size:12px;padding:4px 8px;">Manage</a></h3>
                    <div class="muted">Recent purchase records</div>
                    <div style="max-height:380px;overflow:auto">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th><th>Name</th><th>Description</th><th>Qty</th><th>Purchase Price</th><th>Date</th><th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php while($row = $purchases->fetch_assoc()): ?>
                                <tr>
                                    <td><?= e($row['ID_Num']) ?></td>
                                    <td><?= e($row['Product_Name']) ?></td>
                                    <td><?= e($row['Product_Description']) ?></td>
                                    <td><?= e((string)$row['Quantity']) ?></td>
                                    <td><?= e((string)$row['Product_Purchase_Price']) ?></td>
                                    <td><?= e($row['Purchase_Date']) ?></td>
                                    <td><?= e($row['Purchase_Time']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="panel">
                    <h3>Sales <a class="btn right" href="sales.php" style="font-size:12px;padding:4px 8px;">Manage</a></h3>
                    <div class="muted">Sales records</div>
                    <div style="max-height:380px;overflow:auto">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th><th>Name</th><th>Description</th><th>Qty</th><th>Sales Price</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php while($row = $sales->fetch_assoc()): ?>
                                <tr>
                                    <td><?= e($row['ID_Num']) ?></td>
                                    <td><?= e($row['Product_Name']) ?></td>
                                    <td><?= e($row['Product_Description']) ?></td>
                                    <td><?= e((string)$row['Quantity']) ?></td>
                                    <td><?= e((string)$row['Product_Sales_Price']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="panel">
                    <h3>Stocks Inventory</h3>
                    <div class="muted">Computed quantities and gross income</div>
                    <div style="max-height:380px;overflow:auto">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th><th>Name</th><th>Description</th><th>Purchased</th><th>Sold</th><th>Stock</th><th>Gross Income</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php while($row = $stocks->fetch_assoc()): ?>
                                <tr>
                                    <td><?= e($row['ID_Num']) ?></td>
                                    <td><?= e($row['Product_Name']) ?></td>
                                    <td><?= e($row['Product_Description']) ?></td>
                                    <td><?= e((string)$row['purchase_quantity']) ?></td>
                                    <td><?= e((string)$row['sales_quantity']) ?></td>
                                    <td><?= e((string)$row['stocks']) ?></td>
                                    <td><?= e((string)$row['gross_income']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="footer muted">Windows 7 style UI • Demo</div>
        </div>
    </div>
</body>
</html>

