<?php
    include_once("../database.php");
    include_once("../utils.php");

    function signup($username, $email, $password, $role, $conn){
        if(empty($username) || empty($email) || empty($password)){
            send_response(false, "All fields are required", 400, "");
            exit;
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            send_response(false, "Not a valid email", 400, "");
            exit;
        }

        if(strlen($username) > 20){
            send_response(false, "Username must have maximum 20 characters", 400, "");
            exit;
        }

        $username = strtolower(strip_tags($username));
        $password = password_hash($password, PASSWORD_DEFAULT);

        try{
            // checking if username already exists
            $get_user = "SELECT username FROM users where username = ? OR email = ?";
            $user = prepare_query($get_user, "ss", [$username,$email], $conn, false);

            if(mysqli_num_rows($user) > 0){
                send_response(false, "Username or Email Already Exists", 400, "");
                exit;
            }

            // inserting user in database
            $insert_user_query = "INSERT INTO users(username, email, password, role) VALUES(?, ?, ?, ?)";
            $id = prepare_query($insert_user_query, "ssss", [$username, $email, $password, $role], $conn, true);

        }catch(Exception $e){
            send_response(false, "Internal server error", 500, "");
        }
    }
?>