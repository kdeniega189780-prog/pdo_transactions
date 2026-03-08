
<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction List</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7f9;
            margin: 0;
            padding: 30px;
            background: url('Blue.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border: 1px solid blue;
            
        }
        h2 {
            color: #333;
            font-weight: 500;
            margin-top: 0;
        }
        a.btn {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 20px;
            transition: background 0.3s;
        }
        a.btn:hover {
            background: #2980b9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            
        }
        th {
            background: #4876a3;
            color: white;
            padding: 12px;
            font-weight: 500;
           
        }
        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .action-links a {
            color: #3498db;
            text-decoration: none;
            margin: 0 5px;
        }
        .action-links a.delete {
            color: #e74c3c;
        }
        .action-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📋 Transaction List</h2>
        <a href="index.php" class="btn">➕ Add New Transaction</a>
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
               
               <?php 
                $counter = 1; 
                ?>

                <?php foreach ($transactions as $row): ?>
                <tr>
                    <td><?= $counter++ ?></td> 
                    <td><?= htmlspecialchars($row['item']) ?></td>
                    <td>₱<?= number_format($row['price'], 2) ?></td>
                    <td><?= $row['qty'] ?></td>
                    <td>₱<?= number_format($row['total'], 2) ?></td>
                    <td class="action-links">
                        <a href="update.php?id=<?= $row['id'] ?>">✏️ Edit</a> |
                        <a href="delete.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Are you sure?')">🗑️ Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($transactions)): ?>
                <tr><td colspan="6" style="text-align:center;">No records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>