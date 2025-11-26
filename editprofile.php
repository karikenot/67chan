<?php

    include 'service/database.php';
    if(isset($_POST['logout'])) {
        session_unset();
        session_destroy();
        header('location: index.php');
    }
    $user_id = $_SESSION['user_id'];
    $msg = null;

    if(isset($_POST['submit'])){
        $nickname = $_POST['nickname'];
        $username = $_POST['username'];
        $avatar_url = $_POST['avatar_url'];
        $bio = $_POST['bio'];

        $sql2 = "UPDATE users SET nickname = '$nickname', username = '$username', avatar_url = '$avatar_url', bio = '$bio' WHERE user_id = '$user_id'";

        try {
            if($conn->query($sql2)){
                $msg = "Successfully edited your profile";
            } else {
                $msg = "Failed to edit your profile";
            }
        } catch (mysqli_sql_exception) {
            $msg = "Username already used!";
        }
        
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | 67chan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-zinc-900 text-white font-[DM_Sans] font-light">
    <?php include "components/header.php"; ?>
    <div class="grid grid-cols-1 md:grid-cols-3">
        <div class="col-span-2 m-4 md:m-15">
            <?php
        
            $sql = "SELECT * FROM users WHERE user_id = '$user_id'";
            $result = $conn->query($sql);

            if($user = mysqli_num_rows($result) > 0) {
                while($user = $result->fetch_assoc()) {
                    $username = $user['username'];
                    $nickname = $user['nickname'];
                    $avatar_url = $user['avatar_url'];
                    $bio = $user['bio'];

                    echo "<form action='editprofile.php' method='POST' class='w-full'> <input type='text' name='nickname' value='$nickname' class='text-4xl font-semibold border-amber-500 border-1 focus:outline-none py-2 px-3 rounded hover:bg-zinc-800 focus:bg-zinc-800 transition duration-500ms'><br>";
                    echo "<label for='' class='text-2xl font-normal text-gray-300 border-amber-500 border-1 focus:outline-none py-2 px-3 rounded hover:bg-zinc-800 focus:bg-zinc-800 transition duration-500ms'>@</label> <input type='text' name='username' value='$username' class='text-2xl font-normal text-gray-300 my-2 border-amber-500 border-1 focus:outline-none py-2 px-3 rounded hover:bg-zinc-800 focus:bg-zinc-800 transition duration-500ms'> <br>";
                    echo "<label for='avaurl'>Avatar URL</label> <input type='url' value='$avatar_url' name='avatar_url' id='avaurl' class='border-amber-500 border-1 focus:outline-none py-2 px-3 mb-3 rounded hover:bg-zinc-800 focus:bg-zinc-800 transition duration-500ms'>";
                    echo "<textarea name='bio' placeholder='What's in your mind?' class='focus:outline-hidden resize-none w-full h-50 text-xl transition duration-500ms p-4 hover:bg-zinc-800 focus:bg-zinc-800 border-amber-500 border-2 rounded-xl'>
$bio</textarea>
                    <div class='w-full flex gap-3'><input type='submit' name='submit' value='Edit' class='cursor-pointer my-4 bg-amber-500 hover:bg-amber-400 py-2 px-5 transition duration-500ms rounded'><a class='cursor-pointer my-4 text-amber-500 border-amber-500 border-2 hover:border-amber-400 hover:text-amber-400 hover:bg-zinc-800 py-2 px-5 transition duration-500ms rounded' href='user.php?id=$user_id'>Discard</a></div> </form>";
                }
            }

        if($msg == "Successfully edited your profile" AND $msg != null) {
            echo "<p class='text-emerald-400 bg-emerald-950 border-2 border-emerald-400 p-3 rounded my-2'>" . $msg . "</p>";
        } else if($msg != null) {
            echo "<p class='text-red-400 bg-red-950 border-2 border-red-400 p-3 rounded my-2'>" . $msg . "</p>";
        }
        
        ?>
        <form action="editprofile.php" method="POST">
            <input type="submit" name="logout" class="cursor-pointer my-4 bg-amber-500 hover:bg-amber-400 py-2 px-5 transition duration-500ms rounded" value="Logout">
        </form>
        </div>
    </div>
    
</body>
</html>