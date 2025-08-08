<?php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';
require_once __DIR__ . '/inc/helpers.php';
requireAuth();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $idNum = trim($_POST['ID_Num'] ?? '');
        $name = trim($_POST['Product_Name'] ?? '');
        $desc = trim($_POST['Product_Description'] ?? '');
        $pp = (int)($_POST['Product_Purchase_Price'] ?? 0);
        $sp = (int)($_POST['Product_Sales_Price'] ?? 0);
        $stmt = db()->prepare('INSERT INTO inventory (ID_Num, Product_Name, Product_Description, Product_Purchase_Price, Product_Sales_Price) VALUES (?,?,?,?,?)');
        $stmt->bind_param('sssii', $idNum, $name, $desc, $pp, $sp);
        $message = $stmt->execute() ? 'Item added.' : 'Failed to add item.';
    } elseif ($action === 'update') {
        $orig = $_POST['orig_ID_Num'] ?? '';
        $idNum = trim($_POST['ID_Num'] ?? '');
        $name = trim($_POST['Product_Name'] ?? '');
        $desc = trim($_POST['Product_Description'] ?? '');
        $pp = (int)($_POST['Product_Purchase_Price'] ?? 0);
        $sp = (int)($_POST['Product_Sales_Price'] ?? 0);
        $stmt = db()->prepare('UPDATE inventory SET ID_Num=?, Product_Name=?, Product_Description=?, Product_Purchase_Price=?, Product_Sales_Price=? WHERE ID_Num=?');
        $stmt->bind_param('sssiss', $idNum, $name, $desc, $pp, $sp, $orig);
        $message = $stmt->execute() ? 'Item updated.' : 'Failed to update item.';
    }
}

if (($_GET['delete'] ?? '') !== '') {
    $id = $_GET['delete'];
    $stmt = db()->prepare('DELETE FROM inventory WHERE ID_Num=?');
    $stmt->bind_param('s', $id);
    $message = $stmt->execute() ? 'Item deleted.' : 'Failed to delete item.';
}

$rows = db()->query('SELECT * FROM inventory ORDER BY ID_Num');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Inventory</title>
  <link rel="stylesheet" href="assets/win7.css">
  <style>.form-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}</style>
</head>
<body class="<?= e((db()->query('SELECT theme FROM settings LIMIT 1')->fetch_assoc()['theme'] ?? 'light') === 'dark' ? 'dark' : '') ?>">
  <div class="window">
    <div class="titlebar">
      <span>Manage Inventory</span>
      <span class="right"><a class="btn" href="index.php">Back to Dashboard</a></span>
    </div>
    <div class="content">
      <?php if ($message): ?><div class="success"><?= e($message) ?></div><?php endif; ?>

      <div class="panel">
        <h3>Add / Update Item</h3>
        <form method="post" class="form-grid">
          <input type="hidden" name="action" value="create" id="actionField" />
          <input type="hidden" name="orig_ID_Num" id="origField" />
          <div>
            <label>ID_Num</label>
            <input name="ID_Num" id="idField" required />
          </div>
          <div>
            <label>Product_Name</label>
            <input name="Product_Name" id="nameField" required />
          </div>
          <div style="grid-column:1/-1">
            <label>Product_Description</label>
            <input name="Product_Description" id="descField" required />
          </div>
          <div>
            <label>Product_Purchase_Price</label>
            <input type="number" name="Product_Purchase_Price" id="ppField" min="0" required />
          </div>
          <div>
            <label>Product_Sales_Price</label>
            <input type="number" name="Product_Sales_Price" id="spField" min="0" required />
          </div>
          <div style="grid-column:1/-1">
            <button type="submit">Save</button>
            <button type="button" class="btn" onclick="resetForm()">Reset</button>
          </div>
        </form>
      </div>

      <div class="panel">
        <h3>Inventory Items</h3>
        <div style="max-height:500px;overflow:auto">
          <table>
            <thead>
              <tr>
                <th>ID</th><th>Name</th><th>Description</th><th>Purchase Price</th><th>Sales Price</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php while($r = $rows->fetch_assoc()): ?>
              <tr>
                <td><?= e($r['ID_Num']) ?></td>
                <td><?= e($r['Product_Name']) ?></td>
                <td><?= e($r['Product_Description']) ?></td>
                <td><?= e((string)$r['Product_Purchase_Price']) ?></td>
                <td><?= e((string)$r['Product_Sales_Price']) ?></td>
                <td>
                  <button class="btn" onclick='editRow(<?= json_encode($r, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>)'>Edit</button>
                  <a class="btn" href="?delete=<?= urlencode($r['ID_Num']) ?>" onclick="return confirm('Delete this item?')">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="footer muted">Windows 7 style UI • Demo</div>
    </div>
  </div>

  <script>
    function editRow(r){
      document.getElementById('actionField').value='update';
      document.getElementById('origField').value=r.ID_Num;
      document.getElementById('idField').value=r.ID_Num;
      document.getElementById('nameField').value=r.Product_Name;
      document.getElementById('descField').value=r.Product_Description;
      document.getElementById('ppField').value=r.Product_Purchase_Price;
      document.getElementById('spField').value=r.Product_Sales_Price;
    }
    function resetForm(){
      document.getElementById('actionField').value='create';
      document.getElementById('origField').value='';
      document.querySelector('form').reset();
    }
  </script>
</body>
</html>

