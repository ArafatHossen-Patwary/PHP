<?php
$str = "Hello from php";
echo strtolower($str).'<br>';
echo strtoupper($str).'<br>';
echo str_replace("php","Laravel",$str)."<br>";
echo str_word_count($str)."<br>";
//For more strings : https://www.php.net/manual/en/ref.strings.php

//Numbers and some Arithmetic operations

$x = 15;
$y = 2;

echo $x + $y;
echo "<br>";

$z = $x + $y;
echo $z ."<br>";

echo $x - $y;
echo "<br>";

echo $x * $y;
echo "<br>";

echo $x / $y;
echo "<br>";

echo $x % $y;
echo "<br>";


echo $x ** $y; // x in power y
echo "<br>";

$y++; //Increment
echo $y. "<br>";

$y--; //Dicrement
echo $y. "<br>";

$y +=2; //Increment
echo $y. "<br>";

$y -=2; //decrement
echo $y. "<br>";

// $x = 15;
// $y = 2;

echo min($x, $y); echo "<br>";
echo max($x, $y); echo "<br>";
?>