<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Courses - School Management</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f9f9f9;
    }
    .navbar {
      background: #2c3e50;
      padding: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .navbar a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: bold;
      transition: 0.3s;
    }
    .navbar a:hover {
      color: #f39c12;
    }
    .container {
      max-width: 1100px;
      margin: 30px auto;
      padding: 20px;
    }
    h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #2c3e50;
    }
    .course-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }
    .course-card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .course-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 12px rgba(0,0,0,0.2);
    }
    .course-card h3 {
      margin-bottom: 10px;
      color: #34495e;
    }
    .course-card p {
      margin: 5px 0;
      color: #555;
    }
    .footer {
      text-align: center;
      background: #2c3e50;
      color: white;
      padding: 15px;
      margin-top: 40px;
    }
  </style>
</head>
<body>
  <header class="navbar">
    <h1>My School</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="courses.php">Courses</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
      <a href="login.php" class="btn">Login</a>
    </nav>
  </header>

  <div class="container">
    <h1>Our Courses</h1>
    <div class="course-grid">
      <div class="course-card">
        <h3>Mathematics</h3>
        <p><strong>Duration:</strong> 6 Months</p>
        <p><strong>Fees:</strong> ₹5000</p>
        <p>Learn advanced mathematics including algebra, geometry, and calculus.</p>
      </div>
      <div class="course-card">
        <h3>Science</h3>
        <p><strong>Duration:</strong> 6 Months</p>
        <p><strong>Fees:</strong> ₹6000</p>
        <p>Explore physics, chemistry, and biology with practical experiments.</p>
      </div>
      <div class="course-card">
        <h3>Computer Science</h3>
        <p><strong>Duration:</strong> 8 Months</p>
        <p><strong>Fees:</strong> ₹8000</p>
        <p>Learn coding, web development, and computer fundamentals.</p>
      </div>
      <div class="course-card">
        <h3>English Communication</h3>
        <p><strong>Duration:</strong> 4 Months</p>
        <p><strong>Fees:</strong> ₹4000</p>
        <p>Improve your English speaking, writing, and communication skills.</p>
      </div>
    </div>
  </div>

  <div class="footer">
    <p>&copy; <?php echo date("Y"); ?> School Management System | All Rights Reserved</p>
  </div>
</body>
</html>
