<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    abstract class Demo{
        abstract function display();
    }
    class Demo2 extends Demo{
        function display(){

            echo "This display";

        }
    } 
    $obj=new Demo2();
    $obj->display();

    ?>
   <br><br>
<?php
 //create a abstract class shape with methods area(), perimeter(), make 2 class circle , rectangle displays area and perimeter
abstract class shape{
    abstract function area();
    abstract function perimeter();

}
class circle extends shape{
    function area(){
        echo "Circle area is:" . '<br>';
}
function perimeter(){
        echo "Circle perimeter is:" . '<br>';
}
}
class rectangle extends shape{
    function area(){
        echo "Rectangle area is:" . '<br>';
}
function perimeter(){
        echo "Rectangle perimeter is:" . '<br>';
}
}
$obj1=new rectangle() ;
$obj1->area();
$obj1->perimeter();
$obj1=new circle();
$obj1->area();
$obj1->perimeter();
    ?>
    <?php
    //Same WAP as above but this prints area , perimeter when we give data
    abstract class setShape {
        abstract function area();
        abstract function perimeter();
    }

    class setCircle extends setShape {
        private $radius;

        function __construct($radius) {
            $this->radius = $radius;
        }

        function area() {
            echo "Circle Area: " . (3.14 * $this->radius * $this->radius) . 'm<sup>2</sup><br>';
        }

        function perimeter() {
            echo "Circle Perimeter: " . (2 * 3.14 * $this->radius) . "m<br>";
        }
    }

    class setRectangle extends setShape {
        private $length;
        private $breadth;

        function __construct($length, $breadth) {
            $this->length = $length;
            $this->breadth = $breadth;
        }

        function area() {
            echo "Rectangle Area: " . ($this->length * $this->breadth) . "m<sup>2</sup><br>";
        }

        function perimeter() {
            echo "Rectangle Perimeter: " . (2 * ($this->length + $this->breadth)) . "m<br>";
        }
    }

    // Create objects and display results
    $rect = new setRectangle(5, 3);
    $rect->area();
    $rect->perimeter();

    $circle = new setCircle(4);
    $circle->area();
    $circle->perimeter();


 
    ?>
    
</body>
</html>