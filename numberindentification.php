<?php
    $number1=null;
    $number2=null;
    $number3=null;

    $largest=null;

    if(isset($_GET['btn_submit'])){
        $number1 = $_GET['number1'];
        $number2 = $_GET['number2'];
        $number3 = $_GET['number3'];
        
        if ($number1>$number3 && $number1<$number3) {
            $largest=$number1;
        }else if($number2>$number1 && $number2>$number3){
            $largest=$number2;
            }else {
                $largest=$number3;
            }
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find the greater or lowar nunmber</title>
</head>
<body>
    <div>
        <form action="numberindentification.php" method="GET" id="largestNumber">

        <label for="number1">Number1:</label>
        <input type="number" name="number1" id="number1"><br>
        <label for="number2">Number2:</label>
        <input type="number" name="number2" id="number2"><br>
        <label for="number3">Number3:</label>
        <input type="number" name="number3" id="number3"><br>

        <button type="submit" name="btn_submit">Submit</button>
        </form>
        <?php
        echo "<h1>$largest is the largest number among $number1, $number2 & $number3<h1>";
        ?>
    </div>

    <script>


    </script>
</body>
</html>