<?php
session_start();
if (!isset($_SESSION["user"])) {
  header("Location: login.php");
  exit;
}
$username = htmlspecialchars($_SESSION["user"]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: url('cce.jpg') no-repeat center center fixed;
      background-size: cover;
      position: relative;
    }

    /* Dark overlay */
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

    .dashboard-card,
    aside,
    header {
      position: relative;
      z-index: 1;
    }
  </style>
</head>

<body class="min-h-screen flex">

  <!-- Sidebar -->
  <aside class="w-full md:w-64 bg-black/90 p-6 shadow-lg border-b md:border-b-0 md:border-r-4 border-yellow-400">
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
  <main class="flex-1 p-8 text-white relative z-1">
    <!-- Header -->
    <header class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-yellow-400">Welcome, <?php echo $username; ?>! ⚜️</h1>
      <a href="edit_profile.php"
        class="bg-yellow-500 text-black font-bold px-6 py-2 rounded-lg shadow hover:bg-yellow-600 transition">
        ✏️ Edit Profile
      </a>
    </header>

    <!-- Dashboard Cards -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="dashboard-card bg-black/80 p-6 rounded-xl shadow border-2 border-yellow-400">
        <h2 class="text-xl font-semibold text-yellow-300">📊 User Info</h2>
        <p class="mt-2 text-gray-300">Manage your personal details and update your profile.</p>
      </div>
      <div class="dashboard-card bg-black/80 p-6 rounded-xl shadow border-2 border-yellow-400">
        <h2 class="text-xl font-semibold text-yellow-300">⚙️ Settings</h2>
        <p class="mt-2 text-gray-300">Customize your preferences and account settings.</p>
      </div>
      <div class="dashboard-card bg-black/80 p-6 rounded-xl shadow border-2 border-yellow-400">
        <h2 class="text-xl font-semibold text-yellow-300">📬 Messages</h2>
        <p class="mt-2 text-gray-300">Check notifications and new updates.</p>
      </div>
    </section>
  </main>
</body>

</html>