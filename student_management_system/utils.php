<?php

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'vendor/autoload.php'; // load PHPMailer

    function send_response($status, $msg, $code, $data){
        $response = [
            "success" => $status,
            "message" => $msg,
            "data" => $data
        ];
        header("Content-Type:application/json");
        http_response_code($code);
        echo json_encode($response);
    }

    function prepare_query($query, $types, $inputs, $conn, $is_insert){
        $stmt = $conn->prepare($query);
        $stmt->bind_param($types, ...$inputs);

        if($stmt->execute()){
            if(!$is_insert){
                return $stmt->get_result();
            }
            else{
                return $conn->insert_id;
            }
        }
        throw new Exception($stmt->error);
    }

    function is_authorized($conn){
        $is_admin_query = "SELECT role FROM users where id = ?";
        $admin_result = prepare_query($is_admin_query, "i", [$_SESSION["id"]], $conn, false);
        $role = $admin_result->fetch_assoc()["role"];
        if($role !== "admin"){
            return false;
        }
        return true;

    }

    function send_mail($sender, $recipient, $subject, $body, $pass){
        $mail = new PHPMailer(true);
        $mail->isSMTP();                                      // Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                 // Gmail SMTP server
        $mail->SMTPAuth   = true;                             // Enable authentication
        $mail->Username   = $sender;           // Your Gmail
        $mail->Password   = $pass;              // App password (not your Gmail password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;   // Encryption
        $mail->Port       = 587;                              // TCP port

        // Recipients
        $mail->setFrom($sender, 'University Admin');
        $mail->addAddress($recipient);        // Student email

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
    }

    function generate_challan_no($prefix, $id){
        $date = date("Ymd");
        $padded_id = str_pad($id, 5, 0, STR_PAD_LEFT);
        return $prefix . "-" . $date . "-" . $padded_id;
    }

?>