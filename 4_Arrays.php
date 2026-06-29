<?php

$fruits = ["Apple", "Banana", "Cherry"];
echo $fruits[0] . "<br>";


echo '<pre>';
$fruits[3] = "Orange";
var_dump($fruits);
echo '</pre>';

//Mixed type of Array

$mixedArray = [15, "Apple", true];
echo '<pre>';
var_dump($mixedArray);
echo '</pre>'; 

?>