<?php
$officers = [
  ["name" => "Joevan Capote", "position" => "President", "year" => "3rd Year"],
  ["name" => "VP", "position" => "Vice President", "year" => "3rd Year"],
  ["name" => "SEC", "position" => "Secretary", "year" => "2nd Year"],
  ["name" => "TRE", "position" => "Treasurer", "year" => "3rd Year"],
  ["name" => "AUDI", "position" => "Auditor", "year" => "2nd Year"],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>CSG Officers</title>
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
      margin-left: 16rem;
      /* space for sidebar */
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

    <!-- Return Button (Top Right) -->
    <div class="w-full flex justify-end mb-6">
      <a href="welcome.php"
        class="bg-yellow-400 text-black font-semibold px-4 py-2 rounded-lg shadow-md hover:bg-yellow-300 transition-colors">
        ⬅️ Return to Homepage
      </a>
    </div>

    <!-- Content Container (Centered After Sidebar) -->
    <div class="max-w-4xl mx-auto">

      <!-- Logo & Title -->
      <div class="text-center mb-8">
        <img src="csg.jpg" alt="CSG Logo"
          class="w-28 h-28 mx-auto rounded-full border-4 border-yellow-400 shadow-md mb-4">
        <h1 class="text-3xl md:text-4xl font-bold text-yellow-400 mb-1 uppercase tracking-wide">
          College Student Government
        </h1>
        <p class="text-sm md:text-base text-gray-200">College of Computing Education</p>
      </div>

      <!-- Officers Table -->
      <section class="bg-black/85 shadow-2xl rounded-lg overflow-hidden border-4 border-yellow-400">
        <div class="p-4 md:p-6">
          <h2 class="text-xl font-semibold text-yellow-300 mb-4">👥 2025-2026 Officers</h2>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead class="bg-yellow-400 text-black uppercase text-sm tracking-wider">
                <tr>
                  <th class="py-3 px-4">Name</th>
                  <th class="py-3 px-4">Position</th>
                  <th class="py-3 px-4">Year Level</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($officers as $officer): ?>
                  <tr class="border-b border-gray-700 hover:bg-gray-800 transition-colors">
                    <td class="py-3 px-4 text-white"><?php echo htmlspecialchars($officer["name"]); ?></td>
                    <td class="py-3 px-4 text-yellow-300 font-semibold"><?php echo htmlspecialchars($officer["position"]); ?></td>
                    <td class="py-3 px-4 text-white"><?php echo htmlspecialchars($officer["year"]); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

        </div>
      </section>

    </div>
  </div>

</body>

</html>