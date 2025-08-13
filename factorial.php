<?php
    $result = 1;
    $number = null;
    if(isset($_GET['btn_submit'])){
        $number = $_GET['number'];
        for($i=1; $i<=$number; $i++){
            $result *= $i;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factorial</title>
    <style>
        body{
            display: grid;
            align-items: center;
            justify-content: center;
            background-color: gray;
        }
        .factorial_form{
            display: flex;
            flex-direction:column;
            align-items: center;
            justify-content: center;
            background-color: lightgreen;
            width:600px;
            height: 300px;
            text-align:center;
        }
        #message{
            color: orange;
            font-size: 18px;
            text-align: center;
        }
        /* button, input{
            align-items: center;
            justify-content: center;
        } */
    </style>
</head>
<body>

        


    <div class="factorial_form">
        <?php
        echo "<h1>Factorial of $number is $result<h1>";
        ?>
        <form action="factorial.php" method="GET">
            <label for="" id="message">Give me a number into the box.</label><br>
            <input type="text" name="number" id="" value=<?php echo $number; ?>><br>

            <button type="submit" name="btn_submit">Submit</button>

        </form>
    </div>
</body>
</html>