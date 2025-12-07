<?php
    include_once("../database.php");
    include_once("../utils.php");
    session_start();

    if(!isset($_SESSION["id"])){
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    $dept_id = $_GET["id"] ?? null;

    if(!$dept_id){
        send_response(false, "Department id is required", 400, "");
        exit;
    }

    try{
        //checking authorization
        if(!is_authorized($conn)){
            send_response(false, "You are not authorized to perform this action", 403, "");
            exit;
        }

        //checking if department id exists
        $is_valid_dept_id_query = "SELECT id FROM departments WHERE id = ?";
        $is_valid_dept_id_result = prepare_query($is_valid_dept_id_query, "i", [$dept_id], $conn);

        if(mysqli_num_rows($is_valid_dept_id_result) == 0){
            send_response(false, "Department does not exist", 404, "");
            exit;
        }

        $delete_dept_query = "DELETE FROM departments where id = ?";
        prepare_query($delete_dept_query, "i", [$dept_id], $conn);
        send_response(true, "Department deleted successfully", 200, "");

    }catch(Exception $e){
        send_response(false, "Internal server error", 500, "");
    }

?>