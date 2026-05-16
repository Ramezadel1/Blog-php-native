<?php
session_start();
require_once 'config/db.php';


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT image FROM posts WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $oldImage = mysqli_fetch_assoc($result)['image'];


    $deleteQuery = "DELETE FROM posts WHERE id = $id";
    $deleteResult = mysqli_query($conn, $deleteQuery);


    if ($deleteResult) {
        $_SESSION['success'] = "post deleted successfully";
        unlink('assets/images/postImage/' . $oldImage);
            
        header('Location: index.php');
        exit();
    }
}
