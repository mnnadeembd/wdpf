<?php

$result = "";
if(isset($_GET['btn_submit'])){
    $mark = $_GET['number'];
    if ($mark>=80 && $mark<=100) {
        $result = "Congratulations! you have got 'A+'";
    } else if($mark>=70 && $mark<80){
        $result = "A";
    }else if($mark>=60 && $madrk<70){
        $result = "A-";
    }else if($mark>=50 && $mark<60){
        $result = "B";
    }else{
        $result = "Fail";
    }
    
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result</title>
    <style>
        .red{
            color:red;
        }
        .green{
            color:green;
        }
    </style>
</head>
<body>
    <?php
    if ($result=="Fail") {
        echo "<h1 class='red'>You have $result in your examination. Please try again leter.</h1>";
    }else{
        echo "<h1 class='green'>Your have gotten $result in your examination.</h1>";
    }
    ?>
    <form action="result.php" method="GET">
        <label for="m">Write your obtained mark into the box</label><br>
        <input type="text" name="number" id=""><br><br>

        <button type="submit" name="btn_submit">Submit</button>
    </form>
</body>
</html>