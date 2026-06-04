<?php
$str = "Hello from php";
echo strtolower($str).'<br>';
echo strtoupper($str).'<br>';
echo str_replace("php","Laravel",$str)."<br>";
echo str_word_count($str)."<br>";
//For more strings : https://www.php.net/manual/en/ref.strings.php

$txt = "I really love PHP!";
var_dump(str_contains($txt, "love"));

$txt = "I really love PHP!";
var_dump(str_contains($txt, "Love"));

echo str_word_count("Hello world!");
echo "<br>";

//Modify Strings

$x = "Hello World!";
echo strtoupper($x);
echo "<br>";

echo strtolower($x);
echo "<br>";


echo str_replace("World", "Dolly", $x);
echo "<br>";


?>