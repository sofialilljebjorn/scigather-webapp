<?php
$link = mysqli_connect('localhost', 'root', '', 'projectdb') or die("Connect Error");

function mypass($pass){
    $salt="sdkgfwgew";
    return md5(sha1($pass . $salt));
}
?>