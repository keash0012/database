<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - School Management</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f9f9f9;
      color: #333;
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
      max-width: 1000px;
      margin: 40px auto;
      padding: 20px;
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }
    .about-section {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      margin-bottom: 40px;
      line-height: 1.6;
    }
    .team {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }
    .team-member {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      text-align: center;
      transition: 0.3s;
    }
    .team-member:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 12px rgba(0,0,0,0.2);
    }
    .team-member img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      margin-bottom: 15px;
    }
    .team-member h3 {
      margin-bottom: 5px;
      color: #34495e;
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
    <h1>About Us</h1>
    <div class="about-section">
      <p>
        Welcome to our <strong>School Management System</strong>.  
        Our mission is to provide a modern, easy-to-use platform to manage students, courses, and faculty efficiently.  
        We aim to help schools digitize their records and provide a seamless experience for teachers, students, and administrators.
      </p>
      <p>
        This system is designed with simplicity and performance in mind,  
        ensuring that schools can focus on education while we handle the management.
      </p>
    </div>

    <h1>Our Team</h1>
    <div class="team">
      <div class="team-member">
        <img src="https://via.placeholder.com/100" alt="Admin">
        <h3>Principal</h3>
        <p>Leads the school with vision and dedication.</p>
      </div>
      <div class="team-member">
        <img src="https://via.placeholder.com/100" alt="Teacher">
        <h3>Teachers</h3>
        <p>Experienced faculty helping students excel in their studies.</p>
      </div>
      <div class="team-member">
        <img src="https://via.placeholder.com/100" alt="Student">
        <h3>Students</h3>
        <p>The heart of our institution, learning and growing every day.</p>
      </div>
      <div class="team-member">
        <img src="https://via.placeholder.com/100" alt="Staff">
        <h3>Staff</h3>
        <p>Supporting smooth operations and administration of the school.</p>
      </div>
    </div>
  </div>

  <div class="footer">
    <p>&copy; <?php echo date("Y"); ?> School Management System | All Rights Reserved</p>
  </div>
</body>
</html>
