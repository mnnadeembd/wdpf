<?php
// 1. Defining and Calling Function.

function fullName(){
    $fname="Nusaibah";
    $lname="Afreen";
    echo $fname." ".$lname;
}
// fullName();


// 2. Function Parameters
// (a) Default Parameter
function sayHello($a="Sir"){
echo "Hello $a";
}
// sayHello();
// sayHello("Khaled");
// sayHello("Maksud");

// (b) Optional Parameters
function add($a, $b=0){
    return $a + $b;
}
echo add(10, 0);

(c) Argument
?>