<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ans to the Question no. 1</title>
</head>
<body>
    <div>
        <form action="positiveNumber.php" method="GET">
            <h3>Q1: Check if a number is positive or negative using "if".</h3>
            <br><br>
            <label for="number">Give me a number into the right box and submit:</label>
            <input type="number" name="number" id="">
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>

    <?php
        if (isset($_GET['submit'])) {
            $number1 = $_GET['number'];
            
            
            if ($number1>=0) {
                echo "<h1>$number1 is a positive number.</h1>";
            } else if($number1<0) {
                echo "<h1>$number1 is a negative number.</h1>";
            }
          
        }
    ?>
</body>
</html>