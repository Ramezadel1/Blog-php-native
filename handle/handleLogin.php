<?php
session_start();
require_once '../config/db.php';


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];

    


    if(!empty($email) && !empty($password)){

        $query = "SELECT id,name,password,email  FROM users WHERE email = ?";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $email);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if(mysqli_num_rows($result) == 0){
            $_SESSION['error'] = "Email not found";
        } else {
            $user = mysqli_fetch_assoc($result);
            $verify = password_verify($password, $user['password']);

            if($verify){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header('location:../index.php');
                exit();
            } else {
                $_SESSION['error'] = "Incorrect password";
            }
        }
    } else {
        $_SESSION['error'] = "All fields are required";
    }

    if(isset($_SESSION['error'])){
        header('location:../login.php');
        exit();
    }
        
}else {
    header('location:../login.php');
    exit();
}