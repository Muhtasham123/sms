<?php
include_once("../database.php");
include_once("../utils.php");
include_once("../auth/signup.php");

session_start();
$input = json_decode(file_get_contents("php://input"), true);
$id = $_GET["id"] ?? null;

//checking if admin is logged in
if (!isset($_SESSION["id"])) {
    send_response(false, "You need to log in", 401, "");
    exit;
}

if (!$id) {
    send_response(false, "Section id is required", 400, "");
    exit;
}

if(empty($input["timetable"])){
    send_response(false, "Select at least one course", 400, "");
    exit;
}

$timetable = $input["timetable"];
$allowed_days = ["monday", "tuesday", "wednesday", "thursday", "friday", "saturday", "sunday"];

foreach($timetable as $t){
    $day = strtolower(trim($t["day"]));
    if(!in_array($day, $allowed_days)){
        send_response(false, "Invalid day", 400, "");
        exit;
    }

    if(strtotime($t["start_time"]) >= strtotime($t["end_time"])){
        send_response(false, "Invalid time", 400, "");
        exit;
    }
}

try {
    $valid_id_query = "SELECT id FROM sections WHERE id = ?";
    $valid_id_result = prepare_query($valid_id_query, "i", [$id], $conn, false);

    if (mysqli_num_rows($valid_id_result) == 0) {
        send_response(false, "Section does not exist", 404, "");
        exit;
    }

    $valid_entry_query = "SELECT id FROM time_table WHERE section_id = ? AND course_id = ? AND day = ? AND start_time = ? AND end_time = ?";

    foreach($timetable as $t){
        $course_id = $t["course"];
        $day = strtolower(trim($t["day"]));
        $start_time = $t["start_time"];
        $end_time = $t["end_time"];

        $valid_entry_result = prepare_query($valid_entry_query, "iisss", [$id, $course_id, $day, $start_time, $end_time], $conn, false);

        if(mysqli_num_rows($valid_entry_result) > 0){
            send_response(false, "Duplicate entry detected", 400, "");
            exit;
        }

        $insert_query = "INSERT INTO time_table(section_id, course_id, day, start_time, end_time) VALUES(?, ?, ?, ?, ?)";
        prepare_query($insert_query, "iisss", [$id, $course_id, $day, $start_time, $end_time], $conn, true);
    }

    $data = [];

    foreach($timetable as $t){
        $get_course_name_query = "SELECT name FROM courses WHERE id = ?";
        $result = prepare_query($get_course_name_query, "i", [$t["course"]], $conn, false)->fetch_assoc();
        $t["course"] = $result["name"];

        array_push($data, $t);
    }
    send_response(true, "Time table created successfully", 201, $data);


} catch (Exception $e) {
    send_response(false, "Internal server error", 500, $e->getMessage());
}
