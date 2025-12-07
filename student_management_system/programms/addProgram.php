<?php
    include_once("../database.php");
    include_once("../utils.php");
    session_start();

    $input = json_decode(file_get_contents("php://input"), true);
    $dept_id = $_GET["id"] ?? null;

    if(!isset($_SESSION["id"])){
        send_response(false, "You need to login", 401, "");
        exit;
    }

    if (!$dept_id) {
        send_response(false, "Department id is required", 400, "");
        exit;
    }

    if(empty($input["name"]) || empty($input["duration"])){
        send_response(false, "All fields are required", 400, "");
        exit;
    }

    if(strlen($input["name"]) > 100){
        send_response(false, "Program name must be less than 100 characters", 400, "");
        exit;
    }

    $program_name = strtolower(trim(strip_tags($input["name"])));
    $duration = (int)$input["duration"];

    try{
        if (!is_authorized($conn)) {
            send_response(false, "You are not authorized to perform this action", 403, "");
            exit;
        }

        $is_valid_dept_query = "SELECT id from departments where id = ?";
        $is_valid_dept_result = prepare_query($is_valid_dept_query, "i", [$dept_id], $conn, false);

        if(mysqli_num_rows($is_valid_dept_result) == 0){
            send_response(false, "Department does not exist", 404, "");
            exit;
        }

        $is_valid_name_query = "SELECT name from programs where name = ?";
        $is_valid_name_result = prepare_query($is_valid_name_query, "s", [$program_name], $conn, false);

        if(mysqli_num_rows($is_valid_name_result) > 0){
            send_response(false, "Program already exists", 400, "");
            exit;
        }

        $insert_program_query = "INSERT INTO programs(name, duration, dept_id) VALUES(?, ?, ?)";
        prepare_query($insert_program_query, "sii", [$program_name, $duration, $dept_id], $conn, true);

        send_response(true, "Program added successfully", 201, ["name"=>$program_name, "duration"=>$duration]);

    }catch(Exception $e){
        send_response(false, "Internal server error", 500, "");
    }
?>