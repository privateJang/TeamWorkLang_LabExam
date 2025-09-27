<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Events & Announcements</title>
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
            background: rgba(0, 0, 0, 0.6);
            z-index: 0;
        }

        .page {
            position: relative;
            z-index: 1;
            margin-left: 16rem; /* Match officers.php layout */
        }
    </style>
</head>

<body class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="fixed top-0 left-0 h-full w-64 bg-black/90 p-6 shadow-lg border-r-4 border-yellow-400 z-10">
        <div class="flex items-center gap-3 mb-6">
            <img src="cce.jpg" alt="CSG Logo" class="w-14 h-14 rounded-full border-2 border-yellow-400 shadow-sm">
            <div>
                <h2 class="text-lg font-bold text-yellow-400">⚜️ CCE</h2>
                <p class="text-sm text-gray-200">College of Computing Education</p>
            </div>
        </div>

        <nav class="space-y-3">
            <a href="welcome.php" class="block text-yellow-300 font-medium hover:text-yellow-500">🏠 Home</a>
            <a href="about.php" class="block text-yellow-300 font-medium hover:text-yellow-500">ℹ️ About Us</a>
            <a href="edit_profile.php" class="block text-yellow-300 font-medium hover:text-yellow-500">👤 Edit Profile</a>
            <a href="officers.php" class="block text-yellow-300 font-medium hover:text-yellow-500">👥 View CSG Officers</a>
            <a href="eventAnnouncement.php" class="block text-yellow-300 font-medium hover:text-yellow-500">📢 Events & Announcements</a>
            <a href="logout.php" class="block text-yellow-300 font-medium hover:text-yellow-500">🚪 Logout</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="page w-full p-8 flex flex-col">

        <!-- ✅ Return Button (Same style & placement as officers.php) -->
        <div class="w-full flex justify-end mb-6">
            <a href="welcome.php"
                class="bg-yellow-400 text-black font-semibold px-4 py-2 rounded-lg shadow-md hover:bg-yellow-300 transition-colors">
                ⬅️ Return to Homepage
            </a>
        </div>

        <!-- Content Container -->
        <div class="max-w-4xl mx-auto">

            <!-- Title -->
            <div class="text-center mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-yellow-400 uppercase tracking-wide">Events & Announcements</h1>
                <p class="text-sm md:text-base text-gray-200">Stay updated with recent and upcoming activities</p>
            </div>

            <!-- Announcements Section -->
            <section class="bg-black/85 shadow-2xl rounded-lg p-6 border-4 border-yellow-400 text-gray-200 space-y-4">

                <div>
                    <h2 class="text-xl font-semibold text-yellow-300 mb-1">📘 Third Exam</h2>
                    <p>Held on <span class="font-medium">September 26</span>.</p>
                </div>

                <div>
                    <h2 class="text-xl font-semibold text-yellow-300 mb-1">📝 Final Exam (First Term)</h2>
                    <p>Scheduled on <span class="font-medium">October 9–10</span>.</p>
                </div>

                <div>
                    <h2 class="text-xl font-semibold text-yellow-300 mb-1">🏅 Intramurals</h2>
                    <p>Date <span class="font-medium">to be announced soon</span>.</p>
                </div>

            </section>

        </div>
    </div>

</body>

</html>
