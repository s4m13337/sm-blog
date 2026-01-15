<?php
    include("config.php");
    include("db.php");
    if(isset($_POST['send_message'])){
        $name = $db -> real_escape_string($_POST['name']);
        $email = $db -> real_escape_string($_POST['email']);
        $message = $db -> real_escape_string($_POST['message']);
        $db -> query("INSERT INTO messages (name, email, message, date_time) VALUES ('$name','$email','message', NOW())");
        header("Location: ../contact.php");
        exit();
    }
?>