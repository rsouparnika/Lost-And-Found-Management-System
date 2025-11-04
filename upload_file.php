<?php
// File upload and DB insert
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli('localhost', 'root', '', 'database_db');
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    $item_name = htmlspecialchars($_POST['item_name']);

    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['file']['tmp_name'];
        $file_name = basename($_FILES['file']['name']);
        $upload_dir = 'uploads/';
        $file_path = $upload_dir . time() . '_' . $file_name;

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($file_tmp, $file_path)) {
            $sql = "INSERT INTO items (item_name, file_path) VALUES ('$item_name', '$file_path')";
            if ($conn->query($sql) === TRUE) {
                echo "File uploaded successfully! <a href='$file_path' target='_blank'>View File</a>";
            } else {
                echo "DB Error: " . $conn->error;
            }
        } else {
            echo "Upload failed.";
        }
    } else {
        echo "No valid file uploaded.";
    }

    $conn->close();
}
?>

<!-- Upload Form -->
<form action="" method="post" enctype="multipart/form-data">
    <label for="item_name">Item Name:</label>
    <input type="text" name="item_name" required><br><br>

    <label for="file">Choose a file to upload:</label>
    <input type="file" name="file" required><br><br>

    <button type="submit">Upload</button>
</form>
