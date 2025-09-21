<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mysqlday";



try {
$conn = new mysqli($servername, $username, $password, $dbname);
echo"Sql is connected successful.";
}catch(Exception $e){
echo "error detected.";
}    

?>