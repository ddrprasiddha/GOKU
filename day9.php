<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //static properties

    class dtta{
        public static $name = 'Nikol';
        public static $age = 27;
        public static function miko($name, $age){
            self::$name = $name . '<BR>';
            echo self::$name;
            self::$age = $age . '<BR>';
            echo self::$age;

            // echo'<BR>This is a static function';
        }

    }
    echo dtta :: $name . '<BR>'; 
    dtta::$name = "Ram<BR>";
    echo dtta :: $name;
    echo dtta :: $age . '<BR>';
    dtta :: miko('hari',12);
    // dtta::miko();
    ?>
    <br>
<br>
<?php
//imagine you are building a website where can login, you want to keep track of how many user login 2 static one property (loggeduser) and one method (totaluser)  

class User {
    public static $loggedUsers = 0;
    public function __construct() {
        self::$loggedUsers++;
    }

    public static function totalUsers() {
        echo "Total logged-in users: " . self::$loggedUsers . "<br>";
    }
}


$user0 = new User();
$user1 = new User();
$user2 = new User();
$user3 = new User();

User::totalUsers(); 



?>
<br>
<h1>addition,substraction,multiplication and division</h1>
<form action="">
     <div class="">
              <label >Num 1</label>
              <input type="text" name="num1">
            </div>
            <div class="">
              <label >Num 2</label>
              <input type="text" name="num2">
            </div>

        <button name="operation" value="add">Add</button>
        <button name="operation" value="sub">Sub</button>
        <button name="operation" value="mul">Multiply</button>
        <button name="operation" value="div">divide</button>
</form>
<?php
 if (isset($_GET['num1'], $_GET['num2'], $_GET['operation'])) {
        $a =  $_GET['num1'];
        $b =  $_GET['num2'];
        $op = $_GET['operation'];

        if ($op == "add") $result = $a + $b;
        if ($op == "sub") $result = $a - $b;
        if ($op == "mul") $result = $a * $b;
        if ($op == "div") $result = ($b != 0) ? $a / $b : "Cannot divide by zero!";

        echo "<h3>Result: $result</h3>";
    }

?>
</body>
</html>