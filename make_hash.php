<?php
$myPassword = 'Admin@123';

$result = password_hash($myPassword, PASSWORD_BCRYPT);

print($result);
?>
