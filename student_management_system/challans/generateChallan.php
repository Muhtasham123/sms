<?php
    include_once("../headers.php");
    include_once("../database.php");
    include_once("../utils.php");

    session_start();
    $input = json_decode(file_get_contents("php://input"), true);
    $id = $_GET["id"] ?? null;

    //checking if admin in logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if(!$id){
        send_response(false, "Student or application id is required", 400, "");
        exit;
    }

    if(empty($input["type"]) || empty($input["due_date"])){
        send_response(false, "All fields are required", 400, "");
        exit;
    }

    $allowed_types = array("admission", "regular");
    if(!in_array($input["type"], $allowed_types)){
        send_response(false, "Invalid challan type", 400, "");
        exit;
    }

    $conn->begin_transaction();

    $type = strtolower(trim(strip_tags($input["type"])));
    $due_date = trim(strip_tags($input["due_date"]));
    $fine = (int)$input["fine"] || 0;
    $prefix = "CHLN";
    $id = explode(",", $id);
    $challan_no = [];

    if($type == "admission"){
        $prefix = "ADM";
    }
    
    try {
        $mail_info = [];
        $subject = "Admission Challan";
        foreach($id as $i){
            if($type == "admission"){
                $get_email_query = ("SELECT email,program,status from applications WHERE id = ?");
                $get_email_result = prepare_query($get_email_query, "i", [$i], $conn, false);
                $final_result = $get_email_result->fetch_assoc();
                $recipient_email = $final_result["email"];
                $program = $final_result["program"];
                $status = $final_result["status"];

                if($status !== "approved"){
                    $conn->rollback();
                    send_response(false, "Application must be approved before generating challan", 400, "");
                    exit;
                }

                //making amount
                $amount_query = "SELECT SUM(c.prize) as amount FROM programs p JOIN courses c ON p.id = c.prog_id WHERE c.semester = ? AND p.name = ?";
                $amount_query_result = prepare_query($amount_query, "is", [1, $program], $conn, false);

                $amount = $amount_query_result->fetch_assoc()["amount"];
                //generating challan number
                $number = generate_challan_no($prefix, $i);


                $insert_challan_query = "INSERT INTO challans(challan_no, due_date, type, amount, fine, app_id) Values(?, ?, ?, ?, ?, ?)";
                prepare_query($insert_challan_query, "sssiii", [$number, $due_date, $type, $amount, $fine, $i], $conn, true);

                array_push($mail_info, [
                    "recipient_email"=>$recipient_email,
                    "amount"=>$amount,
                    "app_id"=>$i,
                    "fine"=>$fine,
                    "number"=>$number
                ]);
            }
            else{
                $number = generate_challan_no($prefix, $i);

                $insert_challan_query = "INSERT INTO challans(challan_no, due_date, type, amount, student_id) Values(?, ?, ?, ?, ?)";
                prepare_query($insert_challan_query, "sssii", [$number, $due_date, $type, $amount, $i], $conn, true);
            }
        }
        $conn->commit();
        foreach($mail_info as $info){
            $app_id = $info["app_id"];
            $number = $info["number"];
            $amount = $info["amount"];
            $fine = $info["fine"];
            $recipient_email = $info["recipient_email"];

            $body = "Dear applicant your application has been approved please pay your fees before due date. Challan information is given below.<br>Application id:$app_id<br>Challan No:$number<br>Due Date:$due_date<br>Amount:$amount<br>Fine:$fine";

            send_mail("hakatsukiamber@gmail.com", $recipient_email, $subject, $body, "pvht ofwa vncw bnbr");
        }
        send_response(true, "Challan(s) created successfully", 201, "");
    } catch (Exception $e) {
        $conn->rollback();
        send_response(false, "Internal server error", 500, $e->getMessage());
    }
?>