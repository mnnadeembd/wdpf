<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication</title>
</head>
<body>
    <div>
        <form action="multiplication.php" method="get">
            <label for="number">Give me a number into the box:</label>
            <input type="number" name="number" id=""><br>
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>


    <?php
    if (isset($_GET['submit'])) {
        $multiplicationNumber = $_GET['number'];

        $html = "<ul>";
        for ($i=1; $i<= 10; $i++) { 
            $result = $multiplicationNumber*$i;
            $html.="<li>{$multiplicationNumber} X {$i} = {$result}</li>";
        }
        $html.= "</ul>";
        echo $html;
    }
    ?>
    
</body>
</html>