<?php
include 'db.php';

// Delete Logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM cars WHERE id=$id");
    header("Location: manage.php"); // Refresh page
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Cars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between mb-4">
        <h2>Manage Cars</h2>
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Car Name</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM cars ORDER BY id DESC");
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td><img src='uploads/{$row['image']}' width='60' height='40' style='object-fit:cover;'></td>
                    <td>{$row['car_name']}</td>
                    <td>₹" . number_format($row['price']) . "</td>
                    <td>
                        <a href='manage.php?delete={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete this car?\")'>Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>