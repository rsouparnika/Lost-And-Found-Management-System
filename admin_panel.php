<?php
session_start();  // Make sure this is at the top
include 'db.php'; 

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM lost_items WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
}

// Fetch lost and found items
$lost_items = $conn->query("SELECT * FROM lost_items");
$found_items = $conn->query("SELECT * FROM found_items");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .delete-btn {
            color: white;
            background-color: #dc3545;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        .logout {
            display: inline-block;
            margin-bottom: 20px;
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .logout:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h2>Admin Panel</h2>
    <a class="logout" href="logout.php">Logout</a>

    <h3>Lost Items</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Description</th>
            <th>Report Date</th>
            <th>Contact Info</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $lost_items->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['item_name']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td><?php echo $row['report_date']; ?></td>
                <td><?php echo $row['contact_info']; ?></td>
                <td>
                    <a class="delete-btn" href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this item?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>

    <h3>Found Items</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Description</th>
            <th>Report Date</th>
            <th>Contact Info</th>
        </tr>
        <?php while ($row = $found_items->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['item_name']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td><?php echo $row['report_date']; ?></td>
                <td><?php echo $row['contact_info']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
