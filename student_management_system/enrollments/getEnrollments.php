<?php
    include_once("../database.php");
    include_once("../utils.php");
    include_once("../headers.php");
    session_start();

    //checking if admin in logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    $prog_id = $_GET["prog_id"] ?? null;
    $dept_id = $_GET["dept_id"] ?? null;
    $section_id = $_GET["section_id"] ?? null;

    if(($prog_id && $dept_id) || ($prog_id && $section_id) || ($dept_id && $section_id)){
        send_response(false, "Only one id is required", 400, "");
        exit;
    }

    try {
        $get_all_enrollments_result = null;
        //getting enrollments by program id
        if($prog_id){
            $valid_prog_id = "SELECT id FROM programs WHERE id = ?";
            $valid_prog_id_result = prepare_query($valid_prog_id, "i", [$prog_id], $conn, false);

            if(mysqli_num_rows($valid_prog_id_result) == 0){
                send_response(false, "Program does not exist", 404, "");
                exit;
            }

            $get_enrollments = "SELECT e.reg_no, e.name AS student_name, e.semester, 
            p.name AS program_name, s.name AS section_name, 
            d.name AS department_name 
            FROM enrollments e 
            JOIN programs p ON e.prog_id = p.id
            JOIN sections s ON e.section_id = s.id 
            JOIN departments d ON p.dept_id = d.id  WHERE p.id = ?";
            $get_all_enrollments_result = prepare_query($get_enrollments, "i", [$prog_id], $conn, false);
        }
        //getting enrollments by department id
        else if($dept_id){
            $valid_dept_id = "SELECT id FROM departments WHERE id = ?";
            $valid_dept_id_result = prepare_query($valid_dept_id, "i", [$dept_id], $conn, false);

            if (mysqli_num_rows($valid_dept_id_result) == 0) {
                send_response(false, "Department does not exist", 404, "");
                exit;
            }
            $get_enrollments = "SELECT e.reg_no, e.name AS student_name, e.semester, 
            p.name AS program_name, s.name AS section_name, 
            d.name AS department_name 
            FROM enrollments e
            JOIN programs p ON e.prog_id = p.id
            JOIN sections s ON e.section_id = s.id 
            JOIN departments d ON p.dept_id = d.id  WHERE p.dept_id = ?";
            $get_all_enrollments_result = prepare_query($get_enrollments, "i", [$dept_id], $conn, false);
        }
        //getting enrollments by section id
        else if ($section_id) {
            $valid_section_id = "SELECT id FROM sections WHERE id = ?";
            $valid_section_id_result = prepare_query($valid_section_id, "i", [$section_id], $conn, false);

            if (mysqli_num_rows($valid_section_id_result) == 0) {
                send_response(false, "Section does not exist", 404, "");
                exit;
            }
            $get_enrollments = "SELECT e.reg_no, e.name AS student_name, e.semester, 
            p.name AS program_name, s.name AS section_name, 
            d.name AS department_name 
            FROM enrollments e 
            JOIN programs p ON e.prog_id = p.id 
            JOIN sections s ON e.section_id = s.id
            JOIN departments d ON p.dept_id = d.id  WHERE s.id = ?";
            $get_all_enrollments_result = prepare_query($get_enrollments, "i", [$section_id], $conn, false);
        }
        //getting all enrollments
        else{
        $get_all_enrollments_result = $conn->query(
            "SELECT e.reg_no, e.name AS student_name, e.semester, 
            p.name AS program_name, s.name AS section_name, 
            d.name AS department_name 
            FROM enrollments e 
            JOIN programs p ON e.prog_id = p.id 
            JOIN sections s ON e.section_id = s.id 
            JOIN departments d ON p.dept_id = d.id"
        );
    }

        $data = [];
        while ($row = $get_all_enrollments_result->fetch_assoc()) {
            array_push($data, $row);
        }

        send_response(true, "Enrollments fetched successfully", 200, $data);
    } catch (Exception $e) {
        send_response(false, $e->getMessage(), 500, "");
    }
?>