<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   
</head>
 
<body>
    <?php 
    //this is a single line comment
    #this ia a sinle line comment
    /* this is multiple
    line comment.
    */
    $array=[1,'nikol',2.2];
    $array[1]='nikol gaurav magar';
    print_r(value:$array);
    print_r(value: $array[1].'<br>');
    print_r(value: $array[2]);

    $asso=[
        'name' => 'Nikol',
        'email' => 'npg@gmail.com'
    ];
    print_r($asso);
    print_r('<br>'.$asso['name']);
    print_r('<br>'.$asso['email']);

    for($i= 0;$i<10;$i++){
        echo '<br>' . $i;
    }


    $a=2;
    
    for ($i= 1;$i<10;$i++){
        echo '<br>'. $mult=$a*$i . '<br>';
    }


?>

<?php
$data = [
    [1, "Nikol", 2.2,9826167735,'abc@gmail.com','./forphp.png'],
    [2, "Future", 3.5,9826167735,'abc@gmail.com','./forphp.png'],
    [3, "PHP", 4.7,9826167735,'abc@gmail.com','./forphp.png']
];
?>

  <h3>Simple Table in PHP</h3>
  <table border="1" cellpadding="2" cellspacing="0">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Value</th>
        <th>Phone no.</th>
        <th>Email</th>
        <th>Img</th>
        <th>action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($data as $row): ?>
        <tr>
          <td><?= $row[0] ?></td>             
          <td><?= $row[1] ?></td>
          <td><?= $row[2] ?></td>
          <td><?= $row[3] ?></td>
          <td><?= $row[4] ?></td>
          <td><img src="<?= $row[5] ?>" height="100px" width="100px"> </td>
          <td>
            <button>Submit</button>
            <button>edit</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

<br>

<table border="1" cellspacing="0" cellpadding="5">
    <tr>
        <th>Sn</th>
        <th>Name</th>
    </tr>
    <?php
    for ($i= 0;$i< 5;$i++){ ?>
        <tr>
          <td><?php echo '5*' . $i ?></td>
          <td><?php echo 5* $i ?></td>
        </tr>
    <?php } ?>
    
</table>

<?php
$arrays = ['nikol', 'gaurav', 'pun'];
foreach ($arrays as $a){
    echo $a . " ";
}
?>
<br>
<?php
$a = 1;
while ($a <= 10){
  echo 'This is a loop<br>';
  $a++;
}



function name(int $a, string $b)
{
  echo $a.' '. $b;
}
name(100, 'nikol');
?>
<br>

<?php 

function check($marks, $passingmarks){


  if($marks >= $passingmarks){
    echo 'pass';
}
else{
  echo 'fail';
}
}
$marks=50;
$passingmarks=25;
check($marks, $passingmarks);
?>
<br><p><b>alternative way</b></p>
<?php
function checkmark($stdmarks, $stdpassingmarks){


  if($stdmarks >= $stdpassingmarks){
    return 'pass';
}
else{
  return 'fail';
}
}
$marks=20;
$passingmarks=25;
$result = checkmark($marks, $passingmarks);
echo "This student has : $result";
?>
<br>
<?php
 $arrayy=(object)['name'=>'nikol gaurav magar','rank'=>87878];
    print_r(value:$arrayy);
echo $arrayy -> name.'<br>'; 
echo $arrayy -> rank;






?>


</body>
</html>