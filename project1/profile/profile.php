<?php
session_start();

// Protect page
if (!isset($_SESSION['name'])) {
  header("Location: ../register.php");
  exit();
}


include('../database.php');

$name = $_SESSION['name'];
$email = $_SESSION['email'];
$password = $_SESSION['password'];
$success = "";

$sql = "SELECT * FROM user WHERE email='$email'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$ID = $row["ID"];
$name = $row["Full_Name"];
$email = $row["Email"];
$password = $row["Password"];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = htmlspecialchars($_POST['name']);
  $email = htmlspecialchars($_POST['email']);
  $password = htmlspecialchars($_POST['password']);

  if (!empty($name) && !empty($email) && !empty($password) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $sql1 = "UPDATE user SET Full_Name='$name', Email='$email', Password='$password' WHERE ID='$ID'";
    $result1 = $conn->query($sql1);

    if ($result1 === TRUE) {
      $success = "Successfully updated";
      $_SESSION["name"] = $name;
      $_SESSION["email"] = $email;
      $_SESSION["password"] = $password;
    } else {
      $success = "Update failed: " . $conn->error;
    }
  } else {
    $success = "Please fill all fields correctly.";
  }
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

  <!-- Top Navbar -->
  <nav class="bg-blue-600 text-white px-4 py-3 flex justify-between items-center">
    <h1 class="text-xl font-bold">My Dashboard</h1>
    <div class="flex items-center gap-4">
      <span>Hello, <?php echo htmlspecialchars($name); ?> 👋</span>
      <a href="../logout.php" class="bg-white text-blue-600 px-3 py-1 rounded-md hover:bg-gray-200">Logout</a>
    </div>
  </nav>

  <!-- Dashboard Layout -->
  <div class="flex flex-1">

    <!-- Sidebar -->
    <?php include "./sidebarprofile.php"; ?>

    <!-- Main Content -->
    <main class="flex-1 p-6">
      <!-- Header Section -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-800">
          Welcome to the Profile 🎉
        </h2>

        <!-- Back Button -->
        <a href="../dashboard.php"
          class="flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
          <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
          Back
        </a>
      </div>
       <div class="successmsg">
          <p><?php echo $success; ?></p>
        </div>

      <!-- Profile Form -->
      <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="bg-white shadow rounded-lg p-6 max-w-lg">

        <div class="mb-4">
          <label for="name" class="block text-gray-700 font-medium mb-2">Name</label>
          <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>"
            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
       

        <div class="mb-4">
          <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
          <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"
            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
          <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>

          <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($password); ?>"
            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">

          <div class="flex items-center mt-2">
            <input id="showPassword" type="checkbox"
              class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
              onclick="document.getElementById('password').type = this.checked ? 'text' : 'password'">
            <label for="showPassword" class="ml-2 text-gray-600">Show Password</label>
          </div>
        </div>



        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition-colors">
          Edit Profile
        </button>
      </form>
    </main>
  </div>

  <!-- Lucide Icons -->
  <script>
    lucide.createIcons();
  </script>
</body>

</html>