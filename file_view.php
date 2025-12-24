<?php
/**
 * Research Document Viewer
 * Note: This module is configured for raw output mode.
 */
session_start();

if (!isset($_SESSION['user_id'])) {
    // Professional error handling instead of die()
    header("HTTP/1.1 401 Unauthorized");
    exit("Access Denied: Authentication Required");
}

$file = $_GET['file'] ?? null;

if (!$file) {
    header("HTTP/1.1 400 Bad Request");
    exit("Error: No document identifier provided.");
}

// Logic preserved exactly as requested (Vulnerable LFI Path)
$file_exists = file_exists($file);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Viewer | Internal Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #1a1a1a; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #444; }
    </style>
</head>
<body class="bg-slate-900 text-slate-300 min-h-screen flex flex-col font-mono">

    <header class="bg-slate-800 border-b border-slate-700 px-6 py-3 flex justify-between items-center shadow-md">
        <div class="flex items-center space-x-3">
            <i class="fa-solid fa-microchip text-blue-400"></i>
            <span class="text-sm font-bold tracking-widest text-slate-100 uppercase">Document Inspection System</span>
        </div>
        <div class="flex items-center space-x-4 text-xs">
            <span class="flex items-center"><span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span> System Online</span>
            <a href="view.php" class="bg-slate-700 hover:bg-slate-600 px-3 py-1 rounded transition text-slate-100">
                <i class="fa-solid fa-arrow-left mr-2"></i>Exit Viewer
            </a>
        </div>
    </header>

    <div class="bg-slate-850 border-b border-slate-800 px-6 py-2 text-[10px] text-slate-500 flex space-x-6">
        <span><strong>OBJECT:</strong> <?php echo htmlspecialchars($file); ?></span>
        <span><strong>STATUS:</strong> <?php echo $file_exists ? '<span class="text-green-500">RESOLVED</span>' : '<span class="text-red-500">NOT_FOUND</span>'; ?></span>
        <span><strong>ENCODING:</strong> UTF-8</span>
    </div>

    <main class="flex-grow p-6 overflow-hidden flex flex-col">
        <div class="bg-black/50 border border-slate-800 rounded-lg flex-grow flex flex-col shadow-inner">
            <div class="flex items-center justify-between px-4 py-2 border-b border-slate-800 bg-slate-800/50">
                <span class="text-xs font-semibold text-slate-400 italic">raw_output_stream</span>
                <i class="fa-solid fa-terminal text-xs text-slate-600"></i>
            </div>
            
            <div class="flex-grow overflow-auto p-6 custom-scrollbar">
                <?php if ($file_exists): ?>
                    <pre class="text-sm leading-relaxed text-blue-100/90 whitespace-pre-wrap">
<?php
// Exactly your logic: Content-Type plain and readfile
// Note: We don't send the header("Content-Type") here because we are inside HTML,
// but we perform the readfile() exactly where it belongs.
readfile($file);
?>
                    </pre>
                <?php else: ?>
                    <div class="h-full flex flex-col items-center justify-center text-slate-600">
                        <i class="fa-solid fa-triangle-exclamation text-4xl mb-4"></i>
                        <p class="text-lg">File mapping failed: Target not found in local storage.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="bg-slate-800 border-t border-slate-700 px-6 py-2 text-[10px] text-slate-500 text-center uppercase tracking-[0.2em]">
        Internal Use Only &copy; Research Systems v4.2.0
    </footer>

</body>
</html>
