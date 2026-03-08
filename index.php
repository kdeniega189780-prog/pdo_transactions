
<?php include 'functions.php'; ?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ... your existing code (if any) goes here
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Transaction</title>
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
            background: url('Blue.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        input{
            border: 1px solid blue;
        }
         h2 {
            text-align: center;
            color: #19245f;
            margin-bottom: 25px;
            font-weight: bold;
            font-family:'Poppins', sans-serif;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: rgb(19, 57, 114);
            font-weight: 500;
            font-size: 20px;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid blue;
            border-radius: 10px;
            font-size: 20px;
            box-sizing: border-box;
        

        }
        button {
            width: 100%;
            background: #3498db;
            color: white;
            border: none;
            padding: 12px;
            font-size: 18px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #2980b9;
        }
        .link {
            text-align: center;
            margin-top: 20px;
        }
        .link a {
            color: #116196;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2> ADD TRANSACTION</h2>
        <form method="post" action="create.php">
            <label for="item">Item</label>
            <input type="text" name="item" id="item"  placeholder="item" required>

            <label for="price">Price</label>
            <input type="number" step="0.01" name="price" id="price" placeholder="price" required>

            <label for="qty">Quantity</label>
            <input type="number" name="qty" id="qty" placeholder="quantity" required>

            <button type="submit">Save Transaction</button>
        </form>
        <div class="link">
            <a href="read.php">📋 View Transactions</a>
        </div>
    </div>
</body>
</html>