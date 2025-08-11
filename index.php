<?php
// File: index.php
// Purpose: Dashboard - List students with only names and view options, plus CRUD links

include 'db_connection.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM students WHERE id=$id";
    $conn->query($sql);
    header("Location: index.php");
}

$sql = "SELECT id, name FROM students";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Student Management System</h1>
        <a href="add.php" class="btn btn-add" aria-label="Add new student" data-tooltip="Add new student"><i class="fas fa-user-plus"></i> Add New Student</a>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td>
                                <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-view" aria-label="View details of <?php echo htmlspecialchars($row['name']); ?>" data-tooltip="View full details"><i class="fas fa-eye"></i> View</a>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-edit" aria-label="Edit <?php echo htmlspecialchars($row['name']); ?>" data-tooltip="Edit student details"><i class="fas fa-edit"></i> Edit</a>
                                <a href="index.php?delete=<?php echo $row['id']; ?>" class="btn btn-delete" aria-label="Delete <?php echo htmlspecialchars($row['name']); ?>" data-tooltip="Delete student" onclick="return confirm('Are you sure?');"><i class="fas fa-trash"></i> Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="2">No students found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php $conn->close(); ?>