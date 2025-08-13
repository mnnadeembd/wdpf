<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ans to the Q no 4</title>
</head>
<body>
    <div>
        <form action="diviblenumber.php" method="GET">
            <h3>Q4: Check if a number is divisible by both 3 and 5 using if</h3>

            <br><br>
            <label for="number">Give me a number into the right box and submit:</label>
            <input type="number" name="number" id="">
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>

    <?php
    
    if (isset($_GET['submit'])) {
        $number4 = $_GET['number'];
        if ($number4%3==0 && $number4%5==0) {
            echo "<h1>$number4 is devisable by both 3 and 5.";
        } else if($number4%3==0 && $number4%5!=0){
            echo "<h1>$number4 is devisable by 3 but not devisible by 5.";
        }else if($number4%3!=0 && $number4%5==0){
            echo "<h1>$number4 is devisable by 5 but not devisible by 3.";
        }else {
            echo "<h1>$number4 is not devisable by both 3 and 5.";
        }
        
    }
    ?>
</body>
</html>