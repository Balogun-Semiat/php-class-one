<?php

$serverName = 'localhost';
$userName = 'Semiat';
$password = '12345';
$dbName = 'first-class';


$conn = mysqli_connect($serverName, $userName, $password, $dbName);

if(!$conn){
    die . mysqli_connect_error($conn);
}

?>