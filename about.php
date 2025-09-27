<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>About Us</title>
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

  <!-- Sidebar (Fixed Left) -->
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
  <div class="page flex flex-col items-center p-8 w-full">

    <!-- Return Button (Top Right) -->
    <div class="w-full flex justify-end mb-6">
      <a href="welcome.php"
        class="bg-yellow-400 text-black font-semibold px-4 py-2 rounded-lg shadow-md hover:bg-yellow-300 transition-colors">
        ⬅️ Return to Homepage
      </a>
    </div>

    <!-- Logo -->
    <div class="mb-6">
      <img src="cce.jpg" alt="CSG Logo"
        class="w-32 h-32 mx-auto rounded-full border-4 border-yellow-400 shadow-lg">
    </div>

    <!-- Title -->
    <h1 class="text-3xl md:text-4xl font-bold text-yellow-400 mb-6 text-center uppercase tracking-wide">
      About Us
    </h1>

    <!-- Content Card -->
    <div class="bg-black/90 text-white shadow-2xl rounded-lg p-8 w-full max-w-3xl border-4 border-yellow-400">
      <p class="mb-4 text-justify">
        The <span class="text-yellow-300 font-semibold">College of Computing Education</span>
        maintains its reputation as one of the best computer schools in the region through its
        PACUCOA Level III accredited programs as well as being a certified Center of Development.
        The college is composed of highly qualified faculty members who are skilled and equipped
        with the updated skills in different fields of computer studies.
      </p>

      <p class="mb-4 text-justify">
        The Computer Science and Information Technology program of the college is granted
        <span class="text-yellow-300 font-semibold">Center of Development (COD)</span> status
        by CHED. It has forged collaborations with Apple, Google, Microsoft and IBM.
      </p>

      <h2 class="text-xl font-bold text-yellow-300 mb-2">📚 Programs Offered:</h2>
      <ul class="list-disc list-inside space-y-1 text-gray-200">
        <li>Bachelor of Science in Information Technology</li>
        <li>Bachelor of Science in Computer Science</li>
        <li>Bachelor of Science in Information Systems</li>
        <li>Bachelor of Library and Information Science</li>
        <li>Bachelor of Science in Entertainment and Multimedia Computing – Digital Animation</li>
        <li>Bachelor of Science in Entertainment and Multimedia Computing – Game Development</li>
        <li>Bachelor of Multimedia Arts</li>
      </ul>
    </div>
  </div>

</body>

</html>