<?php
require_once ("inc\config.inc.php");
include ("inc\autentica.inc.php");

$iduser=@$_SESSION['iduser'];
if (!is_numeric($iduser)) {
    die("no iduser");
}

$idarticle=@$_POST['id'];
if (!is_numeric($idarticle)) {
    die("no idarticle");
}

$question=@$_POST['question'];
if (empty($question)) {
    die("no question");
}

$redirect_url = isset($_POST['redirect']) && !empty($_POST['redirect']) ? filter_var($_POST['redirect'], FILTER_SANITIZE_URL) : 'homepage.php';

$sql = "INSERT INTO questions (iduser, idarticle, question) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($link, $sql);

if ($stmt) {
    // Bind parameters to the prepared statement
    mysqli_stmt_bind_param($stmt, "iis", $iduser, $idarticle, $question);

    // Execute the statement
    if (mysqli_stmt_execute($stmt)) {
        echo "<div style='margin: 30px auto'>question sent!</div>";
        header("refresh:2;url=$redirect_url");
        exit();
    } else {
        echo "<br>Error executing statement: " . mysqli_stmt_error($stmt);
    }

    // Close the statement
    mysqli_stmt_close($stmt);
} else {
    echo mysqli_error($link);
}

mysqli_close($link);
?>
