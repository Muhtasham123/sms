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
        send_response(false, "Time table entry id is required", 400, "");
        exit;
    }

    // Validate input
    if (empty($input["course"]) || empty($input["day"]) || empty($input["start_time"]) || empty($input["end_time"])) {
        send_response(false, "All fields are required", 400, "");
        exit;
    }

    $course_id = $input["course"];
    $day = strtolower(trim($input["day"]));
    $start_time = $input["start_time"];
    $end_time = $input["end_time"];
    $allowed_days = ["monday", "tuesday", "wednesday", "thursday", "friday", "saturday", "sunday"];

    // Validate day
    if (!in_array($day, $allowed_days)) {
        send_response(false, "Invalid day", 400, "");
        exit;
    }

    // Validate time order
    if (strtotime($start_time) >= strtotime($end_time)) {
        send_response(false, "Invalid time range", 400, "");
        exit;
    }

    try {
        // Verify record exists
        $valid_id_query = "SELECT id, section_id FROM time_table WHERE id = ?";
        $valid_id_result = prepare_query($valid_id_query, "i", [$id], $conn, false);

        if (mysqli_num_rows($valid_id_result) == 0) {
            send_response(false, "Entry does not exist", 404, "");
            exit;
        }

        $row = $valid_id_result->fetch_assoc();
        $section_id = $row["section_id"];

        // Check for overlapping times within same section and day
        $valid_entry_query = "
            SELECT id 
            FROM time_table 
            WHERE section_id = ? 
            AND day = ? 
            AND id <> ? 
            AND (
                (? < end_time AND ? > start_time)
            )
        ";

        $valid_entry_result = prepare_query(
            $valid_entry_query,
            "isiss",
            [$section_id, $day, $id, $start_time, $end_time],
            $conn,
            false
        );

        if (mysqli_num_rows($valid_entry_result) > 0) {
            send_response(false, "Time clash encountered", 400, "");
            exit;
        }

        // Update the entry
        $update_query = "UPDATE time_table SET course_id = ?, day = ?, start_time = ?, end_time = ? WHERE id = ?";
        prepare_query($update_query, "isssi", [$course_id, $day, $start_time, $end_time, $id], $conn, false);

        // Fetch course name
        $get_course_name_query = "SELECT name FROM courses WHERE id = ?";
        $result = prepare_query($get_course_name_query, "i", [$course_id], $conn, false)->fetch_assoc();

        $data = [
            "id" => $id,
            "course" => $result["name"],
            "day" => ucfirst($day),
            "start_time" => $start_time,
            "end_time" => $end_time
        ];

        send_response(true, "Time table updated successfully", 200, $data);
    } catch (Exception $e) {
        send_response(false, "Internal server error", 500, $e->getMessage());
    }
?>