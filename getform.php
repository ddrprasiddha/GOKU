<?php
 echo (isset($_GET['name']) ? $_GET['name']: ''). '<br>';
 echo (isset($_GET['email']) ? $_GET['email']: ''). '<br>';
 echo (isset($_GET['password']) ? $_GET['password']: ''). '<br>';

?>
<p>ADD:<?php echo $_POST['num1'] + $_POST['num2']?></p>
<p>SUB:<?php echo $_POST['num1'] - $_POST['num2']?></p>
<p>MUL:<?php echo $_POST['num1'] * $_POST['num2']?></p>
<p>DIV:<?php echo $_POST['num1'] / $_POST['num2']?></p>