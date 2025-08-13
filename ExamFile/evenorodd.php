<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ans to the Q no 2.</title>
</head>
<body>
    <div>
        <form action="evenorodd.php" method="GET">
            <h3>Q2: Check if a number is even or odd using ternary.</h3>
            <br><br><br>
            <label for="number">Give me a number into the right box and submit:</label>
            <input type="number" name="number" id="">
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>
    <?php
        if (isset($_GET['submit'])) {
            $number2 = $_GET['number'];
          echo  $number2%2 == 0 ? "<h1>$number2 is a even number.</h1>": "<h1>$number2 is a odd number.</h1>";
        }
    ?>
</body>
</html>