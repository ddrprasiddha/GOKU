<?php
include("../database.php");
$ID = $_GET["id"];
$sql = "DELETE FROM blogs WHERE blogs.id=$ID";
$result = $conn->query($sql);
if ($result === TRUE) {
 header("Location: ./index.php");
  exit();
}else{
    echo"Error deleting";
}

?>