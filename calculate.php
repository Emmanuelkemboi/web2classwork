<?php
echo "BACKEND";
$num1= $_GET['num1'];
$num2= $_GET['num2'];
$sum= $num1+$num2;
echo "THE NUMBER 1: " .$num1;
echo "<br>";
echo "THE NUMBER 2 :" .$num2;
echo "<br>";
echo "THE SUM OF THE TWO NUMBERS :".$sum;
echo "<br>";
echo "THE AREA AOF A TRIANGLE ";
$height= $_GET['height'];
$baselenght= $_GET['baselength'];
$area=($height*$baselenght)/2;
echo "the area of the triagle is :" .$area;
?>