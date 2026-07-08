<?php
if(session_id() == "") session_start();

require_once "inc/config.inc.php";

if (@$_REQUEST['logout']) {
	unset($_SESSION['user']);
	unset($_SESSION['iduser']);
	header("Location: login.php");
    exit();
}

if (@$_POST['user'] && @$_POST['pass']){  //cames from login form

	$uuser= mysqli_real_escape_string($link, $_POST['user']);
	$upass= mypass($_POST['pass']);   /// encription of database

	$sql="SELECT id FROM users WHERE pass='$upass' AND user='$uuser'";
	$result = mysqli_query( $link, $sql);
	$num = mysqli_num_rows ($result);

	if ($num<1) {
		header("Location: login.php?error=invalid_credentials");
        exit();
	} else {
		$row = mysqli_fetch_assoc($result);
		$iduser=$row['id'];

		$_SESSION['user'] = $uuser;  // saves user in session
		$_SESSION['iduser'] = $iduser;

		// Checks if there's a URL to be redirected to
        if (isset($_POST['redirect']) && !empty($_POST['redirect'])) {
            $redirect_url = htmlspecialchars($_POST['redirect']);
            header("Location: $redirect_url");
        } else {
            header("Location: index.php");
        }
        exit();
	}
	
} else if (!@isset($_SESSION['user'])) { // doesn't came from form
	$current_url = $_SERVER['REQUEST_URI'];
	// Redirect parameter for login page if existent
    header("Location: login.php?redirect=" . urlencode($current_url));
    exit();
}
