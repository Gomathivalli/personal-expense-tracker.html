<?php
include 'db.php';
$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_name = $_POST['payment_name'];
    $method = $_POST['method'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];

    $sql = "INSERT INTO income_tracker (payment_name, method, category, amount) VALUES ('$payment_name', '$method', '$category', '$amount')";
    if ($conn->query($sql) === TRUE) {
        $msg = "Saved Successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Income page-Personal Expense Tracker</title>
    <link rel="stylesheet" href="expense.css">
</head>
<body>
    <div class="full">
    <h1 class="i">Income page</h1>
    <form class="hi">
    method="POST"action="Income page.php">
        <h3 class="i1">Transaction</h3>
        <div class="gomu">
        <label class="i0">Transaction Type:</label>
        <input type="radio" name="type" value="Income" class="i3">Income
        <input type="radio" name="type" value="Expense" class="i3">Expense
        <input type="radio" name="type" value="Transfer" class="i3">Transfer<br>
        </div>
        <div class="gomu">
        <label class="i2">From:</label>
        <select class="i7"name="method">
            <option class="i7">Select Account</option>
            <option class="i7">Cash</option>
            <option class="i7">Bank Account</option>
            <option class="i7">UPI</option>
        </select><br>
        </div>
        <div class="gomu">
        <label class="io">Name:</label>
        
        <input type="text" name="payment_name" placeholder="Enter Transaction Name" required class="i5"><br></div>
        <div class="gomu">
        <label class="ik">Category:</label>
        <select name="category">
            <option class="i4">Select Category</option>
            <option class="i4">Salary</option>
            <option class="i4">Food</option>
            <option class="i4">Shopping</option>
            <option class="i4">Travel</option>
        </select><br></div>
        <div class="gomu">
        <label class="ip">Amount:</label>
        <input type="number"name="amount" placeholder="Enter Amount" class="i4"><br></div>
        <div class="gomu">
        <label class="ip">Date:</label>
        <input type="date" name="date" class="i4"><br></div>
        <div class="gomu">
        <label class="il">Description:</label>
        <textarea rows="5" cols="50" placeholder="Enter description" class="i9" name="description"></textarea><br></div>
        <button type="reset" class="i4">cancel</button>
        <button type="submit" class="i4">create</button>

    </form>
    </div>
    
</body>
</html>