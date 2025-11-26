<?php

include "service/database.php";
include "service/datetime.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>67chan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-zinc-900 text-white font-[DM_Sans] font-light">
    <?php include "components/header.php"; ?>
    <div class="w-full flex justify-center m-3">
        <form action="search.php" method="GET">
            <input name="q" class="border-amber-500 border-1 focus:outline-none py-2 px-3 rounded hover:bg-zinc-800 focus:bg-zinc-800 transition duration-500ms" type="search" placeholder="Find every posts...">
            <input type="submit" name="s" value="Search" class="cursor-pointer my-4 bg-amber-500 hover:bg-amber-400 py-2 px-5 transition duration-500ms rounded">
        </form>
    </div>
    <div><h2 class="my-2 text-center text-2xl font-bold">Posts</h2></div>
    <div class="flex justify-center w-full">
        
            <div class='grid grid-cols-1 gap-2 m-2 w-200 justify-between items-center'>
            <?php

                if(isset($_GET['s'])){
                    $query = $_GET['q'];
                } else {
                    $query = "";
                }
            
                $sql2 = "SELECT * FROM posts WHERE content LIKE '%$query%' ORDER BY created_at DESC";
                $result = $conn->query($sql2);
                $svg = "like";

                if($post = mysqli_num_rows($result) > 0) {
                    while($post = $result->fetch_assoc()) {

                        $post_id = $post['post_id'];
                        $user_id = $post['user_id'];
                        echo "<div id='$post_id' class='transition duration-500ms p-4 hover:bg-zinc-800 border-amber-500 border-2 rounded-xl w-full'>";

                        $sql3 = "SELECT * FROM users WHERE user_id = '$user_id'";
                        $result2 = $conn->query($sql3);
                        if($post2 = mysqli_num_rows($result2)){
                            while($post2 = $result2->fetch_assoc()) {
                                $avatar_url = $post2['avatar_url'];
                                $nickname = $post2['nickname'];
                                $username = $post2['username'];
                                echo "<p class='text-gray-400 flex'><a href='user.php?id=$user_id' class='flex items-center'><img src='$avatar_url' class='border-amber-500 border-1 w-8 h-8 object-cover mr-3 rounded-full '><span class='font-bold text-white mr-1'>$nickname</span> @$username</a></p>";
                            }
                        }
                        
                        echo "<p class='my-2'><pre class='my-2 font-[DM_Sans] whitespace-pre-wrap'>" . $post['content'] . "</pre></p>";
                        echo "<div class='w-full flex justify-between'>";
                        echo "<p class='text-gray-400'>";
                        $curr_time = $post['created_at'];

                        $time_ago = strtotime($curr_time) - 21600;

                        echo time_Ago($time_ago) . "\n";
                        echo "</p>";
                        echo "<div class='flex gap-6'>";
                        echo "<div class='flex gap-3'>";

                        if(isset($_SESSION['is_login'])){
                            $user_host_id = $_SESSION['user_id'];
                        $sql4 = "SELECT * FROM likes WHERE post_id = '$post_id' AND user_id = '$user_host_id'";
                        $result3 = $conn->query($sql4);
                        if($like = mysqli_num_rows($result3) > 0) {
                            $svg = "liked";
                        } else {
                            $svg = "like";
                        }
                        }

                        $sql5 = "SELECT COUNT(*) AS like_count FROM likes WHERE post_id = '$post_id'";
                        $result4 = $conn->query($sql5);
                        $count = $result4->fetch_assoc();

                        $sql6 = "SELECT COUNT(*) AS comment_count FROM comments WHERE post_id = '$post_id'";
                        $result5 = $conn->query($sql6);
                        $count2 = $result5->fetch_assoc();

                        echo "<form action='like.php?id=$post_id' method='POST'><button type='submit' name='like'><img class='cursor-pointer hover:text-grey-400' src='assets/icons/$svg.svg'></button></form><p>" . $count['like_count'] . "</p>";
                        echo "</div>";
                        echo "<div class='flex gap-3'>";
                        echo "<a href='post.php?id=$post_id'><img src='assets/icons/comment.svg'></a><p>" . $count2['comment_count'] . "</p>";
                        echo "</div>
                        </div>
                    </div>
                </div>";
                    }
                }
            
            ?>
        </div>
</body>
</html>