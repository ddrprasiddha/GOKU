<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>hi <?php
    $a = 'prasidha';
    $number = 123;
    $float = 1.2;
    $array = [1,'ram'];
    $bool = true;
    $associative = [
        'name' => 'Nikol',
        'email' => 'npg@gmail.com'
    ];
    $c = 3;
    $d = 4;
    $add = $c + $d;
    $sub = $d - $c;
    echo $add;
    echo $sub;
    echo $a;
    echo $number;
    echo $float;
    print_r(value: $array);
    print_r(value: $associative);
    echo $bool;
    ?></h1>
    <p>Address:<?php
    $b = 'Bharatpur-10';
    echo $b;

    if($c < 12){
        echo "This is smaller than 12.";

    }elseif($c > 12){
        echo "This is greater than 12.";
    }
    elseif($c == 12){
        echo "This is equal to 12. ";
    }
    else{
        echo  "This is not a number.";
    }




    $day = 'sunday';
    // write a program to print if it is sunday or monday.
    if($day == 'sunday' && $day == 'monday' ){
        echo 'This is the desired day';
    }else{
        echo 'This is not desired day';
    }

    $age = 18;
    $hasliscience = true;
     if($age >= 18 && $hasliscience ){
        echo 'Eligible.';
    }else{
        echo 'Not eligible.';
    }

    echo $c > 12 ? 'This is greater than 12' : 'This is smaller than 12';

    $name = 'ramit';
    $age = 19;
    echo $name . $age;

    echo "<h1> Hi Brother </h1>";
    echo "<h2> Hi Brother </h2>";
    echo "<h3> Hi Brother </h3>";
    echo "<h4> Hi Brother </h4>";

    // WAP having &password = 'admin' and only prints imgb if the  pass is admin
    $password = 'ad';
    if( $password == 'admin'){
        echo "<img src='https://media1.thrillophilia.com/filestore/v7h4ylcvnjh7dkpxg85jgw5gfqx4_IMG%20World%20Dubai%20Fun%20(1).jpg' height='200px' width='300px'>";
    }else{
        echo '<iframe width="600px" height="500px" src="https://www.youtube.com/embed/MFG1B9ubAa0" title="[SHOWTIME] VISIONARY LAKAKA IS HERE TO SHOW DROGBA HOW IT’S DONE 🗿 | eFot Bal 26" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>';
    }





    ?></p>
    


</body>
</html>