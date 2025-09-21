<?php
session_start();

// Protect page
if (!isset($_SESSION['name'])) {
    header("Location: ./register.php");
    exit();
}

$name = $_SESSION['name'];
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tailwind Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

  <!-- Top Navbar -->
  <nav class="bg-blue-600 text-white px-4 py-3 flex justify-between items-center">
    <h1 class="text-xl font-bold">My Dashboard</h1>
    <div class="flex items-center gap-4">
      <span>Hello, <?php echo htmlspecialchars($name); ?> 👋</span>
      <a href="./logout.php" class="bg-white text-blue-600 px-3 py-1 rounded-md hover:bg-gray-200">Logout</a>
    </div>
  </nav>

  <!-- Dashboard Layout -->
  <div class="flex flex-1">
    
    <!-- Sidebar -->
    <aside class="hidden md:block w-64 bg-white shadow-md p-4">
      <h2 class="text-lg font-semibold mb-4">Menu</h2>
      <ul class="space-y-2">
        <li><a href="#" class="block px-3 py-2 rounded-md bg-blue-100 text-blue-700 font-medium">🏠 Home</a></li>
        <li><a href="./blogs/index.php" class="block px-3 py-2 rounded-md hover:bg-gray-100">📚 Blogs</a></li>
        <li><a href="./profile/profile.php" class="block px-3 py-2 rounded-md hover:bg-gray-100">👤 Profile</a></li>
        <!-- <li><a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-100">⚙ Settings</a></li>
        <li><a href="#" class="block px-3 py-2 rounded-md hover:bg-gray-100">📊 Reports</a></li> -->
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">
      <h2 class="text-2xl font-bold mb-2">Welcome, <?php echo htmlspecialchars($name); ?> 🎉</h2>
      <p class="text-gray-600 mb-6">Your email: <strong><?php echo htmlspecialchars($email); ?></strong></p>

      <!-- Dashboard Cards -->
      <!-- <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition">
          <h3 class="text-lg font-semibold">📊 Reports</h3>
          <p class="text-gray-600">View your latest reports</p>
        </div>
        <div class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition">
          <h3 class="text-lg font-semibold">⚙ Settings</h3>
          <p class="text-gray-600">Manage account preferences</p>
        </div> -->
        <a href="./blogs/index.php">
        <div class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition mb-2">
          <h3 class="text-lg font-semibold">📚 Blogs</h3>
          <p class="text-gray-600">Update the Info</p>
        </div>
        </a>
        <a href="./profile/profile.php">
        <div class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition">
          <h3 class="text-lg font-semibold">👤Profile</h3>
          <p class="text-gray-600">Update your Profile</p>
        </div></a>
      </div>
    </main>
  </div>

</body>
</html>
