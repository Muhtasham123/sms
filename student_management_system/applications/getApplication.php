<?php
    include_once("../headers.php");
    include_once("../database.php");
    include_once("../utils.php");

    session_start();
    $id = $_GET["id"] ?? null;

    //checking if admin in logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    try {
        $result = null;
        if($id){
            $valid_id_query = "SELECT id FROM applications WHERE id = ?";
            $valid_id_result = prepare_query($valid_id_query, "i", [$id], $conn, false);

            if (mysqli_num_rows($valid_id_result) == 0) {
                send_response(false, "Application does not exist", 404, "");
                exit;
            }

            $get_query = "SELECT * FROM applications WHERE id = ?";
            $result = prepare_query($get_query, "i", [$id], $conn, false);

        }
        else{
            $get_query = "SELECT * FROM applications";
            $result = mysqli_query($conn, $get_query);

        }

        $data = [];
        while($row = $result->fetch_assoc()){
            array_push($data, $row);
        }

        send_response(true, "Applications fetched successfully", 200, $data);
    } catch (Exception $e) {
        send_response(false, "Internal server error", 500, "");
    }
?>