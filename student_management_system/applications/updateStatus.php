<?php
    include_once("../headers.php");
    include_once("../database.php");
    include_once("../utils.php");

    session_start();
    $input = json_decode(file_get_contents("php://input"), true);
    $app_id = $_GET["id"] ?? null;

    //checking if admin in logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if(!$app_id){
        send_response(false, "Application id is required", 400, "");
        exit;
    }

    if(empty($input["status"])){
        send_response(false, "Status is required", 400, "");
        exit;
    }

    $status = strtolower(trim(strip_tags($input["status"])));

    if($status == "rejected" && empty($input["reason"])){
        send_response(false, "Reason for rejection is required", 400, "");
        exit;
    }

    $reason = trim(strip_tags($input["reason"]));

    $allowed_status = array("approved", "rejected");
    if (!in_array($status, $allowed_status)) {
        send_response(false, "Invalid status", 400, "");
        exit;
    }

    try{
        $valid_id_query = "SELECT id,email FROM applications WHERE id = ?";
        $valid_id_result = prepare_query($valid_id_query, "i", [$app_id], $conn, false);

        if(mysqli_num_rows($valid_id_result) == 0){
            send_response(false, "Application does not exist", 404, "");
            exit;
        }
        $body = "Dear applicant your application for admission has been approved.You will get a challan via email soon.";
        $subject = "Admission application status update";

        if($status == "rejected"){
            $body = "Dear applicant your application has been rejected<br>Rejection reason : $reason";
        }
        
        $recipient_email = $valid_id_result->fetch_assoc()["email"];

        $update_query = "UPDATE applications SET status = ?, rejection_reason = ? WHERE id = ?";
        prepare_query($update_query, "ssi", [$status, $reason, $app_id], $conn, false);
        
       send_response(true, "Status updated successfully", 200, "");
       send_mail("hakatsukiamber@gmail.com", $recipient_email, $subject, $body, "pvht ofwa vncw bnbr");

    }catch(Exception $e){
        send_response(false, "Internal server error", 500, "");
    }
?>