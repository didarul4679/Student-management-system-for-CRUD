<?php
// File: edit.php
// Purpose: Form to edit an existing student

include 'db_connection.php';

$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id=$id";
$result = $conn->query($sql);
$student = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $course = $_POST['course'];
    $address = $_POST['address'];

    $sql = "UPDATE students SET name=?, email=?, age=?, course=?, address=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssissi", $name, $email, $age, $course, $address, $id);
    $stmt->execute();
    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Edit Student</h1>
        <form method="POST">
            <label>Name:</label><input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required><br>
            <label>Email:</label><input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required><br>
            <label>Age:</label><input type="number" name="age" value="<?php echo $student['age']; ?>" required><br>
            <label>Course:</label><input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>" required><br>
            <label>Address:</label><textarea name="address" required><?php echo htmlspecialchars($student['address']); ?></textarea><br>
            <button type="submit" class="btn btn-edit" aria-label="Update student details" data-tooltip="Update student details"><i class="fas fa-save"></i> Update Student</button>
            <a href="index.php" class="btn btn-back" aria-label="Return to dashboard" data-tooltip="Return to dashboard"><i class="fas fa-arrow-left"></i> Back</a>
        </form>
    </div>
</body>
</html>

<?php $conn->close(); ?>