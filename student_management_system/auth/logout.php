<?php
    include_once("../headers.php");
    include_once("../database.php");
    include_once("../utils.php");

    session_start();

    $_SESSION = [];
    session_destroy();

    send_response(true, "Logged out successfully", 200, "");
?>