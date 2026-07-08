<?php
session_start();

include 'inc\autentica.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    if (authenticate($user, $pass)) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $user;  // Corrected variable name from $username

        // Redirect to the specified URL or homepage
        if (isset($_POST['redirect']) && !empty($_POST['redirect'])) {
            $redirect_url = htmlspecialchars($_POST['redirect']);
            header("Location: $redirect_url");
        } else {
            header("Location: homepage.php");
        }
    } else {
        header("Location: login.php?error=1");
    }
    exit();
}
?>