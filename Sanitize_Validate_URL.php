<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanitize and Validate an URL</title>
</head>
<body>
    <?php  
    $url = "https://www.w3schools.com/php/php_filter.asp";
    $url = filter_var($url, FILTER_SANITIZE_URL);

    if(filter_var($url, FILTER_VALIDATE_URL)== true){
        echo ("$url is Valid url ");
    }else{
       echo ("$url is not a Valid url"); 
    }
    ?>
</body>
</html>