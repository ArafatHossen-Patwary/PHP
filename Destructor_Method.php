<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destructor Method</title>
</head>
<body>
    <?php
        class fruits{
           public $name;
           public $color;

           function __construct($name, $color){
            $this ->name = $name;
            $this -> color = $color;
           }
          function __destruct()
          {
            echo "Name : ". $this->name ."  color : ". $this -> color."<br>";
          }
          
       
        }
    
       
        $apple= new fruits('Apple','red');
        $banab= new fruits('banana','yellow');
    
    ?>
</body>
</html>