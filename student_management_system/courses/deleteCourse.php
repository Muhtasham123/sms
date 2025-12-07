<?php
    include_once("../database.php");
    include_once("../utils.php");
    session_start();

    $course_id = $_GET["course_id"] ?? null;

    //checking if admin in logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if (!$course_id) {
        send_response(false, "Course id is required", 400, "");
        exit;
    }

    try {
        $valid_course_id_query = "SELECT id FROM courses where id = ?";
        $valid_course_id_result = prepare_query($valid_course_id_query, "i", [$course_id], $conn, false);

        if (mysqli_num_rows($valid_course_id_result) == 0) {
            send_response(false, "Course does not exist", 404, "");
            exit;
        }

        $delete_course_query = "DELETE FROM courses where id = ?";
        prepare_query($delete_course_query, "i", [$course_id], $conn, false);

        send_response(true, "Course deleted successfully", 200, "");

    } catch (Exception $e) {
        send_response(false, $e->getMessage(), 500, "");
    }
?>