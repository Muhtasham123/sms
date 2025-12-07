<?php
    include_once("../database.php");
    include_once("../utils.php");
    session_start();

    $input = json_decode(file_get_contents("php://input"), true);
    $section_id = $_GET["id"] ?? null;

    //checking if admin in logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if (!$section_id) {
        send_response(false, "Section id is required", 400, "");
        exit;
    }

    try {
        $valid_section_id_query = "SELECT id FROM sections where id = ?";
        $valid_section_id_result = prepare_query($valid_section_id_query, "i", [$section_id], $conn, false);

        if (mysqli_num_rows($valid_section_id_result) == 0) {
            send_response(false, "Section does not exist", 404, "");
            exit;
        }

        $delete_section_query = "DELETE FROM sections WHERE id = ?";

        prepare_query($delete_section_query, "i", [$section_id], $conn, false);

        send_response(true, "Section deleted successfully", 200, "");
    } catch (Exception $e) {
        send_response(false, $e->getMessage(), 500, "");
    }
?>