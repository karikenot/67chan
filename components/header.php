<div class="sticky top-0">
    <div class="flex justify-center w-full">
        <nav class="flex p-5 m-4 border-amber-500 border-2 rounded-xl w-200 justify-between items-center backdrop-blur-sm">
            <div class="flex gap-6 items-center">
                <a href="index.php" class="font-extrabold text-xl hover:text-gray-200 transition duration-500ms">67chan</a>
                <a href="search.php" class="hover:text-gray-200 transition duration-500ms hidden md:block">Search</a>
                <a href="popular.php" class="hover:text-gray-200 transition duration-500ms hidden md:block">Popular</a>
            </div>
            <div>
                <?php
                
                    if(isset($_SESSION['is_login'])) {
                        $user_id = $_SESSION['user_id'];
                        $sql = "SELECT * FROM users WHERE user_id = '$user_id'";
                        $res = $conn->query($sql);
                        if(mysqli_num_rows($res) > 0){
                            $data = $res->fetch_assoc();
                            $avatar_url = $data['avatar_url'];

                            echo "<a href='user.php?id=" . $_SESSION['user_id'] . "'><img class='w-12 rounded-full aspect-square object-cover border-amber-500 border-2' src='$avatar_url' alt=''></a>";
                        }
                    } else {
                        echo "<a href='login.php' class='bg-amber-500 hover:bg-amber-400 py-2 px-5 transition duration-500ms rounded'>Login</a>";
                    }
                
                ?>
                
            </div>
        </nav>
    </div>
    <div class="flex justify-center w-full md:hidden">
        <nav class="flex p-5 my-1 mx-4 border-amber-500 border-2 rounded-xl w-200 justify-around items-center backdrop-blur-sm">
            <a href="search.php" class="hover:text-gray-200 transition duration-500ms">Search</a>
            <a href="popular.php" class="hover:text-gray-200 transition duration-500ms">Popular</a>
        </nav>
    </div>
</div>