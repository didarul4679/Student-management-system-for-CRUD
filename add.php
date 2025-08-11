<?php
// File: add.php
// Purpose: Form to add a new student

include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $course = $_POST['course'];
    $address = $_POST['address'];

    $sql = "INSERT INTO students (name, email, age, course, address) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiss", $name, $email, $age, $course, $address);
    $stmt->execute();
    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Add New Student</h1>
        <form method="POST">
            <label>Name:</label><input type="text" name="name" required><br>
            <label>Email:</label><input type="email" name="email" required><br>
            <label>Age:</label><input type="number" name="age" required><br>
            <label>Course:</label><input type="text" name="course" required><br>
            <label>Address:</label><textarea name="address" required></textarea><br>
            <button type="submit" class="btn btn-add" aria-label="Add new student" data-tooltip="Add new student"><i class="fas fa-user-plus"></i> Add Student</button>
            <a href="index.php" class="btn btn-back" aria-label="Return to dashboard" data-tooltip="Return to dashboard"><i class="fas fa-arrow-left"></i> Back</a>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>