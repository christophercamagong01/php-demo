<!DOCTYPE html>
<html>
<head>
    <title>Lab 2 - Temperature Converter</title>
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
            width: 350px;
            margin: 40px auto;
            padding: 20px;
            border-radius: 10px;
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
<h1>Temperature Converter</h1>

<!-- TODO: Create a form with method="post" -->
<!-- Create a text input for celsius -->
<!-- Add a submit button -->

<form method="post">
    <input type="number" name="celsius"><br><br>
    <input type="submit">
</form>

<?php
    // TODO: Create function celsiusToFahrenheit($celsius)
    // Formula: Fahrenheit = (Celsius × 9/5) + 32
    // Return the calculated value
    
    function celsiusToFahrenheit($celsius) {
        return ($celsius * 9/5) + 32;
    }
    
    // TODO: Check if form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // TODO: Get the celsius value from $_POST
        $celsius = $_POST['celsius'];

        // TODO: Call the function and display result
        $f = celsiusToFahrenheit($celsius);

        echo "$celsius °C = $f °F";
    }
?>

</div>
</body>
</html>