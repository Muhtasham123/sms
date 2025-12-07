<?php
    include_once("../headers.php");
    include_once("../database.php");
    include_once("../utils.php");

    session_start();
    $type = $_GET["type"] ?? null;

    //checking if admin in logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    try {
       
        $get_query = "SELECT * FROM challans WHERE type=?";
        $result = prepare_query($get_query, "s", [$type], $conn, false);

        $data = [];
        while ($row = $result->fetch_assoc()) {
            array_push($data, $row);
        }

        send_response(true, "Challans fetched successfully", 200, $data);
    } catch (Exception $e) {
        send_response(false, "Internal server error", 500, "");
    }
?>