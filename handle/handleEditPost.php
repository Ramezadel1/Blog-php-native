<?php
session_start();
require_once '../config/db.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['id'])) {
    $title = $_POST['title'];
    $body = $_POST['body'];
    $img = $_FILES['image'];
    $id = $_GET['id'];


    $errors = [];

    if (empty($title)) {
        $errors[] = "title is required";
    }

    if (empty($body)) {
        $errors[] = "body is required";
    }


    $query = "SELECT image FROM posts WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $oldImage = mysqli_fetch_assoc($result)['image'];






    if (isset($_FILES['image']) && $_FILES['image']['name']) {

        $img_name = $img['name'];
        $img_tmp_name = $img['tmp_name'];
        $img_error = $img['error'];
        $img_size = $img['size'] / (1024 * 1024); // Convert to MB
        $ext = pathinfo($img_name, PATHINFO_EXTENSION);
        $img_new_name = uniqid() . '.' . $ext;



        if (empty($img)) {
            $errors[] = "image is required";
        } else if ($img_error > 0) {
            $errors[] = "error uploading image";
        } else if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            $errors[] = "invalid image format";
        } else if ($img_size > 5) {
            $errors[] = "image size is too large";
        }
    } else {
        $img_new_name = $oldImage;
    }



    if (empty($errors)) {
        $query = "UPDATE posts SET title = '$title', body = '$body', image = '$img_new_name' WHERE id = $id";
        $result = mysqli_query($conn, $query);
        if ($result) {
            $_SESSION['success'] = "post updated successfully";
            if ($img_name) {
                move_uploaded_file($img_tmp_name, '../assets/images/postImage/' . $img_new_name);
                unlink('../assets/images/postImage/' . $oldImage);
            }
            header('Location: ../index.php');
            exit();
        }
    }
    $_SESSION['error'] = $errors;
    header('Location: ../addPost.php');
    exit();
} else {
    header('Location: ../index.php');
    exit();
}
