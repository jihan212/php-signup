<?php 
require_once 'includes/config_session.inc.php';
require_once 'includes/signup_view.inc.php';
require_once 'includes/login_view.inc.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/reset.css">
    <title>Document</title>
</head>
<body>
    <div class="login-wrap">
        <h3>
            <?php
            out_username();
            ?>
         </h3>
        <h3>Login Page</h3>

        <form action="includes/login.inc.php" method="post" >
            <input type="text" id="username" name="username" required placeholder="Username">
            <input type="password" id="password" name="pwd" required placeholder="Password">
            <input type="submit" value="Login">
        </form>
        <?php
        check_login_errors();
         ?>

        <h3>Signup Page</h3>

        <form action="includes/signup.inc.php" method="post" >
            <?php signup_inputs(); ?>

            <input type="submit" value="Login">
        </form>
    </div>

    <?php
        check_signup_errors();
    ?>

    <h3>Logout</h3>

    <form action="includes/logout.inc.php" method="post" >  
        <input type="submit" value="Logout">
    </form>
</body>
</html>