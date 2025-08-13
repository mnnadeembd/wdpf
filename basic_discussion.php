<?php
echo "<h1>PHP Basic</h1>"; 
echo "All forms of politics banned at DU halls: proctor <br/>";
 print("Microsoft's ASP");

 echo "<br>";
 $abc = print("Hello! Mr Nadeem, You are welcome to php world.");
 echo "<br>";
 define("PI", 3.1416);
 echo "<br>";

 echo PI;
 echo "<br>";

 $fname = "md. Nuruzzaman";
 $lname = "Nadeem";

 echo "My name is $fname $lname";
 $uf = strtoupper($fname);

 echo "<br>";
 echo "My name is $uf";

 echo "<br>";
 printf("My nick name is %s %s", strtoupper($fname), strtolower($lname));
 echo "<br>";

 $sprint = sprintf("My name is %s %s", strtoupper($fname), strtolower($lname));

 echo $sprint;
 echo "<br>";

 $studentList = ["Jamal", "Kamal", "Nadeem", "Habib"];
 print_r($studentList);

 echo "<br>";

 $student = ["Name"=>"Nadeem", "Age"=>29, "Address"=>"Zigatola"];

 print_r($student);
 echo "<br>";
 echo $studentList[0];
 echo "<br>";
 $student = (object) ["Name"=>"Nadeem", "Age"=>29, "Address"=>"Zigatola"];
 echo "<br>";

 print_r(json_encode($student));

 echo "<br>";
 echo "<br>";

$array = ["Apple", "Banana", "Cherry"];
print_r($array);

 ?>


