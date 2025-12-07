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

    if (
    empty($input["name"]) || empty($input["start_time"]) || empty($input["end_time"])
    || empty($input["off_days"]) || empty($input["semester"]) || empty($input["room"] || empty($input["max_strength"]))
    )
    {
        send_response(false, "All fields are required", 400, "");
        exit;
    }

    if (strtotime($input["start_time"]) > strtotime($input["end_time"])) {
        send_response(false, "Invalid times", 400, "");
        exit;
    }

    $section_name = strtolower(trim(strip_tags($input["name"])));
    $start_time = $input["start_time"];
    $end_time = $input["end_time"];
    $semester = (int)$input["semester"];
    $off_days = json_encode($input["off_days"]);
    $room = trim(strip_tags($input["room"]));
    $max_strength = (int)$input["max_strength"];

    if ($input["semester"] < 1) {
        send_response(false, "Invalid semester", 400, "");
        exit;
    }

    if ($max_strength <= 0) {
        send_response(false, "Invalid maximum strength", 400, "");
        exit;
    }

    if (strlen($section_name) > 20) {
        send_response(false, "Section name must be less than 20 characters", 400, "");
        exit;
    }

    try {
        $valid_section_id_query = "SELECT id FROM sections where id = ?";
        $valid_section_id_result = prepare_query($valid_section_id_query, "i", [$section_id], $conn, false);

        if (mysqli_num_rows($valid_section_id_result) == 0) {
            send_response(false, "Section does not exist", 404, "");
            exit;
        }

        // chicking if section with same name exists
        $valid_name_query = "SELECT * from sections where name = ? AND id <> ?";
        $valid_name_result = prepare_query($valid_name_query, "si", [$section_name, $section_id], $conn, false);

        if (mysqli_num_rows($valid_name_result) > 0) {
            send_response(false, "Section with same name already exists", 400, "");
            exit;
        }

        $insert_section_query = "UPDATE sections SET name = ?, start_time = ?, end_time = ?, off_days = ?, semester = ?, room = ?, max_strength = ? WHERE id = ?";

        prepare_query($insert_section_query, "ssssisii", [$section_name, $start_time, $end_time, $off_days, $semester, $room, $max_strength, $section_id], $conn, false);

        $data = [
            "section_name" => $section_name,
            "start_time" => $start_time,
            "end_time" => $end_time,
            "off_days" => $off_days,
            "semester" => $semester,
            "room" => $room,
            "max_strength" => $max_strength,
            "program_id" => $section_id
        ];
        send_response(true, "Section updated successfully", 200, $data);
    } catch (Exception $e) {
        send_response(false, $e->getMessage(), 500, "");
    }
?>