<?php
session_start();
if (!isset($_SESSION['user_id'])) die("Unauthorized");

if (isset($_FILES['research'])) {
    $file = $_FILES['research'];

    // Only allow PDF
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    if ($ext !== 'pdf') {
        die("Only PDF files allowed!");
    }

    move_uploaded_file($file['tmp_name'], "submissions/".$_SESSION['user_id']."_research.pdf");
    echo "File uploaded!";
}
?>

<form method="post" enctype="multipart/form-data">
    Upload PDF: <input type="file" name="research" />
    <input type="submit" value="Submit" />
</form>
