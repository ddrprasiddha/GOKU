<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $arrray = [
        (object)['nikol',123,'ctwn'],
        (object)['ram',133,'ktm']
    ];
    foreach( $arrray as $key => $a ) {
        echo $key . ' And its value ' . $a->{'0'};
    }    


    ?>
    <?php
    $students = [
    (object)[
        'name' => 'Gunjan',
        'lastname' => 'Kandel',
        'address' => 'Kathmandu',
        'contact' => '9812345678',
        'email' => 'gunjan@example.com',
        'image'=>'./forphp.png',
         'button'=>'<button>edit</button><button>submit</button>'
    ],
    (object)[
        'name' => 'Sita',
        'lastname' => 'Adhikari',
        'address' => 'Pokhara',
        'contact' => '9807654321',
        'email' => 'sita@example.com',
        'image'=>'./forphp.png',
        'button'=>'<button>edit</button><button>submit</button>'
    ]
];
?>

<table border="1" cellspacing="0" cellpadding="5px">
    <tr>
        <th>SN</th>
        <th>Name</th>
        <th>Last Name</th>
        <th>Address</th>
        <th>Contact</th>
        <th>Email</th>
        <th>image</th>
        <th>button</th>
    </tr>
    <?php foreach ($students as $key => $a){?>
        <tr>
            <td><?= $key + 1 ?></td>
            <td><?= $a->name; ?></td>
            <td><?= $a->lastname; ?></td>
            <td><?= $a->address; ?></td>
            <td><?= $a->contact; ?></td>
            <td><?= $a->email; ?></td>
            <td> <img src="<?= $a->image; ?>" height="100" width="100"></td>
             <td><?= $a->button; ?></td>
        </tr>
    <?php }; ?>
</table>
<br>
<?php
class stds{
    public $name;
    private $age;
    protected $address;

function display(){
    {
        // echo 'Name:' . $name;
        // echo 'Age:' . $age;
        // echo  ' Address:' . $address;
        echo $this->name;
        
    }
}
}
$obj = new stds;
$obj->name = 'Pun'.'<br>';
$obj->display();
// $obj->display('niko ', 21 , ' ctwn' . '<br>');
// $obj->display('nikol ', 21 , ' ctwn' . '<br>');
// $obj->display('gaurav ', 21 , ' ctwn' . '<br>');


//make a car class with properties brand , color , price
class car{
    public $brand;
    public $price;
    public $color;

    function display(string $brand, int $price, string $color){

        echo $brand;
        echo $price;
        echo $color . '<br>';
}
}
$car = new car;
$car->display('maruti ', 1929929, ' red');
$car->display('volvo ', 1929929, ' brown');
$car->display('tata ', 1929929, ' grey');


?>
<?php
class bankAcc{
    public $accuntnum;
    public $balance;

    function getbalance(){
        echo $this->accuntnum;
        echo $this->balance;
} 
}
$blc = new bankAcc;
$blc->accuntnum = 1;
$blc->balance = ' Rs 10000';
$blc->getbalance();

?>
<br>
<br>

<?php
class student {
    public $name;
    public $age;
    public $address;
    public $rollNo;
    public $grade;

    function beforestdsinfo(){
        echo "Name: $this->name <br>";
        echo"Age: $this->age <br>";
        echo "Address: $this->address <br>";
        echo "rollNO: $this->rollNo <br>";
        echo "Grade: $this->grade <br>";
}
}
$std = new student;
$std->name = 'Nikol';
$std->age = 12;
$std->address = 'Ctwn';
$std->rollNo = 21;
$std->grade = 6;
$std->beforestdsinfo();



class stdsinfo {
    public $name;
    public $age;
    public $address;
    public $rollNo;
    public $grade;

    function afterstdsinfo(){
        echo "Name: $this->name <br>";
        echo"Age: $this->age <br>";
        echo "Address: $this->address <br>";
        echo "rollNO: $this->rollNo <br>";
        echo "Grade: $this->grade <br>";
}
}
$std = new stdsinfo;
$std->name = 'Gaurav';
$std->age = 21;
$std->address = 'Ctwn';
$std->rollNo = 25;
$std->grade = 6;
$std->afterstdsinfo();





?>
</body>
</html>