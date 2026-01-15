<?php
    session_start();
    include_once("includes/config.php");
    include_once("includes/db.php");

    if(isset($_POST['login'])){
        $username = $db -> real_escape_string($_POST['username']);
        $password = $db -> real_escape_string($_POST['password']);
        // Condition to check null entry
        if($username == '' || $password == ''){
            header("Location:login.php?error=blank");
            exit();
        }
        // Continue if not null
        $result = $db -> query("SELECT * FROM users WHERE user_name='$username' AND password='$password'");
        if($result -> num_rows == 1){
            $_SESSION['username'] = $username;
            header("Location:index.php");
            exit();
        } else {
            // Error condition if credentials are invalid
            header("Location:login.php?error=invalid");
            exit();
        }
    }
?>
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Personal website">
        <meta name="author" content="Soumya Sambeet Mohapatra">
        <meta name="generator" content="Hugo 0.83.1">
        <title>Login | SamHub</title>
        <!-- Bootstrap core CSS -->
        <link href="css/bootstrap.css" rel="stylesheet">
        <!-- Custom CSS for login page -->
        <link href="css/login.css" rel="stylesheet">
    </head>
    <body class="text-center">
        <main class="form-signin">
            <?php if(isset($_GET['error'])){
                switch($_GET['error']){
                    case 'no_login':
                        echo '<div class="alert alert-danger">You need to login to see this page</div>';
                        break;
                    case 'invalid':
                        echo '<div class="alert alert-danger">Invalid username or password</div>'; 
                        break;
                    case 'blank':
                        echo '<div class="alert alert-danger">Username/Password cannot be blank</div>'; 
                        break;
                }    
            }?>
            <form method="post">
                <h1 class="h3 mb-3 fw-normal">Please sign in</h1>
                <div class="form-group mb-2">
                    <input type="text" class="form-control" id="floatingInput" name="username" placeholder="Username">
                </div>
                <div class="form-group mt-2">
                    <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password">
                </div>
                <button class="w-100 btn btn-lg btn-primary" type="submit" name="login">Sign in</button>
            </form>
        </main>
    </body>
</html>
