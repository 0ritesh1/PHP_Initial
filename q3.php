<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Q3</title>
</head>
<body>
    <form action="" method="POST">
        Name:
        <input type="text" name="name" id="">
        <br>
        Phone no.:
        <input type="number" name="phone" id="">
        <br>
        Car Brand:
        <select name="brand" id="">
            <option value="Toyota">Toyota</option>
            <option value="Ford">Ford</option>
            <option value="Tesla">Tesla</option>
        </select>
        <br>
        <button type="submit">Submit</button>
    </form>

</body>
</html>

<?php
    
    if($_SERVER["REQUEST_METHOD"]==="POST"){
        $name = $_POST["name"];
        $phone_no = $_POST["phone"];
        $car_brand = $_POST["brand"];

        echo "Hello, $name. Your Phone No. $phone and your preferred Car brand is $brand".
    }
?>