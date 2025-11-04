<?php
// Database connection
$conn = new mysqli('localhost', 'root', '', 'database_db');
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = htmlspecialchars($_POST['item_name']);
    $description = htmlspecialchars($_POST['description']);

    // Check if file is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['image']['tmp_name'];
        $file_name = basename($_FILES['image']['name']);
        $upload_dir = 'uploads/';
        $upload_path = $upload_dir . time() . '_' . $file_name;

        // Create uploads directory if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Move uploaded file
        if (move_uploaded_file($file_tmp_path, $upload_path)) {
            // Insert details into the database
            $sql = "INSERT INTO items (item_name, description, image_url) VALUES ('$item_name', '$description', '$upload_path')";
            if ($conn->query($sql) === TRUE) {
                echo "Item successfully submitted!";
                echo "<p>Image Path: <a href='$upload_path' target='_blank'>$upload_path</a></p>";
            } else {
                echo "Error: " . $conn->error;
            }
        } else {
            echo "Failed to move uploaded file.";
        }
    } else {
        echo "No valid file uploaded.";
    }
}

$conn->close();
?>
