<?php
// a. single & double quotes
$str1 = 'This is Toyota';
$str2 = "This is Mercedes";

echo $str1 . "<br>";
echo $str2 . "<br>";

// b. concatenation
$model = "Audi";
$price = 5000000;
echo "Car: " . $model . " Price: " . $price . "<br>";

// c. strpos
$text = "This is a Audi car";
echo strpos($text, "Audi") . "<br>";

// d. str_replace
echo str_replace("Audi", "BMW", $text) . "<br>";

// e. string functions
echo strlen($text) . "<br>";
echo strtolower($text) . "<br>";
echo strtoupper($text) . "<br>";
echo trim("  Hello  ") . "<br>";
echo substr($text, 1, 10) . "<br>";
?>