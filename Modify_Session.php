<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify a PHP Session Variable</title>
</head>
<body>
    <?php 
     $_SESSION["favColor"]="yellow";
     print_r($_SESSION);
    ?>
</body>
</html>