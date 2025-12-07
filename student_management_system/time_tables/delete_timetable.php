<?php
    include_once("../database.php");
    include_once("../utils.php");
    include_once("../auth/signup.php");

    session_start();
    $input = json_decode(file_get_contents("php://input"), true);
    $entry_id = $_GET["entry_id"] ?? null;
    $section_id = $_GET["section_id"] ?? null;

    //checking if admin is logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if (!$entry_id && !$section_id) {
        send_response(false, "Section id or entry id is required", 400, "");
        exit;
    }

    try {
        if($entry_id){
            $valid_id_query = "SELECT id FROM time_table WHERE id = ?";
            $valid_id_result = prepare_query($valid_id_query, "i", [$entry_id], $conn, false);

            if (mysqli_num_rows($valid_id_result) == 0) {
                send_response(false, "Entry does not exist", 404, "");
                exit;
            }

            $delete_query = "DELETE FROM time_table WHERE id = ?";
            prepare_query($delete_query, "i", [$entry_id], $conn, false);

            send_response(true, "Entry deleted successfully", 201, "");
        }
        else{
            $valid_id_query = "SELECT id FROM sections WHERE id = ?";
            $valid_id_result = prepare_query($valid_id_query, "i", [$section_id], $conn, false);

            if (mysqli_num_rows($valid_id_result) == 0) {
                send_response(false, "Section does not exist", 404, "");
                exit;
            }

            $delete_query = "DELETE FROM time_table WHERE section_id = ?";
            prepare_query($delete_query, "i", [$section_id], $conn, false);

            send_response(true, "Time table deleted successfully", 201, "");
        }

    } catch (Exception $e) {
        send_response(false, "Internal server error", 500, $e->getMessage());
    }
?>