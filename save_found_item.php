<?php
include 'db.php';

// Ensure the POST data exists before accessing it
$item_name = isset($_POST['item_name']) ? $_POST['item_name'] : '';
$description = isset($_POST['description']) ? $_POST['description'] : '';
$report_date = isset($_POST['report_date']) ? $_POST['report_date'] : '';
$contact_info = isset($_POST['contact_info']) ? $_POST['contact_info'] : '';

// Handle file upload
$file_path = ''; // Variable to store the file path if an image is uploaded

if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['file']['tmp_name'];
    $file_name = basename($_FILES['file']['name']);
    $upload_dir = 'uploads/';
    $file_path = $upload_dir . time() . '_' . $file_name;

    // Create the upload directory if it doesn't exist
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Move the uploaded file to the desired directory
    if (!move_uploaded_file($file_tmp, $file_path)) {
        echo "Error: Failed to upload the file.";
        exit;
    }
}

// Correct SQL query syntax (now with image file path)
$sql = "INSERT INTO found_items (item_name, description, report_date, contact_info, image_path) 
        VALUES ('$item_name', '$description', '$report_date', '$contact_info', '$file_path')";

// Execute the query
if ($conn->query($sql) === TRUE) {
    echo "
    <html>
        <head>
            <title>Item Submission Status</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f7f7f7;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                }
                .popup {
                    background-color: #28a745;
                    color: white;
                    border-radius: 10px;
                    padding: 20px;
                    box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
                    width: 300px;
                    text-align: center;
                    position: relative;
                }
                .popup h2 {
                    margin: 0;
                    font-size: 24px;
                }
                .popup p {
                    margin: 10px 0;
                    font-size: 16px;
                }
                .popup .tick {
                    font-size: 40px;
                    margin-bottom: 15px;
                }
                .popup .close-btn {
                    background-color: #0069d9;
                    color: white;
                    padding: 10px 20px;
                    border-radius: 5px;
                    cursor: pointer;
                    border: none;
                }
                .popup .close-btn:hover {
                    background-color: #0056b3;
                }
            </style>
        </head>
        <body>
            <div class='popup'>
                <div class='tick'>✔️</div>
                <h2>Success</h2>
                <p>Found item submitted successfully!</p>
                <form action='index.php'>
                    <button type='submit' class='close-btn'>Go to Home</button>
                </form>
            </div>
        </body>
    </html>";
} else {
    // Error handling - displayed as a pop-up
    echo "
    <html>
        <head>
            <title>Item Submission Status</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f7f7f7;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                }
                .popup {
                    background-color: #dc3545;
                    color: white;
                    border-radius: 10px;
                    padding: 20px;
                    box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
                    width: 300px;
                    text-align: center;
                    position: relative;
                }
                .popup h2 {
                    margin: 0;
                    font-size: 24px;
                }
                .popup p {
                    margin: 10px 0;
                    font-size: 16px;
                }
                .popup .error {
                    font-size: 40px;
                    margin-bottom: 15px;
                }
                .popup .close-btn {
                    background-color: #0069d9;
                    color: white;
                    padding: 10px 20px;
                    border-radius: 5px;
                    cursor: pointer;
                    border: none;
                }
                .popup .close-btn:hover {
                    background-color: #0056b3;
                }
            </style>
        </head>
        <body>
            <div class='popup'>
                <div class='error'>❌</div>
                <h2>Error</h2>
                <p>Error in uploading the item: " . $conn->error . "</p>
                <form action='submit_item.php'>
                    <button type='submit' class='close-btn'>Go Back</button>
                </form>
            </div>
        </body>
    </html>";
}

$conn->close();
?>
