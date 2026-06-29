<?php 
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retrieve PHP Session Variable Values</title>
</head>
<body>
<?php
  if(isset($_SESSION["favColor"])) {
    echo " Favorit color is " .  $_SESSION["favColor"]."<br>";
    echo "Favorit Animal is ". $_SESSION["favAnimal"];
  }else{
    echo "No session Data found";
  }
?>
</body>
</html>