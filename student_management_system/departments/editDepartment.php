<?php
    include_once("../database.php");
    include_once("../utils.php");

    session_start();
    $input = json_decode(file_get_contents("php://input"), true);
    $dept_id = $_GET["id"] ?? null;

    if(!$dept_id){
        send_response(false, "Department id is required", 400, "");
        exit;
    }

    if(!isset($_SESSION["id"])){
        send_response(false, "You need to login", 401, "");
        exit;
    }

    if(empty($input["name"])){
        send_response(false, "Department name is required", 400, "");
        exit;
    }

    $dept_name = strtolower(trim($input["name"]));

    if (strlen($dept_name) > 50) {
        send_response(false, "Department name must be less than 50 characters", 400,"");
        exit;
    }

    try{
        //checking authorization
        if(!is_authorized($conn)){
            send_response(false, "You are not authorized to perform this action", 403, "");
            exit;
        }

        //checking if department id exists
        $is_valid_dept_id_query = "SELECT id,name FROM departments where id = ?";
        $is_valid_dept_id_result = prepare_query($is_valid_dept_id_query, "i", [$dept_id], $conn, false);

        if(mysqli_num_rows($is_valid_dept_id_result) == 0){
            send_response(false, "Department does not exist", 404, "");
            exit;
        }

        //checking if department with same name exists
        $is_valid_name_query = "SELECT name FROM departments where name = ? AND id <> ?";
        $is_valid_name_result = prepare_query($is_valid_name_query, "si", [$dept_name,$dept_id], $conn, false);

        if(mysqli_num_rows($is_valid_name_result) > 0 ){
            send_response(false, "Department with same name already exists", 400, "");
            exit; 
        }

        $update_query = "UPDATE departments SET name = ? where id = ?";
        prepare_query($update_query, "si", [$dept_name, $dept_id], $conn, false);
        send_response(true, "Department name updated successfully", 200, ["name"=>$dept_name]);

    }catch(Exception $e){
        send_response(false, "Internal server error", 500, "");
    }
?>