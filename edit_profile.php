<?php
session_start();
if (!isset($_SESSION["user"])) {
  header("Location: login.php");
  exit;
}

$username = $_SESSION["user"];
$usersFile = "users.txt";
$fullname = $email = $password = "";

// Load current user info
if (file_exists($usersFile)) {
  $lines = file($usersFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    $parts = explode("|", $line);
    if (count($parts) >= 4 && trim($parts[2]) === $username) {
      $fullname = trim($parts[0]);
      $email    = trim($parts[1]);
      $password = trim($parts[3]);
      break;
    }
  }
}

// Save changes
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $fullname = trim($_POST["fullname"]);
  $email    = trim($_POST["email"]);
  $password = trim($_POST["password"]);

  // Rewrite users.txt with updated info
  $updatedLines = [];
  foreach ($lines as $line) {
    $parts = explode("|", $line);
    if (count($parts) >= 4 && trim($parts[2]) === $username) {
      $parts[0] = $fullname;
      $parts[1] = $email;
      $parts[3] = $password;
      $line = implode(" | ", $parts);
    }
    $updatedLines[] = $line;
  }
  file_put_contents($usersFile, implode("\n", $updatedLines) . "\n");

  // Update session (optional for showing name in dashboard)
  $_SESSION["fullname"] = $fullname;

  header("Location: dashboard.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Edit Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: url('cce.jpg') no-repeat center center fixed;
      background-size: cover;
    }
  </style>
</head>

<body class="flex items-center justify-center min-h-screen">
  <div class="bg-black/90 backdrop-blur-md p-8 rounded-2xl shadow-2xl w-full max-w-lg border-4 border-yellow-400">
    <h1 class="text-3xl font-bold text-yellow-400 mb-6 text-center">✏️ Edit Profile</h1>
    <form method="post" class="space-y-5">
      <!-- Full Name -->
      <div>
        <label class="block text-left text-yellow-300 font-medium">Full Name</label>
        <input type="text" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>"
          class="w-full border-2 border-gray-600 rounded-lg px-3 py-2 bg-black/70 text-white focus:ring-2 focus:ring-yellow-400" required>
      </div>
      <!-- Email -->
      <div>
        <label class="block text-left text-yellow-300 font-medium">Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>"
          class="w-full border-2 border-gray-600 rounded-lg px-3 py-2 bg-black/70 text-white focus:ring-2 focus:ring-yellow-400" required>
      </div>
      <!-- Password -->
      <div>
        <label class="block text-left text-yellow-300 font-medium">Password</label>
        <input type="password" name="password" value="<?php echo htmlspecialchars($password); ?>"
          class="w-full border-2 border-gray-600 rounded-lg px-3 py-2 bg-black/70 text-white focus:ring-2 focus:ring-yellow-400" required>
      </div>
      <!-- Save Button -->
      <div class="flex space-x-4">
        <button type="submit" class="bg-yellow-500 text-black font-bold px-6 py-3 rounded-lg shadow hover:bg-yellow-600 transition">
          💾 Save Changes
        </button>
        <a href="welcome.php" class="bg-gray-400 text-black font-bold px-6 py-3 rounded-lg shadow hover:bg-gray-500 transition flex items-center justify-center">
          ❌ Cancel
        </a>
      </div>

    </form>
  </div>
</body>

</html>