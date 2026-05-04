<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "db_tourists_management";
//create connection
$conn = new mysqli($servername, $username, $password, $database, 3306);
//check connection
if($conn -> connect_error ){
    die("Connection Failed: " . $conn -> connect_error);
}
?>