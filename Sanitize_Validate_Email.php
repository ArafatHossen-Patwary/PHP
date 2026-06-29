<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanitize and Validate an Email</title>
</head>
<body>
    <?php  
    $email = "arafathn1299@gmail.com";
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if(filter_var($email, FILTER_VALIDATE_EMAIL)== true){
        echo ("$email is Valid email adress");
    }else{
       echo ("$email is not a Valid email adress"); 
    }
    ?>
</body>
</html>