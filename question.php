<?php
// ===============================
// PHP Basic Exercises
// ===============================

// 1. Declar Variables & Constants 

$fname = "Md. Nuruzzaman";
$lname = "Nadeem";

echo "My name is $fname $lname";

echo "<br>";

define("Phone", 1922745118);
echo Phone;

echo "<br>";
define("PI", 3.1416);
echo PI;

echo "<br>";
//  Print the name, age, and PI using echo

// 2. Arithmetic Operators

//  Find and echo sum, difference, multiplication, division, modulus
$a = 10;
$b = 3;

$sum = $a + $b;
echo $sum;
echo "<br>";
$diffrence = $a - $b;
echo $diffrence;

echo "<br>";

$multiplication = $a*$b;
echo $multiplication;

echo "<br>";
$division = $a/$b;
echo $division;

echo "<br>";

$modulus = $a % $b;

echo $modulus;


echo "<br>";
// 3. Assignment Operators
$num = 5;
//  Use +=, -=, *=, /=, %= and echo results

echo ($num += 10);
echo "<br>";

echo ($num -= 2);
echo "<br>";


echo ($num *= 5);
echo "<br>";

echo ($num /= 13);
echo "<br>";

echo ($num %= 5);
echo "<br>";

// 4. Comparison Operators
$x = 10;
$y = "10";

//  Compare with == and ===, print results

if($x===$y){
    echo "value of x and y are equal";
}else{
    echo "value of x and y are not equal";
}

// 5. Type Casting
$val = "15.7";
//  Cast to integer and float, print both
$integer = (int)"15.7";
$float = (float)"15.7";

echo "<br>$integer <br> $float";
// 6. DIE Function
//  Uncomment to stop script with message
echo "<br>";
// die("Stopping script here!");
echo "<br>";
// 7. sprintf() 
$firstName = "John";
$lastName = "Doe";
//  Use sprintf and printf to format "Name: John Doe"
echo ("Name: $firstName $lastName <br>");


// 8. print_r()
$array = ["Apple", "Banana", "Mango"];
//  Print array in human-readable form
print_r($array);
// 9. echo
//  Echo a sentence about you with HTML formatting
echo ("<br>My favorite food is Khichuriiii!");

// 10. print
//  Use print to output a string
print("<br>My favorite food is Khichuriiii!");
// 11. Comparison Practice
$m = 20;
$n = 15;
//  Check if $m > $n and echo true/false
if ($m>$n) {
    echo "<br>true<br>";
} else {
    echo "<br>false<br>";
}

// 12. Type Casting with Arrays
$numStr = "123";
//  Cast to integer and array, print both
$numint = (int) "<br>123";
$numarry = (array) "<br>123";

echo $numint;
print_r($numarry);  

// 13. Arithmetic Challenge
$price = 50;
$discount = 10; // percent
//  Calculate discounted price

$discPrice = 50-50*(10/100);
echo $discPrice;



?>