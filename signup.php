<?php

    include "service/database.php";

    $msg = null;

    if(isset($_POST["submit"])) {
        if($_POST['password'] != $_POST['confirm_password']) {
            echo "password doestn match";
        } else {
            $username = $_POST['username'];
            $email = $_POST['email'];
            $avatar_url = "https://ui-avatars.com/api/?background=fe9a00&color=18181b&name=" . $username;
            $password = hash('sha256', $_POST['password']);
            
            $sql = "INSERT INTO users (username, nickname, avatar_url, email, password) VALUES ('$username', '$username', '$avatar_url', '$email', '$password')";

            try {
                if($conn->query($sql) === TRUE) {
                    $msg = "Successfully created an account";
                } else {
                    $msg = "Failed to create an account";
                }
            } catch(mysqli_sql_exception) {
                $msg = "Username or Email already used!";
            }
        }
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | 67chan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
</head>
<body class="bg-zinc-900 text-white font-[DM_Sans] font-light">
    <?php include "components/header.php"; ?>
    <div class="w-full h-170 flex justify-center items-center">
        <div class="p-6 rounded-xl border-amber-500 border-1 w-120 my-5">
            <h2 class="text-2xl font-semibold mb-4">Sign up your own account.</h2>
            <form action="signup.php" method="POST" class="flex gap-3 flex-col">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="border-amber-500 border-1 focus:outline-none py-2 px-3 rounded hover:bg-zinc-700 focus:bg-zinc-700 transition duration-500ms">
                <label for="Email">Email</label>
                <input type="email" id="email" name="email" class="border-amber-500 border-1 focus:outline-none py-2 px-3 rounded hover:bg-zinc-700 focus:bg-zinc-700 transition duration-500ms invalid:border-red-500 invalid:bg-red-950">
                <label for="password">Password</label>
                <input type="password" name="password" id="pass-check" id="password" class="border-amber-500 border-1 focus:outline-none py-2 px-3 rounded hover:bg-zinc-700 focus:bg-zinc-700 transition duration-500ms">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" name="confirm_password" id="cpass-check" id="password" class="border-amber-500 border-1 focus:outline-none py-2 px-3 rounded hover:bg-zinc-700 focus:bg-zinc-700 transition duration-500ms">
                <div class="flex items-center gap-2">
                <input type="checkbox" name="show-pass" id="show-cpass" id="show-pass" class="border-amber-500 border-1 cursor-pointer peer appearance-none hover:bg-zinc-800 checked:bg-amber-500 hover:checked:bg-amber-400 p-3 transition duration-500ms rounded" onclick="showPass()">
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

                    if($msg == "Successfully created an account" AND $msg != null) {
                        echo "<p class='text-emerald-400 bg-emerald-950 border-2 border-emerald-400 p-3 rounded my-2'>" . $msg . "</p>";
                    } else if($msg != null) {
                        echo "<p class='text-red-400 bg-red-950 border-2 border-red-400 p-3 rounded my-2'>" . $msg . "</p>";
                    }
                
                    
                
                ?>
            </form>
            <p class="mt-2">Already have an account? <a href="login.php" class="underline text-amber-500">Login here</a></p>
            <p class="mt-4 text-center">By signing in you accepted our <a href="tos.php" class="underline text-amber-500">Terms of Service</a></p>
        </div>
    </div>
    <script>
        function showPass() {
            const id = document.getElementById('pass-check');
            const cid = document.getElementById('cpass-check');

            if (id.type === "password") {
                id.type = "text";
                } else {
                    id.type = "password";
                }

            if (cid.type === "password") {
                cid.type = "text";
                } else {
                    cid.type = "password";
                }
        }
    </script>
</body>
</html>