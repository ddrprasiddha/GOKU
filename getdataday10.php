<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h1>Submitted Data</h1>
  <?php

echo "Name:" . $_SESSION["name"].'<br>';
echo "Email:" . $_SESSION["email"].'<br>';
echo "Password:" . $_SESSION["password"].'<br>';
?>
</body>
</html>
