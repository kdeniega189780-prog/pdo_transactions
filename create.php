
<?php
require 'db.php';
require 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item = trim($_POST['item']);
    $price = (float) $_POST['price'];
    $qty = (int) $_POST['qty'];

    if (!validate_positive($price) || !validate_positive($qty)) {
        die("Error: Price and Quantity must not be negative.");
    }

    $total = compute_total($price, $qty);

    $sql = "INSERT INTO transactions (item, price, qty, total) 
    VALUES (:item, :price, :qty, :total)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':item'  => $item,
        ':price' => $price,
        ':qty'   => $qty,
        ':total' => $total
    ]);

    redirect('read.php');
} else {
    redirect('index.php');
}
?>