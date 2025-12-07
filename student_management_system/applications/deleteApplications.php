<?php
    include_once("../headers.php");
    include_once("../database.php");
    include_once("../utils.php");

    session_start();
    $id = $_GET["id"] ?? null;

    //checking if admin in logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if(!$id){
        send_response(false, "Application id is required", 400, "");
        exit;
    }

    $id = explode(",", $id);

    try {
        $types = "i";
        $placeholders = "?";

        if(count($id) > 1){
            for($i = 1; $i<count($id); $i++){
                $types .= "i";
                $placeholders .= ",?";
            }
        }
        

        $delete_query = "DELETE FROM applications WHERE id IN ($placeholders)";
        $result = prepare_query($delete_query, $types, $id, $conn, false);

        send_response(true, "Applications deleted successfully", 200, "");
    } catch (Exception $e) {
        send_response(false, "Internal server error", 500, "");
    }
?>