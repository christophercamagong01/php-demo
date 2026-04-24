<!DOCTYPE html>
<html>
<head>
    <title>Lab 1 - My Favorite Fruits</title>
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
<h1>My Favorite Fruits</h1>

<!-- TODO: Create a form with method="post" -->
<!-- Create 5 text inputs: fruit1, fruit2, fruit3, fruit4, fruit5 -->
<!-- Add a submit button -->

<form method="post">
    <label> Fruit 1:</label>
    <input type="text" name="fruit1"><br><br>
    <label> Fruit 2:</label>
    <input type="text" name="fruit2"><br><br>
    <label> Fruit 3:</label>
    <input type="text" name="fruit3"><br><br>
    <label> Fruit 4:</label>
    <input type="text" name="fruit4"><br><br>
    <label> Fruit 5:</label>
    <input type="text" name="fruit5"><br><br>
    <input type="submit">
</form>

<?php
    // TODO: Check if form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // TODO: Create an array called $fruits with the 5 submitted values
        $fruits = [
            $_POST['fruit1'],
            $_POST['fruit2'],
            $_POST['fruit3'],
            $_POST['fruit4'],
            $_POST['fruit5']
        ];

        echo "<ul>";

        // TODO: Use foreach loop to display each fruit
        foreach ($fruits as $fruit) {
            echo "<li>$fruit</li>";
        }

        echo "</ul>";

        // TODO: Display the first fruit (index 0) as favorite
        echo "Favorite: $fruits[0]";
    }
?>

</div>
</body>
</html>  dont fix this just let me send you the code