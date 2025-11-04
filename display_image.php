<?php
// display_image.php - File to fetch and display the image from the database

// Include the database connection file
include('db.php');

// Fetch item_id from the query parameter (you can also use $_POST or $_GET)
$item_id = isset($_GET['item_id']) ? $_GET['item_id'] : 1; // Default to 1 if not provided

// Prepare SQL query to get image path based on item_id
$sql = "SELECT image_path FROM item_images WHERE item_id = ?";
$stmt = $conn->prepare($sql);

// Bind the item_id to the prepared statement
$stmt->bind_param("i", $item_id);

// Execute the statement
$stmt->execute();

// Bind the result to $image_path variable
$stmt->bind_result($image_path);

// Fetch the result
$stmt->fetch();

// Close the prepared statement
$stmt->close();

// Check if the image_path is found
if ($image_path) {
    // Construct the image path from the database filename (no need for full URL)
    $image_url = 'images/' . $image_path;

    // Display the image using the relative path
    echo "<h3>Item Image</h3>";
    echo "<img src='$image_url' alt='Image' style='max-width: 500px;'>";
} else {
    // If image_path is not found, show an error message
    echo "<p>Image not found for this item.</p>";
}

// Close the database connection
$conn->close();
?>
