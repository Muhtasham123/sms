<?php
    include_once("../database.php");
    include_once("../utils.php");
    session_start();

    $input = json_decode(file_get_contents("php://input"), true);
    $prog_id = $_GET["id"] ?? null;

    //checking if admin in logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if (!$prog_id) {
        send_response(false, "Program id is required", 400, "");
        exit;
    }

    if (empty($input["name"]) || empty($input["code"]) || empty($input["credit_hours"])
        || empty($input["price"]) || empty($input["semester"]) || empty($input["type"])
        || empty($input["course_outline"])) {
        send_response(false, "All fields are required", 400, "");
        exit;
    }

    $course_name = strtolower(trim(strip_tags($input["name"])));
    $course_code = strtolower(trim(strip_tags($input["code"])));
    $credit_hours = (int)$input["credit_hours"];
    $price = (int)$input["price"];
    $semester = (int)$input["semester"];
    $type = strtolower(trim(strip_tags($input["type"])));
    $course_outline = trim(strip_tags($input["course_outline"]));

    $allowed_types = array("core", "elective");
    if (!in_array($type, $allowed_types)) {
        send_response(false, "Invalid course type", 400, "");
        exit;
    }

    if ($input["semester"] < 1) {
        send_response(false, "Invalid semester", 400, "");
        exit;
    }

    if (strlen($course_name) > 100) {
        send_response(false, "Course name must be less than 100 characters", 400, "");
        exit;
    }

    try{
        $valid_prog_id_query = "SELECT id FROM programs where id = ?";
        $valid_prog_id_result = prepare_query($valid_prog_id_query, "i", [$prog_id], $conn, false);

        if(mysqli_num_rows($valid_prog_id_result) == 0){
            send_response(false, "Program does not exist", 404, "");
            exit;
        }

        // chicking if course with same name exists in a program
        $valid_name_query = "SELECT * from courses where prog_id = ? AND name = ?";
        $valid_name_result = prepare_query($valid_name_query, "is", [$prog_id, $course_name], $conn, false);

        if(mysqli_num_rows($valid_name_result) > 0){
            send_response(false, "Course with same name already exists in this program", 400, "");
            exit;
        }

        // checking if course with same code exists
        $valid_code_query = "SELECT code FROM courses WHERE code = ?";
        $valid_code_result = prepare_query($valid_code_query, "s", [$course_code], $conn, false);

        if(mysqli_num_rows($valid_code_result) > 0){
            send_response(false, "Course with same code already exists", 400, "");
            exit;
        }

        $insert_course_query = "INSERT INTO courses(name, code, credit_hours, prize, semester, type, course_outline, prog_id) VALUES(?, ?, ?, ?, ?, ?, ?, ?)";

        prepare_query($insert_course_query, "ssiiissi", [$course_name, $course_code, $credit_hours, $price, $semester, $type, $course_outline, $prog_id], $conn, true);

        $data = [
            "course_name"=>$course_name,
            "course_code"=>$course_code,
            "credit_hours"=>$credit_hours,
            "price"=>$price,
            "semester"=>$semester,
            "type"=>$type,
            "course_outline"=>$course_outline,
            "program_id"=>$prog_id
        ];
        send_response(true, "Course added successfully", 201, $data);
    }catch(Exception $e){
        send_response(false, $e->getMessage(), 500, "");
    }
?>