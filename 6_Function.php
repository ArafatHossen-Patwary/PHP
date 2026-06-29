<?php

function myMessage() {

 echo "Hello";

}
myMessage();

// parameters passing
function familyName($name,$yer) {

 echo "There name is $name and he or she born in $yer . <br>";
 
 }

familyName("Arafat","1999");
familyName("Rafsan","1998");
familyName("Anik","1988");
familyName("Rahat","1980");





function hight( $hig = 50){
    echo "The hight is : $hig. <br>";
}

hight(350);
hight();









?>