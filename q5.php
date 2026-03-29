<?php
// a. for loop (index array)
$cars = array("Toyota", "BMW", "Mercedes");

for($in=0; $in<count($cars); $in++){
    echo $cars[$in] . "<br>";
}

// b. foreach (associative array)
$car_price = array(
    "Toyota" => 2000000,
    "BMW" => 3000000,
    "Tesla" => 5000000
);

foreach($car_price as $car => $price){
    echo $car . " = " . $price . "<br>";
}

// c. array functions
array_push($cars, "BMW");
array_pop($cars);

$newArray = array_merge($cars, array("Audi"));
print_r($newArray);

$slice = array_slice($cars, 1, 3);
print_r($slice);

$keys = array_keys($car_price);
print_r($keys);
?>