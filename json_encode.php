<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>json_encode</title>
</head>
<body>
    <?php   
        $data = array(
            "name"=>"Arafat",
            "Age"=> 25,
            "city"=> "Dhaka"
        ); 
      $json = json_encode($data);

      echo $json;
    ?>
</body>
</html>