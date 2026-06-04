<?php

$age = 50;

if ($age <=12) {
    echo "Hello World";
} else if ($age < 15) {
    echo " Tata bay bay";
} else { 
    echo " You should watch Harry potter";
}


// logical operators

$age = 15;
$watched = true;

if ($age <=15 && !$watched){
    echo " You Must Watch Harry potter";
}
if ($age <=15 || !$watched){
    echo "You should Watch Harry potter";
}

// Switch

$day = 3;

switch ($day) {
    case 1:
        echo "Monday";
        break;
    case 2: 
        echo "Tuesday";
        break;
        
    case 3:
        echo "Wednessday";
        break;
    default:
    echo "Invalid day";
    
}


?>