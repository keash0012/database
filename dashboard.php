<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
    }

    .navbar {
      background: #2575fc;
      padding: 15px 20px;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar h2 {
      margin: 0;
    }

    .navbar a {
      color: white;
      text-decoration: none;
      margin-left: 20px;
      font-weight: bold;
      transition: 0.3s;
    }

    .navbar a:hover {
      color: #ffd700;
    }

    .sidebar {
      width: 220px;
      background: #333;
      position: fixed;
      top: 60px;
      left: 0;
      height: 100%;
      padding-top: 20px;
      transition: 0.3s;
    }

    .sidebar a {
      display: block;
      padding: 12px 20px;
      color: white;
      text-decoration: none;
      transition: 0.3s;
    }

    .sidebar a:hover {
      background: #444;
      padding-left: 30px;
    }

    .content {
      margin-left: 240px;
      padding: 20px;
    }

    .logout-btn {
      background: #ff4d4d;
      padding: 8px 12px;
      border-radius: 5px;
      color: white;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
    }

    .logout-btn:hover {
      background: #e60000;
    }
  </style>
</head>
<body>
  <!-- Top Navbar -->
  <div class="navbar">
    <h2>Welcome, <?php echo $_SESSION['username']; ?> 👋</h2>
    <div>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="sidebar">
    <a href="add_student.php">➕ Add Student</a>
    <a href="show_students.php">📋 Show Students</a>
    <a href="update_student.php">✏️ Update Student</a>
    <a href="delete_student.php">❌ Delete Student</a>
  </div>

  <!-- Page Content -->
  <div class="content">
    <h1>📊 Dashboard</h1>
    <p>Welcome to your School Management System Dashboard.  
       Select an option from the sidebar to manage students.</p>
  </div>
</body>
</html>
