
<?php
require 'db.php';
require 'functions.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $pdo->exec("ALTER TABLE transactions AUTO_INCREMENT = 1");

    $pdo->exec("SET @new_id = 0");
    $pdo->exec("UPDATE transactions SET id = (@new_id := @new_id + 1) ORDER BY id");

  
    $stmt = $pdo->query("SELECT MAX(id) FROM transactions");
    $maxId = $stmt->fetchColumn();
    $nextId = $maxId ? $maxId + 1 : 1;
    $pdo->exec("ALTER TABLE transactions AUTO_INCREMENT = $nextId");
   
}
redirect('read.php');
?>