<?php
session_start();
require_once '../config/db.php';


if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = $_POST['title'];
    $body = $_POST['body'];

    $img = $_FILES['image'];

    $errors=[];

    if(empty($title)){
        $errors[] = "title is required";
    }

    if(empty($body)){
        $errors[] = "body is required";
    }

    $img_name = $img['name'];
    $img_tmp_name = $img['tmp_name'];
    $img_size = $img['size'];
    $img_error = $img['error'];
    $ext = pathinfo($img_name, PATHINFO_EXTENSION);
    $img_new_name = uniqid() . '.' . $ext;


    if(empty($img)){
        $errors[] = "image is required";
    }else if($img_error > 0){
        $errors[] = "error uploading image";
    }else if(!in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])){
        $errors[] = "invalid image format";
    }else if($img_size > 1000000){
        $errors[] = "image size is too large";
    }

    if(count($errors) > 0){
        $_SESSION['error'] = $errors;
        header('Location: ../addPost.php');
        exit();
    }

    




    


    if(empty($errors)){

        $userId = $_SESSION['user_id'];
        $query = "INSERT INTO posts (title, body, image,user_id) VALUES ('$title', '$body', '$img_new_name',$userId)";

        $result= mysqli_query($conn, $query);
        if($result){
            move_uploaded_file($img_tmp_name, '../assets/images/postImage/' . $img_new_name);
            $_SESSION['success'] = "post added successfully";
            header('Location: ../index.php');
            exit();
        }
        $_SESSION['error'] = $errors;
        header('Location: ../addPost.php');
        exit();
    }else{
        header('Location: ../index.php');
        exit();
    }
}