<?php

    include "service/database.php";

    if(isset($_SESSION['is_login'])) {
        header('location: index.php');
    }
    $msg = null;

    if(isset($_POST['submit'])) {
        $username = $_POST['username'];
        $password = hash('sha256', $_POST['password']);

        $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";

        $res = $conn->query($sql);

        if(mysqli_num_rows($res) > 0){
            $data = $res->fetch_assoc();
            $_SESSION['username'] = $data['username'];
            $_SESSION['user_id'] = $data['user_id'];
            $_SESSION['avatar_url'] = $data['avatar_url'];
            $_SESSION['is_login'] = true;
            header('location: index.php');

            $msg = 'Successfully logged in';
        } else {
            $msg = 'Username or Password Invalid';
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | 67chan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
</head>
<body class="bg-zinc-900 text-white font-[DM_Sans] font-light">
    <?php include "components/header.php"; ?>
    <div class="w-full h-130 flex justify-center items-center p-4">
        <div class="p-6 rounded-xl border-amber-500 border-1 w-75">
            <h2 class="text-2xl font-semibold mb-4">Login to your account.</h2>
            <form action="login.php" method="POST" class="flex gap-3 flex-col">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="border-amber-500 border-1 focus:outline-none py-2 px-3 rounded hover:bg-zinc-800 focus:bg-zinc-800 transition duration-500ms">
                <label for="pass-check">Password</label>
                <input type="password" name="password" id="pass-check" class="border-amber-500 border-1 focus:outline-none py-2 px-3 rounded hover:bg-zinc-800 focus:bg-zinc-800 transition duration-500ms">
                <div class="flex items-center gap-2">
                <input type="checkbox" name="show-pass" id="show-pass" class="border-amber-500 border-1 cursor-pointer peer appearance-none hover:bg-zinc-800 checked:bg-amber-500 hover:checked:bg-amber-400 p-3 transition duration-500ms rounded" onclick="showPass()">
                <label class="cursor-pointer" for="show-pass">Show Password</label>
                <svg
                        class="w-4 h-4 text-white absolute translate-x-1 hidden peer-checked:block peer-hover:block peer-hover:opacity-25 peer-hover:animate-pulse peer-checked:peer-hover:animate-none peer-checked:peer-hover:opacity-100 pointer-events-none"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="#fff"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
                <input type="submit" name="submit" value="Login" class="bg-amber-500 hover:bg-amber-400 py-2 px-5 transition duration-500ms rounded">
                <?php

                    if($msg == "Successfully logged in" AND $msg != null) {
                        echo "<p class='text-emerald-400 bg-emerald-950 border-2 border-emerald-400 p-3 rounded my-2'>" . $msg . "</p>";
                    } else if($msg != null) {
                        echo "<p class='text-red-400 bg-red-950 border-2 border-red-400 p-3 rounded my-2'>" . $msg . "</p>";
                    }
                
                    
                
                ?>
            </form>
            <p class="mt-2">Don't have an account? <a href="signup.php" class="underline text-amber-500">Sign Up here</a></p>
        </div>
    </div>
    <script>
        function showPass() {
            const id = document.getElementById('pass-check');

            if (id.type === "password") {
                id.type = "text";
                } else {
                    id.type = "password";
                }
        }
    </script>
</body>
</html>