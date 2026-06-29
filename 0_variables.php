<?php
$name ='Arafat';
$Age = 25;
$isFather = true;
$mony = 19.99;
$Salary = null;

echo $name;
echo "Hello {$name} <br>";
echo "Hello". $name."<br>";
echo "Hello {$name}! <br>";
echo $Age."<br>";
echo "My Age is ".$Age." I gote some mony like".$mony."<br>";
echo "My salary is".$Salary."<br>";

//print types of Variables

echo gettype($name)."<br>";
echo gettype($Age)."<br>";
var_dump($name);
echo"<br>";
var_dump($Age);
echo"<br>";

//Variable checking functions

// $name ='Arafat';
// $Age = 25;
// $isFather = true;
// $mony = 19.99;
// $Salary = null;

var_dump(is_string($name));
echo"<br>";
var_dump(is_int($Age));
echo "<br>";
var_dump(is_float($Salary));
echo "<br>";
var_dump(is_double($Salary));
echo "<br>";
var_dump(is_bool($isFather));
echo "<br>";

//Check if variable is defined
var_dump(isset($name));
echo "<br>";
var_dump(isset($nicName));


?>