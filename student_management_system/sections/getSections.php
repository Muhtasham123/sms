<?php
    include_once("../database.php");
    include_once("../utils.php");
    include_once("../headers.php");
    session_start();

    $input = json_decode(file_get_contents("php://input"), true);
    $prog_id = $_GET["prog_id"] ?? null;
    $dept_id = $_GET["dept_id"] ?? null;    

    //checking if admin is logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    try {
        $result = null;
        if($prog_id){
            $valid_prog_id_query = "SELECT id FROM programs where id = ?";
            $valid_prog_id_result = prepare_query($valid_prog_id_query, "i", [$prog_id], $conn, false);

            if (mysqli_num_rows($valid_prog_id_result) == 0) {
                send_response(false, "Program does not exist", 404, "");
                exit;
            }

            $get_section_query = "SELECT * FROM sections WHERE prog_id = ?";
            $result = prepare_query($get_section_query, "i", [$prog_id], $conn, false);
        }

        if($dept_id){
            $valid_dept_id_query = "SELECT id FROM departments where id = ?";
            $valid_dept_id_result = prepare_query($valid_dept_id_query, "i", [$dept_id], $conn, false);

            if (mysqli_num_rows($valid_dept_id_result) == 0) {
                send_response(false, "Department does not exist", 404, "");
                exit;
            }

            $get_section_query = "SELECT s.* FROM sections s JOIN programs p ON s.prog_id = p.id WHERE p.dept_id = ?";
            $result = prepare_query($get_section_query, "i", [$dept_id], $conn, false);
        }else{
            $result = $conn->query("SELECT * FROM sections"); 
        }

        $data = [];
        while($row = $result->fetch_assoc()){
            array_push($data, $row);
        }

        send_response(true, "Sections fetched successfully", 200, $data);
    } catch (Exception $e) {
        send_response(false, $e->getMessage(), 500, "");
    }
?>