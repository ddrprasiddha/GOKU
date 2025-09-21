<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $jsonData = file_get_contents("./nepse.json");
    $obj = json_decode($jsonData);
    // print_r(value:$obj);
    // var_dump($obj);
    ?>
    <table border="1" cellspacing="0" cellpadding="5px">
    <tr>
        <th>Name</th>
        <th>Symbol</th>
        <th>Category</th>
    </tr>
    <?php foreach ($obj as $student){?>
        <tr>
            <td><?= $student->name; ?></td>
            <td><?= $student->symbol; ?></td>
            <td><?= $student->category; ?></td>
        </tr>
    <?php }; ?>
</table>
<br>
<?php
    $jsonData = file_get_contents("./world.json");
    $obj = json_decode($jsonData);
    // print_r(value:$obj);
    // var_dump($obj);
    ?>
     <table border="1" cellspacing="0" cellpadding="5px">
    <tr>
        <th>Position</th>
        <th>Country</th>
        <th>Population</th>
        <th>Yearly Change</th>
        <th>Net change</th>
        <th>Density/km</th>
        <th>Land/km</th>
        <th>Migrants net</th>
        <th>Fertility rate</th>
        <th>Median age</th>
        <th>Urban population</th>
        <th>World share</th>
    </tr>
    <?php foreach ($obj as $student){?>
        <tr>
            <td><?= $student->position; ?></td>
            <td><?= $student->country; ?></td>
            <td><?= $student->population; ?></td>
            <td><?= $student->yearly_change; ?></td>
            <td><?= $student->net_change; ?></td>
            <td><?= $student->density_per_square_km; ?></td>
            <td><?= $student->land_are_in_square_km; ?></td>
            <td><?= $student->migrants_net; ?></td>
            <td><?= $student->fertility_rate; ?></td>
            <td><?= $student->median_age; ?></td>
            <td><?= $student->urban_population; ?></td>
            <td><?= $student->world_share; ?></td>
        </tr>
    <?php }; ?>
</table>
</body>
</html>