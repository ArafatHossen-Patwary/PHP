<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constructor Method</title>
</head>
<body>
    <?php  
       class fruit{
         public $name;
         public $color;

         function __construct($name, $color){
            $this->name = $name;
            $this->color = $color;
         }
        function get_details(){
            echo "name : ". $this->name .". color : ". $this->color ."<br>";
        }

       }
       
       $apple = new fruit('Apple', 'red');
       $apple->get_details();

       $banana = new fruit('Banana', 'yellow');
       $banana->get_details();
    
    ?>
</body>
</html>