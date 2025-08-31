<?php
session_start();
include("db.php");

if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$student = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $roll_no = $_POST['roll_no'];
    $class = $_POST['class'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE students SET name='$name', roll_no='$roll_no', class='$class', email='$email', phone='$phone' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: manage_students.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Student</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Edit Student</h2>
  <form method="POST">
    <input type="text" name="name" value="<?php echo $student['name']; ?>" required>
    <input type="text" name="roll_no" value="<?php echo $student['roll_no']; ?>" required>
    <input type="text" name="class" value="<?php echo $student['class']; ?>" required>
    <input type="email" name="email" value="<?php echo $student['email']; ?>">
    <input type="text" name="phone" value="<?php echo $student['phone']; ?>">
    <button type="submit">Update Student</button>
  </form>
  <a href="manage_students.php">Back</a>
</body>
</html>
