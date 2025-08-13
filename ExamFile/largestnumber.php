<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ans to the Q no 3</title>
</head>
<body>
    <div>
        <form action="largestnumber.php" method="GET">
            <h3>Q3: Find the largest of two numbers using if.</h3>

            <label for="number1">Number1:</label>
            <input type="number" name="number1" id=""><br>
            <label for="number2">Number2:</label>
            <input type="number" name="number2" id=""><br>
            <label for="number3">Number3:</label>
            <input type="number" name="number3" id="">
            <br><br>
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>
    <?php
    if (isset($_GET['submit'])) {
        $number1 = $_GET['number1'];
        $number2 = $_GET['number2'];
        $number3 = $_GET['number3'];

        if ($number1>$number2 && $number1>$number3) {
            echo "<br><h1>$number1 is the largest number among $number1, $number2 and $number3.</h1>";
        } else if($number2>$number3 && $number2>$number1){
            echo "<br><<br>h1>$number2 iis the largest number among $number1, $number2 and $number3.</h1>";
        }else{
            echo "<br><h1>$number3 is the largest number among $number1, $number2 and $number3.</h1>";
        }
        
    }
    ?>
</body>
</html>