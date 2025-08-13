
<?php
 $name = "";
 print_r($_GET);
 if(isset($_GET["btn_Name"])){
    $name = $_GET["name"];
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form basic with php</title>
</head>
<body>

    <h2>This is PHP File</h2>
    <form action="from.php" method="GET></form>
     
        <label for="n">Give your name:</label><br>

        <input type="text" name="name" id="n"><br><br>
        
        <input type="submit" value="submit" name="btn_Name">
    </form>
    <h2>My name is <?php echo $name; ?> </h2>
</body>
</html>