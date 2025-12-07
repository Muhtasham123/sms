<?php
    include_once("../database.php");
    include_once("../utils.php");
    session_start();

    $input = json_decode(file_get_contents("php://input"), true);
    $program_id = $_GET["id"] ?? null;

    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to login", 401, "");
        exit;
    }

    if (!$program_id) {
        send_response(false, "Program id is required", 400, "");
        exit;
    }

    try {
        if (!is_authorized($conn)) {
            send_response(false, "You are not authorized to perform this action", 403, "");
            exit;
        }

        $is_valid_prog_query = "SELECT id from programs where id = ?";
        $is_valid_prog_result = prepare_query($is_valid_prog_query, "i", [$program_id], $conn, false);

        if (mysqli_num_rows($is_valid_prog_result) == 0) {
            send_response(false, "Program does not exist", 404, "");
            exit;
        }

        $delete_program_query = "DELETE FROM programs where id = ?";
        prepare_query($delete_program_query, "i", [$program_id], $conn, false);

        send_response(true, "Program deleted successfully", 200, "");
    } catch (Exception $e) {
        send_response(false, "Internal server error", 500, "");
    }
?>