<?php
/**
 * View Submissions Portal
 * Displays a managed list of user-uploaded research documents.
 */
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user records
$stmt = $pdo->prepare(
    "SELECT stored_name, original_name 
     FROM research 
     WHERE user_id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$files = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Professional security headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Submissions | Research Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-white border-b border-gray-200 px-6 py-4 mb-8">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <a href="u_dashboard.php" class="text-gray-500 hover:text-blue-600 transition">
                    <i class="fa-solid fa-house"></i>
                </a>
                <span class="text-gray-300">/</span>
                <h1 class="text-lg font-semibold text-gray-800">Your Submissions</h1>
            </div>
            <a href="upload.php" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg transition shadow-sm">
                <i class="fa-solid fa-plus mr-2"></i>New Submission
            </a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Document Name</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if (empty($files)): ?>
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center">
                                <i class="fa-regular fa-folder-open text-4xl text-gray-300 mb-4 block"></i>
                                <p class="text-gray-500">No research documents found.</p>
                                <a href="upload.php" class="text-blue-600 hover:underline text-sm mt-2 inline-block">Upload your first file</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($files as $file): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <i class="fa-solid fa-file-pdf text-red-500 text-lg mr-3"></i>
                                        <span class="text-sm font-medium text-gray-900">
                                            <?= htmlspecialchars($file['original_name']) ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-medium bg-blue-50 text-blue-600 rounded">PDF</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="file_view.php?file=/var/research_uploads/<?= urlencode($file['stored_name']) ?>" 
                                       class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800">
                                        View Document <i class="fa-solid fa-chevron-right ml-2 text-xs"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between text-xs text-gray-400">
            <p>Showing <?= count($files) ?> documents</p>
            <p>Secure Document Management System v1.0</p>
        </div>
    </main>

</body>
</html>
