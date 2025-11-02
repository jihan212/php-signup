<?php

declare(strict_types=1);

function out_username(){
    if (isset($_SESSION['user_id'])) {
        echo "<p>Welcome, " . htmlspecialchars($_SESSION['user_username']) . "!</p>";
    } else {
        echo "<p>Please log in.</p>";
    }
}

function check_login_errors(){
    if (isset($_SESSION['errors_login'])) {
        $errors = $_SESSION['errors_login'];

        echo "<br>";

        foreach ($errors as $error) {
            echo "<p style='color: red;'>" . htmlspecialchars($error) . "</p>";
        }

        unset($_SESSION['errors_login']);
    } else if ( isset($_GET['login']) && $_GET['login'] === 'success' ) {
        echo "<p style='color: green;'>Login successful!</p>"; 
    }
}