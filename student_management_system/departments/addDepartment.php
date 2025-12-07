<?php
    include_once("../database.php");
    include_once("../utils.php");

    session_start();
    $input = json_decode(file_get_contents("php://input"), true);

    //checking if admin in logged in
    if(!isset($_SESSION["id"])){
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if(empty($input["name"])){
        send_response(false, "Department name is required", 400, "");
        exit;
    }

    $dept_name = strtolower(trim($input["name"]));

    if(strlen($dept_name) > 50){
        send_response(false, "Department name must be less than 50 characters", 400, "");
        exit;
    }

    try{
        //checking role of user if it is admin or not

        if(!is_authorized($conn)){
            send_response(false, "You are not authorized to perform this action", 403, "");
            exit;
        }

        $is_valid_dept_query = "SELECT name FROM departments where name = ?";
        $result = prepare_query($is_valid_dept_query, "s", [$dept_name], $conn, false);
        $is_valid_dept = mysqli_num_rows($result);

        if($is_valid_dept > 0){
            send_response(false, "Department name already exists", 400, "");
            exit;
        }

        $add_dept_query = "INSERT INTO departments(name) VALUES(?)";
        prepare_query($add_dept_query, "s",[$dept_name], $conn, true);

        send_response(true, "Department added successfully", 201, "");

    }catch(Exception $e){
        send_response(false, "Internal server error", 500, "");
    }
?>