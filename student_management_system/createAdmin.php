<?php
    include_once("database.php");
    include_once("utils.php");
    session_start();

    $username = "admin@1122";
    $password = "admin@030105";
    $email = "muhtasham030105@gmail.com";
    $role = "admin";

    $hash = password_hash($password, PASSWORD_DEFAULT);
    prepare_query("INSERT INTO users(username, email, password, role) VALUES(?, ?, ?, ?)", "ssss", [$username, $email, $hash, $role], $conn, true);
?>