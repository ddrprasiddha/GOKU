<?php
session_start();

// Protect page
if (!isset($_SESSION['name'])) {
    header("Location: ../login.php");
    exit();
}

include "../database.php";
$editid = $_GET["id"];
$sql = "SELECT * FROM blogs WHERE blogs.ID=$editid";
$result = $conn->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $title = $row["TITLE"];
    $description = $row["DESCRIPTION"];
    $author = $row["AUTHOR"];
    $date = $row["DATE"];
}


$imageerror = $titleerror = $desperror = $authorerror = $dateerror = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = htmlspecialchars(trim($_POST["title"]));
    $description = htmlspecialchars(trim($_POST["description"]));
    $author = htmlspecialchars(trim($_POST["author"]));
    $date = htmlspecialchars(trim($_POST["date"]));
    $filename = $_FILES["image"]["name"];
    $filepath = "uploads/" . $filename;

    // Validation
    if(empty($_FILES["image"]["name"])) 
        $filepath = $row["Image"];
    if (empty($title))
        $titleerror = "Required title";
    if (empty($description))
        $desperror = "Required description";
    if (empty($author))
        $authorerror = "Required author";
    if (empty($date))
        $dateerror = "Required date";


    // Only insert if no errors
    if (empty($titleerror) && empty($desperror) && empty($authorerror) && empty($dateerror)) {
        // Use prepared statements (recommended)
        if(!empty($_FILES["image"]["name"])){
            unlink($row["image"]);
            move_uploaded_file($_FILES["image"]["tmp_name"], $filepath);
         }
        $update = "UPDATE blogs SET TITLE='$title',DESCRIPTION='$description',AUTHOR='$author',DATE='$date' ,Image='$filepath' WHERE ID='$editid'";
        $updatedresult = $conn->query($update);

        if ($updatedresult === TRUE) {
            header("Location: ./index.php");
            exit();
        } else {
            echo "Error: " . $conn->error; // debug info
        }
     
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style>
        span {
            color: crimson;
        }
    </style>
</head>

<body class="h-full">
    <div class="flex h-full">
        <!-- Sidebar -->
        <?php include './sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Users Management</h2>
                        <p class="text-sm text-gray-600">Manage and monitor user accounts</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Search -->
                        <div class="relative">
                            <input type="text" placeholder="Search users..."
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <i data-lucide="search" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                        </div>
                        <!-- Add User Button -->
                        <a href="./index.php">
                            <button
                                class="flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
                                Back
                            </button></a>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-6">

                <!-- Users Table -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?= $editid ?>" method="post"
                            class="p-6 space-y-4 min-w-[400px]" enctype="multipart/form-data">
                            <!-- Title -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Title</label>
                                <input name="title" type="text" placeholder="Enter title" value="<?php echo $title; ?>"
                                    class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                                <span><?php echo $titleerror; ?></span>
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea name="description" placeholder="Enter description" rows="4"
                                    class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"> <?php echo $description; ?></textarea>
                                <span><?php echo $desperror; ?></span>

                            </div>

                            <!-- Author & Date -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Author</label>
                                    <input value="<?php echo $author; ?>" name="author" type="text"
                                        placeholder="Enter author name"
                                        class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                                    <span><?php echo $authorerror; ?></span>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Date</label>
                                    <input value="<?php echo $date; ?>" name="date" type="date"
                                        class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
                                    <span><?php echo $dateerror; ?></span>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Image</label>
                                    <input type="file" name="image">
                                    <span><?php echo $imageerror; ?></span>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="pt-4">
                                <button type="submit"
                                    class="w-full sm:w-auto px-4 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </main>
        </div>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

    </script>
</body>

</html>