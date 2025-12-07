<?php
    include_once("../database.php");
    include_once("../utils.php");
    include_once("../cloudinary_config.php");

    if(empty($_POST["name"]) || empty($_POST["age"]) || empty($_POST["cnic"]) || empty($_POST["address"]) || empty($_POST["phno"]) || empty($_POST["email"]) || empty($_POST["prev_deg"]) || !isset($_FILES["photo"]) || empty($_POST["program"])){
        send_response(false, "All fields are required", 400, "");
        exit;
    }

    $name = strtolower(trim(strip_tags($_POST["name"])));
    $age = $_POST["age"];
    $cnic = trim(strip_tags($_POST["cnic"]));
    $address = strtolower(trim(strip_tags($_POST["address"])));
    $phno = trim(strip_tags($_POST["phno"]));
    $email = $_POST["email"];
    $prev_deg = strtolower(trim(strip_tags($_POST["prev_deg"])));
    $result_card = $_FILES["photo"]["tmp_name"];
    $program = trim(strip_tags($_POST["program"]));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        send_response(false, "Not a valid email", 400, "");
        exit;
    }

    if (!preg_match('/^[0-9]{13}$/', $cnic)){
        send_response(false, "Invalid CNIC", 400, "");
        exit;
    }

    if (!preg_match('/^03[0-9]{9}$/', $phno)) {
        send_response(false, "Invalid phone number", 400, "");
        exit;
    }

    try{
        // uploading result card to cloudinry
        $uploadResult = $cloudinary->uploadApi()->upload($result_card, [
            'folder' => 'applications',
            'resource_type' => 'image'
        ]);

        $imageUrl = $uploadResult['secure_url'];

        $insert_application_query = "INSERT INTO applications(name, age, cnic, address, phno, email, prev_deg, prev_result_card, program) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)";
        prepare_query($insert_application_query, "sisssssss", [$name, $age, $cnic, $address, $phno, $email, $prev_deg, $imageUrl, $program], $conn, true);

        send_response(true, "Application submitted successfully", 201, "");

    }catch(Exception $e){
        send_response(false, "Internal server error", 500, $e->getMessage());
    }
    
?>