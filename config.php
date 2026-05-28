<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "akvabud";

$conn = mysqli_connect($host, $user, $password, $dbname);

if(!$conn){
    die("Помилка підключення до бази даних");
}
?>