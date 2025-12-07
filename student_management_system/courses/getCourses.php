<?php
    include_once("../database.php");
    include_once("../utils.php");
    session_start();

    $prog_id = $_GET["prog_id"] ?? null;
    $dept_id = $_GET["dept_id"] ?? null;

    //checking if admin in logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if (!$prog_id && !$dept_id) {
        send_response(false, "Program id or department id is required", 400, "");
        exit;
    }

    try {
        $get_courses_result = null;
        if($prog_id){
            $valid_prog_id_query = "SELECT id FROM programs where id = ?";
            $valid_prog_id_result = prepare_query($valid_prog_id_query, "i", [$prog_id], $conn, false);

            if (mysqli_num_rows($valid_prog_id_result) == 0) {
                send_response(false, "Program does not exist", 404, "");
                exit;
            }

            $get_courses_query = "SELECT * FROM courses WHERE prog_id = ?";

            $get_courses_result = prepare_query($get_courses_query, "i", [$prog_id], $conn, false);
        }

        else{
            $valid_dept_id_query = "SELECT id FROM departments where id = ?";
            $valid_dept_id_result = prepare_query($valid_dept_id_query, "i", [$dept_id], $conn, false);

            if (mysqli_num_rows($valid_dept_id_result) == 0) {
                send_response(false, "Department does not exist", 404, "");
                exit;
            }

            $get_courses_query = "SELECT c.* FROM courses c JOIN programs p ON c.prog_id = p.id WHERE p.dept_id = ?";

            $get_courses_result = prepare_query($get_courses_query, "i", [$dept_id], $conn, false);
        }

        $data = [];
        while($row = $get_courses_result->fetch_assoc()){
            array_push($data, $row);
        }

        send_response(true, "Courses fetched successfully", 200, $data);
    } catch (Exception $e) {
        send_response(false, $e->getMessage(), 500, "");
    }
?>