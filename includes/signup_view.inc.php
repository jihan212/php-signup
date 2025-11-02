<?php 

declare(strict_types=1);   

function signup_inputs(){
    
    if (isset($SESSION["signup_data"]["username"]) && !isset($_SESSION["errors_signup"]["username_taken"])){
       echo '<input type="text" name="username" placeholder="Username" value="'. $SESSION["signup_data"]["username"] .'">';
    } else {
        echo '<input type="text" name="username" required placeholder="Username">';
    }

    echo '<input type="password" name="pwd" placeholder="Password">';

    if (isset($SESSION["signup_data"]["email"]) && !isset($_SESSION["errors_signup"]["email_used"]) && !isset($_SESSION["errors_signup"]["email_invalid"])){
       echo '<input type="text" name="email" placeholder="email" value="'. $SESSION["signup_data"]["email"] .'">';
    } else {
        echo '<input type="text" name="email" placeholder="email">';
    }
}

function check_signup_errors(){
    if (isset($_SESSION['errors_signup'])) {
        $errors = $_SESSION['errors_signup'];
        unset($_SESSION['errors_signup']);

        echo "<br>";

        foreach ($errors as $error) {
            echo "<p style='color: red;'>" . htmlspecialchars($error) . "</p>";
        }

        return $errors;
    } else if( isset($_GET['signup']) && $_GET['signup'] === 'success' ) {
        echo "<p style='color: green;'>Signup successful!</p>"; 

    }
}