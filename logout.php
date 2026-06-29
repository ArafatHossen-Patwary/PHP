<?php 
 session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destroy a PHP Session</title>
</head>
<body>
    <?php 
    session_unset(); // remove all sessiom Variable

    session_destroy(); // destroy the session

    echo "All session variables are now remove, and destroy";
    ?>
</body>
</html>