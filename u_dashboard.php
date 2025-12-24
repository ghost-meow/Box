<?php
/**
 * User Dashboard
 * Core session logic remains untouched.
 */
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Professional security headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard | Research Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased">

    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <span class="text-xl font-bold text-blue-600 tracking-tight">RESEARCH<span class="text-gray-800">PORTAL</span></span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-500 italic">Logged in as User #<?php echo $_SESSION['user_id']; ?></span>
                    <a href="logout.php" class="text-sm font-medium text-red-600 hover:text-red-800 transition flex items-center">
                        <i class="fa-solid fa-right-from-bracket mr-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900">Welcome to your Dashboard</h2>
            <p class="mt-2 text-sm text-gray-600">Manage your research submissions and track progress.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <a href="upload.php" class="group block p-6 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-blue-400 transition-all duration-200">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-lg group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-file-arrow-up text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Submit Research</h3>
                        <p class="text-sm text-gray-500">Upload documents (PDF only)</p>
                    </div>
                </div>
            </a>

            <a href="view.php" class="group block p-6 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-blue-400 transition-all duration-200">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-green-50 text-green-600 rounded-lg group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-list-check text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">View Submissions</h3>
                        <p class="text-sm text-gray-500">Review your existing work</p>
                    </div>
                </div>
            </a>

            <div class="p-6 bg-gray-100 rounded-xl border border-dashed border-gray-300 flex items-center justify-center">
                <p class="text-sm text-gray-400 font-medium">Coming Soon: Profile Settings</p>
            </div>

        </div>
    </main>

    <footer class="mt-auto py-6 text-center text-gray-400 text-xs">
        &copy; <?php echo date("Y"); ?> Research Portal. All activities are monitored.
    </footer>

</body>
</html>
