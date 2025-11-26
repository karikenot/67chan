<?php

    include 'service/database.php';
    $post_id = $_GET['id'];
    if(isset($_SESSION['is_login'])){
        header('location:index.php#' . $post_id);

        if(isset($_POST['like'])){
        $post_id = $_GET['id'];
        $user_id = $_SESSION['user_id'];
        $sql4 = "INSERT INTO likes (post_id, user_id) VALUES ('$post_id', '$user_id')";
        try {
            if($conn->query($sql4)){
                header('location:index.php#' . $post_id);
            }
        } catch(mysqli_sql_exception){
            $sql2 = "DELETE FROM likes WHERE post_id = '$post_id' AND user_id = $user_id";
            $conn->query($sql2);
            header('location:index.php#' . $post_id);
            }
        }
    } else {
        header('location:index.php#' . $post_id);
    }

?>
