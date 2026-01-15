<?php
    
    // Establish connection with database
    $db = new SQLite3("s4m13337.db");
    
    // Abort if connection fails
    if($db -> connect_error){
        die("Connection error: ".$db->connect_error);
    }
?>