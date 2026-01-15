<?php
    // Establish connection with database
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    // Abort if connection fails
    if($db -> connect_error){
        die("Connection error: ".$db->connect_error);
    }
?>