<?php
session_start();
$_SESSION["name"] = "Gaurav";
$_SESSION["age"] = 12;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo $_SESSION["name"]."<br>";
    echo $_SESSION["age"];
    ?>
</body>
</html>