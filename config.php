<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $targetDir = "uploads/";
    $fileName = basename($_FILES["file"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

    // Check file type
    $allowedTypes = array('jpg','png','jpeg','gif');
    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
            // Store image path in DB
            $sql = "INSERT INTO items (item_name, description, location, status, image_path)
                    VALUES ('Item A', 'Some description', 'Location A', 'Lost', '$targetFilePath')";
            mysqli_query($conn, $sql);
            echo "File uploaded successfully!";
        } else {
            echo "Sorry, file upload failed.";
        }
    } else {
        echo "Only JPG, JPEG, PNG, & GIF files are allowed.";
    }
}
?>

<!-- Upload Form -->
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button type="submit" name="submit">Upload</button>
</form>
