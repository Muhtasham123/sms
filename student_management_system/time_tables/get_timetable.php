<?php
    include_once("../database.php");
    include_once("../utils.php");
    include_once("../auth/signup.php");

    session_start();
    $input = json_decode(file_get_contents("php://input"), true);
    $id = $_GET["id"] ?? null;

    // Check if admin is logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if (!$id) {
        send_response(false, "Section id is required", 400, "");
        exit;
    }

    try {
        // Verify record exists
        $valid_id_query = "SELECT id FROM sections WHERE id = ?";
        $valid_id_result = prepare_query($valid_id_query, "i", [$id], $conn, false);

        if (mysqli_num_rows($valid_id_result) == 0) {
            send_response(false, "Section does not exist", 404, "");
            exit;
        }

        $get_entries_query = "SELECT  t.id, t.day, t.start_time, t.end_time, c.name AS course_name FROM time_table t JOIN courses c ON t.course_id = c.id WHERE t.section_id = ?";
        $get_entries_result = prepare_query($get_entries_query, "i", [$id], $conn, false);

        $data = [];

        while($row = $get_entries_result->fetch_assoc()){
            array_push($data, $row);
        }

        send_response(true, "Time table fetched successfully", 200, $data);
    } catch (Exception $e) {
        send_response(false, "Internal server error", 500, $e->getMessage());
    }
?>