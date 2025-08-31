<?php
session_start();
include("db.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $class = $_POST['class'];
    $roll_no = $_POST['roll_no'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO students (name, class, roll_no, email, phone) 
            VALUES ('$name', '$class', '$roll_no', '$email', '$phone')";

    if (mysqli_query($conn, $sql)) {
        $message = "<p style='color:green;'>✅ Student added successfully!</p>";
    } else {
        $message = "<p style='color:red;'>❌ Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
    }
    .container {
      margin: 60px auto;
      width: 400px;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #2575fc;
    }
    form input, form select {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #2575fc;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #1a5ed9;
    }
    .back-btn {
      display: block;
      margin-top: 15px;
      text-align: center;
      text-decoration: none;
      color: #2575fc;
      font-weight: bold;
    }
    .back-btn:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>➕ Add Student</h2>
    <?php echo $message; ?>
    <form method="POST">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="text" name="class" placeholder="Class" required>
      <input type="text" name="roll_no" placeholder="Roll No" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="phone" placeholder="Phone" required>
      <button type="submit">Save Student</button>
    </form>
    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
