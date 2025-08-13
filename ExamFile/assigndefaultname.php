<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ans to the Question no. 5</title>
</head>
<body>
    <div>
        <form action="assigndefaultname.php" method="GET">
            <h3>Q3: Assign default name using "ternary".</h3>

            <label for="name">Write your name</label>
            <input type="text" name="name" id="name"><br>
            <button type="submit" name="submit">Submit</button>

        </form>
        <?php
        if (isset($_GET['submit'])) {
            $name = $_GET['name'];
            ternarry($name);
        }

        function ternarry($name){
             $Print = ($name)?$name:"Greetings!";
            echo $Print;
        }

        ?>
    </div>
</body>
</html>