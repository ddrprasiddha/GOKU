<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
// Defining a class
class table {
    public $id;
    public $name;
    public $value;
    public $phone;
    public $email;
    public $img;

    public function __construct($id, $name, $value, $phone, $email, $img) {
        $this->id = $id;
        $this->name = $name;
        $this->value = $value;
        $this->phone = $phone;
        $this->email = $email;
        $this->img = $img;
    }
}

// Array of objects
$data = [
    new table(1, "Nikol", 2.2, 9826167735, "abc@gmail.com", "./forphp.png"),
    new table(2, "Future", 3.5, 9826167735, "abc@gmail.com", "./forphp.png"),
    new table(3, "PHP", 4.7, 9826167735, "abc@gmail.com", "./forphp.png"),
];
?>

<h3>Table Using Objects in PHP</h3>

<table border="1" cellpadding="5" cellspacing="0">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Value</th>
      <th>Phone No.</th>
      <th>Email</th>
      <th>Image</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($data as $person): ?>
      <tr>
        <td><?= $person->id ?></td>
        <td><?= $person->name ?></td>
        <td><?= $person->value ?></td>
        <td><?= $person->phone ?></td>
        <td><?= $person->email ?></td>
        <td><img src="<?= $person->img ?>" width="80"></td>
        <td>
          <button>Submit</button>
          <button>Edit</button>
          <button>Delete</button>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<br>
<?php
//making table using object for multiple data 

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
        <th>Name</th>
        <th>Last Name</th>
        <th>Address</th>
        <th>Contact</th>
        <th>Email</th>
        <th>image</th>
        <th>button</th>
    </tr>
    <?php foreach ($students as $student){?>
        <tr>
            <td><?= $student->name; ?></td>
            <td><?= $student->lastname; ?></td>
            <td><?= $student->address; ?></td>
            <td><?= $student->contact; ?></td>
            <td><?= $student->email; ?></td>
            <td> <img src="<?= $student->image; ?>" height="100" width="100"></td>
             <td><?= $student->button; ?></td>
        </tr>
    <?php }; ?>
</table>
<br>
<?php
//This is simple form
$data = [
   (object)[1, "Nikol", 2.2,9826167735,'abc@gmail.com','./forphp.png'],
   (object)[2, "Future", 3.5,9826167735,'abc@gmail.com','./forphp.png'],
   (object)[3, "PHP", 4.7,9826167735,'abc@gmail.com','./forphp.png']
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
          <td><?= $row -> {'0'} ?></td>             
          <td><?= $row -> {'1'} ?></td>
          <td><?= $row -> {'2'} ?></td>
          <td><?= $row -> {'3'} ?></td>
          <td><?= $row -> {'4'} ?></td>
          <td><img src="<?= $row -> {'5'}?>" height="100px" width="100px"> </td>
          <td>
            <button>Submit</button>
            <button>edit</button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <br>
</body>
</html>