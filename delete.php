<?php   //name of file is delete.php
    include 'connect-database.php';
    if (isset($_GET["id"])) {
        $id = $_GET["id"];
        $update_at = date('Y-m-d H:i:s'); //get current datetime
        $sql = "UPDATE tourists 
                SET is_active=0, update_at = '$update_at'
                WHERE tourist_id=$id";
        $conn->query($sql);
        echo "Record deleted successfully";
        //redirect to index page
        header("location: index-tourists.php");
        exit;
    }
?>