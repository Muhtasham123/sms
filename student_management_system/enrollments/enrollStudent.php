<?php
    include_once("../database.php");
    include_once("../utils.php");
    include_once("../auth/signup.php");
    include_once("../headers.php");

    session_start();
    $input = json_decode(file_get_contents("php://input"), true);
    $id = $_GET["id"] ?? null;

    //checking if admin is logged in
    if (!isset($_SESSION["id"])) {
        send_response(false, "You need to log in", 401, "");
        exit;
    }

    if(!$id){
        send_response(false, "Application id is required", 400, "");
        exit;
    }

    $conn->begin_transaction();
    $id = explode(",", $id);
    
    try {
        $mail_info = [];
        foreach ($id as $i){
            $i = (int)$i;
            $valid_id_query = "SELECT id FROM applications WHERE id = ?";
            $valid_id_result = prepare_query($valid_id_query, "i", [$i], $conn, false);

            if (mysqli_num_rows($valid_id_result) == 0) {
                $conn->rollback();
                send_response(false, "Application does not exist", 404, "");
                exit;
            }

            $challans_query = "SELECT * FROM challans WHERE app_id = ?";
            $challans_result = prepare_query($challans_query, "i", [$i], $conn, false);
            $challan = $challans_result->fetch_assoc();

            if ($challan["status"] !== "paid") {
                $conn->rollback();
                send_response(false, "Challans must be paid before enrollment", 400, "");
                exit;
            }

            //getting data from aplication

            $get_app_query = "SELECT * FROM applications WHERE id = ?";
            $get_app_result = prepare_query($get_app_query, "i", [$i], $conn, false);
            $application = $get_app_result->fetch_assoc();
            $name = $application["name"];
            $age = (int)$application["age"];
            $cnic = $application["cnic"];
            $address = $application["address"];
            $phno = $application["phno"];
            $email = $application["email"];
            $prev_deg = $application["prev_deg"];
            $app_date = date('Y', strtotime($application["date_created"]));
            $status = $application["status"];

            if($status !== "approved"){
                $conn->rollback();
                send_response(false, "Application must be approved for enrollment", 400, "");
                exit;
            }
        
            //getting program id for foreign key and program name for reg_no
            $get_prog_id_query = "SELECT id, name FROM programs WHERE name = ?";
            $get_prog_id_result = prepare_query($get_prog_id_query, "s", [$application["program"]], $conn, false);
            $prog_assoc = $get_prog_id_result->fetch_assoc();
            $prog_id = $prog_assoc["id"];
            
            //making a registration number
            $registration_no = "l1f" . $app_date . str_pad($i, 4, "0", STR_PAD_LEFT);

            //checking if student with same registration number already exists
            $valid_enroll_query = "SELECT id FROM enrollments WHERE reg_no = ?";
            $valid_enroll_result = prepare_query($valid_enroll_query, "s", [$registration_no], $conn, false);

            if(mysqli_num_rows($valid_enroll_result) > 0){
                $conn->rollback();
                send_response(false, "Enrollment already exists", 400, "");
                exit;
            }

            //choosing section
            $get_section = "SELECT id, total_stds FROM sections WHERE total_stds < max_strength AND semester = ? AND prog_id = ?";
            $get_section_result = prepare_query($get_section, "ii", [1, $prog_id], $conn, false);

            if(mysqli_num_rows($get_section_result) == 0){
                $conn->rollback();
                send_response(false, "Either there is no section for such program or semester or section is filled", 400, "");
                exit;
            }
            $section = $get_section_result->fetch_assoc();
            $section_id = $section["id"];
            $total_stds = $section["total_stds"];

            //enrolling student
            $enroll_query = "INSERT INTO enrollments(reg_no, name, age, cnic, address, phno, email, prev_deg, semester, prog_id, section_id) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $enroll_result = prepare_query($enroll_query, "ssisssssiii", [$registration_no, $name, $age, $cnic, $address, $phno, $email, $prev_deg, 1, $prog_id, $section_id], $conn, true);

            //updating section strength
            $update_strength = "UPDATE sections SET total_stds = ? WHERE id = ?";
            prepare_query($update_strength, "ii", [$total_stds + 1, $section_id], $conn, false);

            //creating portal password
            $password = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890"), 0, 10);

            //creating student account
            signup($registration_no, $email, $password, "student", $conn);

            array_push($mail_info,[
                "registration_no"=>$registration_no,
                "password"=>$password,
                "email"=>$email
            ]);
        }
       
       $conn->commit();
       foreach($mail_info as $info){
            $registration_no = $info["registration_no"];
            $password = $info["password"];
            $subject = "Portal Credentials";

            $body = "Dear applicant<br>You have been successfully enrolled in our university<br>You can log in to your student portal using following credentials<br>username:$registration_no<br>password:$password<br>Note:Do not share your password with anyone";
            send_mail("hakatsukiamber@gmail.com", $info["email"], $subject, $body, "pvht ofwa vncw bnbr");
       }
       send_response(true, "Student has been enrolled", 201, "");
    } catch (Exception $e) {
        $conn->rollback();
        send_response(false, "Internal server error", 500, $e->getMessage());
    }
?>