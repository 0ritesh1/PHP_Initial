<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Q4</title>
</head>
<body>
    <form action="" method="GET">
        Username:
        <input type="text" name="name" id="">
        <br>
        Password:
        <input type="number" name="password" id="">
        <br>
        Terms and Conditions:
        <input type="checkbox" name="checked" value="Agree" id="">
        <br>
        <button type="submit">Submit</button>
    </form>

</body>
</html>

<?php
    
    if($_SERVER["REQUEST_METHOD"]==="GET"){
        $username = $_GET["name"];
        $password = $_GET["password"];
        $terms_and_conditions = isset($_GET["checked"])?"Agree":"Not Agree";

        echo "Welcome, $name, Your have $checked to the terms and conditions".
    }
?>