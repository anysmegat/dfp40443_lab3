<?php
$password = 'PASSWORD_SENDIRI';

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

echo $hashedPassword;
?>
