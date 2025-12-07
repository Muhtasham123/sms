<?php
    include_once("../utils.php");
    include_once("../headers.php");
    session_start();

    if(!isset($_SESSION["id"])){
        send_response(false, "You are not logged in", 200, "");
        exit;
    }
    send_response(true, "You are logged in", 200, "");

?>