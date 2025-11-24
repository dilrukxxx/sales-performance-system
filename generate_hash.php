<?php

$password_to_hash = "pass123"; 


$hash = password_hash($password_to_hash, PASSWORD_DEFAULT);


echo "<h1>Password: $password_to_hash</h1>";
echo "<h3>Copy this Hash:</h3>";
echo "<input type='text' value='$hash' style='width: 100%; padding: 10px;'>";
?>