<?php
    include_once("../headers.php");
    include_once("../database.php");
    include_once("../utils.php");
    session_start();

    $input = json_decode(file_get_contents("php://input"), true);
    if(isset($_SESSION["id"])){
        send_response(false, "You are already logged in", 400, "");
        exit;
    }

    if (!$input || empty($input["username"]) || empty($input["password"])) {
        send_response(false, "All fields are required", 400, "");
        exit;
    }

    $username = strtolower(strip_tags($input["username"]));
    $password = $input["password"];

    try{
        $verify_username_query = "SELECT id, username, password FROM users where username = ?";
        $query_result = prepare_query($verify_username_query, "s", [$username], $conn, false);
        $is_valid_username = mysqli_num_rows($query_result);

        if (!$is_valid_username) {
            send_response(false, "Invalid username or password", 404, "");
            exit;
        }

        $user_data = $query_result->fetch_assoc();
        $password_hash = $user_data["password"];
        $is_valid_password = password_verify($password, $password_hash);

        if(!$is_valid_password){
            send_response(false, "Invalid username or password", 401, "");
            exit;
        }
        
        session_regenerate_id(true);
        $_SESSION["id"] = $user_data["id"];
        send_response(true, "Logged in successfully", 200, ["username"=>$user_data["username"]]);
        exit;
    }catch(Exception $e){
        send_response(false, "Internal server error", 500, "");
    }
?>