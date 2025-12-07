<?php
    include_once("../database.php");
    include_once("../utils.php");

    session_start();
    $input = json_decode(file_get_contents("php://input"), true);
    $challan_id = $_GET["id"] ?? null;

    //checking if admin is logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if (!$challan_id) {
        send_response(false, "Challan id is required", 400, "");
        exit;
    }

    if (empty($input["status"])) {
        send_response(false, "Status is required", 400, "");
        exit;
    }

    $status = strtolower(trim(strip_tags($input["status"])));

    $allowed_status = "paid";
    if ($status !== $allowed_status) {
        send_response(false, "Invalid status", 400, "");
        exit;
    }

    try {
        $valid_id_query = "SELECT id FROM challans WHERE id = ?";
        $valid_id_result = prepare_query($valid_id_query, "i", [$challan_id], $conn, false);

        if (mysqli_num_rows($valid_id_result) == 0) {
            send_response(false, "Challan does not exist", 404, "");
            exit;
        }

        $update_query = "UPDATE challans SET status = ? WHERE id = ?";
        prepare_query($update_query, "si", [$status, $challan_id], $conn, false);

        send_response(true, "Status updated successfully", 200, "");
    } catch (Exception $e) {
        send_response(false, "Internal server error", 500, "");
    }
?>