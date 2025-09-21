<?php
session_start();

// Protect page
if (!isset($_SESSION['name'])) {
  header("Location: ./register.php");
  exit();
}

$name = $_SESSION['name'];
$email = $_SESSION['email'];

include('../database.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tailwind Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    /* .nav-bar{
      max-width: 100%;
    } */
  </style>
 
</head>


<body class="bg-gray-100 min-h-screen flex flex-col">

  <!-- Top Navbar -->
  <nav class="bg-blue-600 text-white px-4 py-3 flex justify-between items-center nav-bar">
    <h1 class="text-xl font-bold">My Dashboard</h1>
    <div class="flex items-center gap-4">
      <span>Hello, <?php echo htmlspecialchars($name); ?> 👋</span>
      <a href="../logout.php" class="bg-white text-blue-600 px-3 py-1 rounded-md hover:bg-gray-200">Logout</a>
    </div>
  </nav>

  <!-- Dashboard Layout -->
  <div class="flex flex-1">

    <!-- Sidebar -->
    <?php include "./sidebar.php"; ?>

    <!-- Main Content -->

    <main class="flex-1 p-6">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Welcome to the Blogs 🎉</h2>

        <a href="./add.php"
          class="flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
          <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
          Add Blog
        </a>
      </div>



      <!-- Blogs Table -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200">
          <h3 class="text-lg font-semibold text-gray-900">All Blogs</h3>
          <a href="../dashboard.php">
            <button
              class="flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
              <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
              Back
            </button></a>
        </div>
        <div class="overflow-x-auto">
          <table class=" min-w-full text-xs sm:text-sm">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Id</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Author</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">

              <?php
              $sql = "SELECT * FROM blogs";
              $result = $conn->query($sql);
              $i = 1;
              while ($row = $result->fetch_assoc()) { ?>


                <tr class="hover:bg-gray-50">
                  <td class="px-6 py-4 text-sm text-gray-900"><?php echo $i; ?></td>
                  <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($row['TITLE']); ?></td>
                  <td class="px-6 py-4 text-sm text-gray-700"><?php echo htmlspecialchars($row['DESCRIPTION']); ?></td>
                  <td class="px-6 py-4 text-sm text-gray-500"><?php echo htmlspecialchars($row['AUTHOR']); ?></td>
                  <td class="px-6 py-4 text-sm text-gray-500"><?php echo htmlspecialchars($row['DATE']); ?></td>
                  <td class="max-w-full h-auto w-20 sm:w-24 md:w-28 rounded"><img src="<?php echo $row['Image'] ?>" alt="">
                  </td>
                  <td class="px-6 py-4 text-sm font-medium">
                    <a href="./edit.php?id=<?php echo $row['ID']; ?>"
                      class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                    <a href="./delete.php?id=<?= $row['ID']; ?>" onclick="return confirm('Are you sure?');"
                      class="text-red-600 hover:text-red-900">Delete</a>
                  </td>

                </tr>
                <?php $i++;
              }
              ?>


              <!-- <tr>
                  <td colspan="6" class="px-6 py-4 text-center text-gray-500">No blogs found.</td>
                </tr> -->

            </tbody>
          </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
          <div class="flex items-center justify-between">
            <p class="text-sm text-gray-700">Showing results</p>
            <div class="flex space-x-2">
              <button class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-gray-50">Previous</button>
              <button class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">Next</button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
    lucide.createIcons();
  </script>
</body>

</html>