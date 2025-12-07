<?php
    include_once("utils.php");
    $host = "localhost";
    $name = "root";
    $password = "";
    $db = "student_management_db";
    $conn = "";

    try{
        $conn = mysqli_connect($host, $name, $password, $db);

    }catch(mysqli_sql_exception){
        send_response(false, "Internal server error", 500);
        exit;
    }
?>