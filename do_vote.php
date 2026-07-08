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

$redirect_url = isset($_POST['redirect']) && !empty($_POST['redirect']) ? filter_var($_POST['redirect'], FILTER_SANITIZE_URL) : 'homepage.php';

// ckeck for votes
$sql="SELECT * FROM votes WHERE iduser=$iduser AND idarticle=$idarticle";
$result = mysqli_query($link, $sql);
if (mysqli_num_rows($result) == 1) {
    echo "<div style='margin: 30px auto'>already voted</div>";
    header("refresh:2;url=$redirect_url");
    exit();
}

$sql="INSERT INTO votes (iduser, idarticle) VALUES($iduser, $idarticle)";

if (mysqli_query($link, $sql)) {
    echo "<div style='margin: 30px auto'>vote registered!</div>";
    header("refresh:2;url=$redirect_url");
    exit();
} else {
    echo "<br>Error: " . mysqli_error($link);
}
