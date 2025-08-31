<?php
include("db.php");

$student = null;

// ✅ If ID is passed in URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // prevent SQL injection

    $sql = "SELECT * FROM students WHERE id=$id";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $student = mysqli_fetch_assoc($result);
    } else {
        die("⚠️ Student not found!");
    }
}

// ✅ Update data when form is submitted
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $class = $_POST['class'];
    $roll_no = $_POST['roll_no'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE students SET 
                name='$name',
                class='$class',
                roll_no='$roll_no',
                email='$email',
                phone='$phone'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: show_students.php?msg=Student updated successfully");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f9; }
        .form-container {
            width: 400px; margin: 50px auto; padding: 25px;
            background: #fff; box-shadow: 0px 0px 10px #ccc; border-radius: 10px;
        }
        .form-container h2 { text-align: center; margin-bottom: 20px; }
        input {
            width: 100%; padding: 10px; margin: 8px 0;
            border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            background: #28a745; color: white; border: none; padding: 10px;
            width: 100%; border-radius: 5px; cursor: pointer;
        }
        button:hover { background: #218838; }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Update Student</h2>
    <?php if ($student): ?>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
        <input type="text" name="name" value="<?php echo $student['name']; ?>" required>
        <input type="text" name="class" value="<?php echo $student['class']; ?>" required>
        <input type="text" name="roll_no" value="<?php echo $student['roll_no']; ?>" required>
        <input type="email" name="email" value="<?php echo $student['email']; ?>" required>
        <input type="text" name="phone" value="<?php echo $student['phone']; ?>" required>
        <button type="submit" name="update">Update</button>
    </form>
    <?php else: ?>
        <p style="color:red; text-align:center;">⚠️ No student selected to update!</p>
    <?php endif; ?>
</div>
</body>
</html>
