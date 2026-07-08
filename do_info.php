<?php
require_once ("inc\config.inc.php");
include ("inc\autentica.inc.php");

$iduser=@$_SESSION['iduser'];
if (!is_numeric($iduser)) {
    die("no iduser");
}

$request=@$_POST['request'];
if (empty($request)) {
    die("no request");
}

$sql = "INSERT INTO info_requests (iduser, request) VALUES (?, ?)";
$stmt = mysqli_prepare($link, $sql);

if ($stmt) {
    // Bind parameters to the prepared statement
    mysqli_stmt_bind_param($stmt, "is", $iduser, $request);

    // Execute the statement
    if (mysqli_stmt_execute($stmt)) {
        echo "<div style='margin: 30px auto'>request sent!</div>";
        header("refresh:2;url=info_request.php");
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
