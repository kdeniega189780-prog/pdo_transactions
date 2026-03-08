
<?php
require 'db.php';
require 'functions.php';

$id = $_GET['id'] ?? 0;
if (!$id) redirect('read.php');

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute(['id' => $id]);
$transaction = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$transaction) redirect('read.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item = trim($_POST['item']);
    $price = (float) $_POST['price'];
    $qty = (int) $_POST['qty'];

    if (!validate_positive($price) || !validate_positive($qty)) {
        die("Error: Price and Quantity must not be negative.");
    }

    $total = compute_total($price, $qty);

    $sql = "UPDATE transactions SET item=:item, price=:price, qty=:qty, total=:total WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':item'  => $item,
        ':price' => $price,
        ':qty'   => $qty,
        ':total' => $total,
        ':id'    => $id
    ]);

    redirect('read.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaction</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7f9;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: url('Blue.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .form-container {
            background:transparent;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            border: 1px solid blue;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            font-weight: 500;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            background: #3080e9;
            color: white;
            border: none;
            padding: 12px;
            font-size: 18px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #0d4063;
        }
        .link {
            text-align: center;
            margin-top: 20px;
        }
        .link a {
            color: #0d4063;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>✏️ EDIT TRANSACTION</h2>
        <form method="post">
            <label for="item">Item</label>
            <input type="text" name="item" id="item" value="<?= htmlspecialchars($transaction['item']) ?>" placholder="item" required>

            <label for="price">Price</label>
            <input type="number" step="0.01" name="price" id="price" value="<?= $transaction['price'] ?>" placeholder="price" required>

            <label for="qty">Quantity</label>
            <input type="number" name="qty" id="qty" value="<?= $transaction['qty'] ?>"placeholder="quantity" required>

            <button type="submit">Update Transaction</button>
        </form>
        <div class="link">
            <a href="read.php">← Back to List</a>
        </div>
    </div>
</body>
</html>