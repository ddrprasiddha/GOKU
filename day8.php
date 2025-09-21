<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    interface Day{
        public function display();  
    }
    class Dd implements Day{
        public function display(){
            echo "This displays <br>";
        }
    }
$o = new Dd();
$o->display();


//create an interface called payment with method pay ($amount) make three classes cashpayment, cardpayment, esewapayment and display info

interface Payment{
    public function Pay($amount);

}
class Cashpayment implements Payment{
    public function Pay($amount){
        $this ->amount = $amount;
        echo"Payment is done through cash:" . $amount . '<br>';
    }
}
class Cardpayment implements Payment{
    public function Pay($amount){
        $this ->amount = $amount;
         echo"Payment is done through card:" . $amount . '<br>';
    }
}

    class Esewapayment implements Payment{
    public function Pay($amount){
        $this ->amount = $amount;
         echo"Payment is done through esewa:" . $amount . '<br>';
    }
}
$CH = new Cashpayment();
$CH->Pay("Rs 1000");
$C = new Cardpayment();
$C->Pay("Rs 1000");
$E = new Esewapayment();
$E->Pay("Rs 1000");
 

   //create an abstract class vehicles with brand, model, year, fuel having abstract methods start(), stop(), getDetails() define interface fuel with method refuel(int $liter)

   abstract class vehicles{
     Protected $model;
     Protected $year;
     Protected $brand;
     Protected $fuel;


    function __construct($model, $year, $brand, $fuel){
        $this ->model = $model;
        $this ->year = $year;
        $this -> brand = $brand;
        $this ->fuel = $fuel;
    }
     abstract function start();
     abstract function stop();
    abstract function getdetails();
   } 
   interface fuel{
    public function refuel(int $liter);
   }


   
  class elecBike extends Vehicles implements fuel{
        public function start() {
        echo "{$this->brand} {$this->model} started.<br>";
    }

    public function stop() {
        echo "{$this->brand} {$this->model} stopped.<br>";
    }

    public function getDetails() {
        echo "Brand: {$this->brand}, Model: {$this->model}, Year: {$this->year}, Fuel: {$this->fuel} liters<br>";
    }
    public function refuel(int $liter) {
        $this->fuel+=$liter;
    }
}
 $mybu = new elecBike(201,2002,'toto',1000);
  $mybu->start();
  $mybu->stop();
  $mybu->refuel(1000);
  $mybu->getdetails();
  


    ?>
</body>
</html>