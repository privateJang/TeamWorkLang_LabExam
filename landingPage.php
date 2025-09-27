<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University of Mindanao - College of Computing Education</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: url('cce.jpg') no-repeat center center fixed;
            background-size: cover;
            position: relative;
            min-height: 100vh;
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 0;
        }

        .content {
            position: relative;
            z-index: 1;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">
    <!-- Hero Section -->
    <main class="content flex-1 flex items-center justify-center py-12 px-4">
        <div class="text-center max-w-4xl mx-auto">
            <!-- Main Logo -->
            <div class="mb-8">
                <img src="cce.jpg" alt="CSG Logo"
                    class="w-32 h-32 mx-auto rounded-full border-4 border-yellow-400 shadow-2xl">
            </div>

            <!-- Main Title -->
            <h1 class="text-4xl md:text-6xl font-bold text-yellow-400 mb-4 uppercase tracking-wide">
                University of Mindanao
            </h1>
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-6">
                College of Computing Education
            </h2>

            <!-- Description -->
            <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-3xl mx-auto leading-relaxed">
                Welcome to the official portal of the Students for the College of Computing Education.
                We represent the voice of students and work towards enhancing your academic experience through
                innovative programs, events, and student support services.
            </p>

            <!-- Action Buttons (Login & Register only) -->
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="login.php"
                    class="bg-yellow-500 text-black font-bold px-10 py-4 rounded-lg shadow-lg hover:bg-yellow-600 transition-all duration-300 transform hover:scale-105">
                    🔐 Student Login
                </a>
                <a href="register.php"
                    class="border-2 border-yellow-400 text-yellow-300 font-bold px-10 py-4 rounded-lg shadow-lg hover:bg-yellow-400 hover:text-black transition-all duration-300">
                    📝 Create Account
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="content bg-black/90 text-white py-6 border-t-4 border-yellow-400">
        <div class="container mx-auto px-4 text-center">
            <p class="text-gray-300">&copy; <?php echo date('Y'); ?> CCE - College of Computing Education. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>