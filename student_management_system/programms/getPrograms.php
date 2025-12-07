<?php
    include_once("../database.php");
    include_once("../utils.php");
    include_once("../headers.php");
    session_start();

    $dept = $_GET["dept"] ?? null;

    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to login", 401, "");
        exit;
    }

    try {
        $result = null;
        if($dept){
            $get_programs_query = "SELECT * From programs where dept_id = ?";
            $result = prepare_query($get_programs_query, "i", [$dept], $conn, false);
        }
        else{
            $result = mysqli_query($conn, "SELECT * From programs");
        }

        if (!$result) {
            throw new Exception("Internal server error");
        }

        $data = [];

        while ($row = $result->fetch_assoc()) {
            array_push($data, $row);
        }
        send_response(true, "", 200, $data);
    } catch (Exception $e) {
        send_response(false, "Internal server error", 500, "");
    }
?>