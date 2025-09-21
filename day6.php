<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class demo{
         function __destruct(){ 
    echo "This is destructor <br>";
}
        function __construct(){
            echo "This is a constructo <br>";
    }
   
}
$obj3 = new demo;

class demo1 {
        function __construct(){
            echo "This is a constructor 2 <br>";
    }
    function __destruct(){ 
    echo "This is destructor 2 <br>";
}
}
$obj2 = new demo1;
    ?>
    
    <?php
    class book{
        public $title;
        public $author;
        public $price;

        function __construct(string $title, string $author, string $price){
            $this->title = $title;
            $this->author = $author;
            $this->price = $price;
            echo $title;
            echo $author;
            echo $price . "<br>";
    }

    
}
$obj3 = new book('Chronicles of Heavenly Demon', 'Cheon ma','1 billion $');

    ?>
    <?php
    class Nice{
        public $mic;
        private $pick;
        protected $hide;
        function display(){
            echo'This displays <br>';

    }
}
class Joke extends Nice {
function display(){
    echo 'Overwrite <br>';
}
}
$n = new Joke;
$n->display();
    ?>
    <?php
    class Vehicle{
        protected $model;
        protected $price;
        protected $brand;
        function __construct(string $model, string $price, string  $brand ) {
            $this->model = $model;
            $this->price = $price;
            $this->brand = $brand;
            echo $model .'<br>';
            echo $price .'<br>';
            echo $brand .'<br>';
        }
    }
    $obj1 = new Vehicle('tata', 'Rs 100k', 'suzuki');
    class Scooter extends Vehicle {
        
}
class Bike extends Vehicle {
}
    
    ?>
    <?php
    class house{
        protected $hId;
        protected $hName;
        protected $hPrice;
        
        function setHouse(int $hId, string $hName, string $hPrice){
            $this->hId = $hId;
            $this->hName = $hName;
            $this->hPrice = $hPrice;
            // echo $hId;
            // echo $hName;
            // echo $hPrice;
    }
}
class Hdetails extends house {

    function DisplayHouseID(){
        echo 'House ID:' . $this->hId . '<br>';
}
function DisplayHouseName(){
    echo 'House Name:'. $this->hName . '<br>';
}
function DisplayHousePrice(){
    echo 'House Price:'. $this->hPrice . '<br>';
}
}
$obj = new Hdetails();
$obj->setHouse(1001, 'My Villa','100k $');
$obj->DisplayHouseID();
$obj->DisplayHouseName();
$obj->DisplayHousePrice();
    ?>
</body>
</html>