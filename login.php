<?php
session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (empty($username) || empty($password)) {
        $message = "<p class='text-red-600 font-semibold'>⚠️ All fields are required.</p>";
    } else {
        $found = false;

        if (file_exists("users.txt")) {
            $lines = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lines as $line) {
                $parts = explode("|", $line);
                if (count($parts) >= 4) {
                    $storedUser = trim($parts[2]);
                    $storedPass = trim($parts[3]);

                    if ($storedUser === $username && $storedPass === $password) {
                        $_SESSION["user"] = $username;
                        $found = true;
                        break;
                    }
                }
            }
        }

        if ($found) {
            header("Location: welcome.php");
            exit;
        } else {
            $message = "<p class='text-red-600 font-semibold'>❌ Invalid username or password.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: url('cce.jpg') no-repeat center center fixed;
            background-size: cover;
            position: relative;
        }

        /* Dark overlay so form is readable */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 0;
        }

        .login-card {
            position: relative;
            z-index: 1;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center">

    <div class="login-card bg-black/90 backdrop-blur-md shadow-lg rounded-2xl p-8 w-full max-w-md border-4 border-yellow-400">
        <h1 class="text-3xl font-bold text-yellow-400 mb-6 text-center">⚜️ User Login ⚜️</h1>

        <?php if (!empty($message)) echo "<div class='mb-4 text-center'>$message</div>"; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-left font-medium text-yellow-300">Username</label>
                <input type="text" name="username" required class="w-full border-2 border-gray-500 rounded-lg px-3 py-2 focus:ring focus:ring-yellow-400">
            </div>

            <div>
                <label class="block text-left font-medium text-yellow-300">Password</label>
                <input type="password" name="password" required class="w-full border-2 border-gray-500 rounded-lg px-3 py-2 focus:ring focus:ring-yellow-400">
            </div>

            <div class="text-center space-y-3">
                <button type="submit" class="bg-yellow-500 text-black font-bold px-6 py-2 rounded-lg shadow hover:bg-yellow-600 transition duration-300">⚜️ Login</button>
                <div>
                    <a href="register.php" class="inline-block bg-gray-700 text-yellow-300 px-6 py-2 rounded-lg shadow hover:bg-gray-600 transition duration-300">⚜️ Don’t have an account? Register</a>
                </div>
            </div>
        </form>
    </div>
</body>

</html>