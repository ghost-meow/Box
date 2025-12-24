<?php
/**
 * Research Upload Portal
 * Logic preserved exactly from original source.
 */
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    exit("Unauthorized");
}

$message = "";
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_FILES['research'])) {
        die("No file uploaded");
    }

    $file = $_FILES['research'];

    if ($file['error'] !== 0) {
        die("Upload error");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);

    if ($mime !== 'application/pdf') {
        die("Only PDF allowed");
    }

    // YOUR EXACT LOGIC AND PATH
    $uploadDir = "/var/research_uploads/";
    $safeName  = bin2hex(random_bytes(16)) . ".pdf";

    if (move_uploaded_file($file['tmp_name'], $uploadDir . $safeName)) {
        $stmt = $pdo->prepare(
            "INSERT INTO research (user_id, stored_name, original_name)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $_SESSION['user_id'],
            $safeName,
            $file['name']
        ]);

        $message = "Upload successful";
        $status = "success";
    } else {
        $message = "File system error: Check /var/research_uploads/ permissions.";
        $status = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Research | Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen flex flex-col font-sans">

    <nav class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <a href="u_dashboard.php" class="text-blue-600 font-semibold flex items-center hover:text-blue-800 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back to Dashboard
            </a>
            <span class="text-gray-400 text-sm font-medium uppercase tracking-wider">Research Submission</span>
        </div>
    </nav>

    <div class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white max-w-lg w-full rounded-2xl shadow-xl p-8 border border-gray-100">
            
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 text-blue-600 rounded-full mb-4">
                    <i class="fa-solid fa-file-arrow-up text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Submit Document</h2>
                <p class="text-gray-500 text-sm mt-1">Upload your research findings in PDF format.</p>
            </div>

            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-xl flex items-center <?php echo $status === 'success' ? 'bg-green-50 text-green-700 border border-green-100' : 'bg-red-50 text-red-700 border border-red-100'; ?>">
                    <i class="fa-solid <?php echo $status === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?> mr-3 text-lg"></i>
                    <p class="text-sm font-semibold"><?php echo htmlspecialchars($message); ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="space-y-6">
                <div class="relative group">
                    <label for="research" class="flex flex-col items-center justify-center w-full h-44 border-2 border-dashed border-gray-200 rounded-2xl cursor-pointer bg-gray-50 hover:bg-gray-100 hover:border-blue-400 transition-all">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i class="fa-solid fa-file-pdf text-4xl text-gray-300 group-hover:text-blue-500 mb-3 transition-colors"></i>
                            <p class="mb-1 text-sm text-gray-700 font-bold">Choose PDF File</p>
                            <p class="text-xs text-gray-400 font-medium">Original name will be preserved</p>
                        </div>
                        <input id="research" type="file" name="research" accept="application/pdf" required class="hidden" onchange="updateFileName(this)">
                    </label>
                    <div id="file-name" class="mt-3 text-center text-sm text-blue-600 font-bold"></div>
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-bold py-3.5 px-4 rounded-xl shadow-lg transition-all transform active:scale-[0.98]">
                    Start Upload
                </button>
            </form>
        </div>
    </div>

    <script>
        function updateFileName(input) {
            const fileNameDisplay = document.getElementById('file-name');
            if (input.files.length > 0) {
                fileNameDisplay.innerHTML = `<span class="bg-blue-50 px-3 py-1 rounded-full"><i class="fa-solid fa-paperclip mr-2"></i>${input.files[0].name}</span>`;
            }
        }
    </script>

</body>
</html>
