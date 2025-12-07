<?php
    include_once("../database.php");
    include_once("../utils.php");
    session_start();

    $input = json_decode(file_get_contents("php://input"), true);
    $prog_id = $_GET["id"] ?? null;

    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to login", 401, "");
        exit;
    }

    if (!$prog_id) {
        send_response(false, "Program id is required", 400, "");
        exit;
    }

    if (empty($input["name"]) || empty($input["duration"])) {
        send_response(false, "All fields are required", 400, "");
        exit;
    }

    if (strlen($input["name"]) > 100) {
        send_response(false, "Program name must be less than 100 characters", 400, "");
        exit;
    }

    $program_name = strtolower(trim(strip_tags($input["name"])));
    $duration = (int)$input["duration"];

    try {
        if (!is_authorized($conn)) {
            send_response(false, "You are not authorized to perform this action", 403, "");
            exit;
        }

        $is_valid_prog_query = "SELECT id from programs where id = ?";
        $is_valid_prog_result = prepare_query($is_valid_prog_query, "i", [$prog_id], $conn, false);

        if (mysqli_num_rows($is_valid_prog_result) == 0) {
            send_response(false, "Program does not exist", 404, "");
            exit;
        }

        $is_valid_name_query = "SELECT name from programs where name = ? AND id <> ?";
        $is_valid_name_result = prepare_query($is_valid_name_query, "si", [$program_name, $prog_id], $conn, false);

        if (mysqli_num_rows($is_valid_name_result) > 0) {
            send_response(false, "Program already exists", 400, "");
            exit;
        }

        $update_program_query = "UPDATE programs SET name = ?, duration = ? where id = ?";
        prepare_query($update_program_query, "sii", [$program_name, $duration, $prog_id], $conn, false);

        send_response(true, "Program updated successfully", 200, ["name" => $program_name, "duration" => $duration]);
    } catch (Exception $e) {
        send_response(false, "Internal server error", 500, "");
    }
?>