<?php
function connection(){
    $host = "localhost";
    $user = "root";
    $pass = "123456789";

    $db = "users_crud_php";

    $connect = mysqli_connect($host, $user, $pass);

    mysqli_select_db($connect, $db);

    return $connect;
}

?>