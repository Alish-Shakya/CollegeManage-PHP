<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username'])) {
    header("Location: index.php");
}

$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id=$id";
$result = $conn->query($sql);
$student = $result->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";
    if($conn->query($sql)){
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>
    <form method="POST">
        <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br>
        <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br>
        <input type="text" name="course" value="<?php echo $student['course']; ?>" required><br>
        <input type="submit" name="update" value="Update Student">
    </form>
</body>
</html>
