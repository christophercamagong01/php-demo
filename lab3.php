<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Lab 3 - ATM Machine Simulation</title>

    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            margin: 0;
            text-align: center;
        }

        .navbar {
            background-color: #2f2f6f;
            padding: 15px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin: 10px;
            padding: 10px;
            background-color: #5c53e0;
            border-radius: 5px;
        }

        .container {
            background: white;
            width: 380px;
            margin: 40px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        input, select {
            width: 80%;
            padding: 8px;
            margin: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background-color: #5c53e0;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #2f2f6f;
        }

        .result {
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="navbar">
    <a href="lab1.php">Lab 1</a>
    <a href="lab2.php">Lab 2</a>
    <a href="lab3.php">Lab 3</a>
</div>

<div class="container">

<h1>ATM Machine Simulation</h1>

<!-- TODO: Create a form with method="post" -->
<!-- Fields needed: -->
<!-- - account_name (text) -->
<!-- - initial_balance (number) -->
<!-- - action (select: Check Balance, Deposit, Withdraw) -->
<!-- - amount (number, only for Deposit/Withdraw) -->
<!-- Add a submit button -->

<form method="post">
    <input type="text" name="account_name" placeholder="Account Name" required><br>
    <input type="number" name="initial_balance" placeholder="Initial Balance"><br>

    <select name="action">
        <option value="check">Check Balance</option>
        <option value="deposit">Deposit</option>
        <option value="withdraw">Withdraw</option>
    </select><br>

    <input type="number" name="amount" placeholder="Amount"><br>

    <input type="submit" name="submit">
</form>

<?php

// initialize session storage
if (!isset($_SESSION['accounts'])) {
    $_SESSION['accounts'] = [];
}

if (isset($_POST['submit'])) {

    $name = $_POST['account_name'];
    $action = $_POST['action'];
    $amount = $_POST['amount'];

    // create account if not exists
    if (!isset($_SESSION['accounts'][$name])) {
        $_SESSION['accounts'][$name] = isset($_POST['initial_balance']) && $_POST['initial_balance'] !== ""
            ? $_POST['initial_balance']
            : 0;
    }

    echo "<div class='result'>";
    echo "Account: $name <br>";

    if ($action == "check") {

        echo "Balance: " . $_SESSION['accounts'][$name];

    } elseif ($action == "deposit") {

        $_SESSION['accounts'][$name] += $amount;
        echo "Deposited: $amount <br>";
        echo "New Balance: " . $_SESSION['accounts'][$name];

    } elseif ($action == "withdraw") {

        if ($_SESSION['accounts'][$name] >= $amount) {
            $_SESSION['accounts'][$name] -= $amount;
            echo "Withdrawn: $amount <br>";
            echo "New Balance: " . $_SESSION['accounts'][$name];
        } else {
            echo "Insufficient Balance <br>";
            echo "Current Balance: " . $_SESSION['accounts'][$name];
        }
    }

    echo "</div>";
}

?>

</div>
</body>
</html>