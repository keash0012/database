<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - School Management</title>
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
      max-width: 800px;
      margin: 40px auto;
      padding: 20px;
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }
    .contact-box {
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    form label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
    }
    form input, form textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }
    form button {
      background: #2c3e50;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }
    form button:hover {
      background: #f39c12;
    }
    .info {
      margin-top: 30px;
      line-height: 1.6;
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
    <h1>Contact Us</h1>
    <div class="contact-box">
      <form method="post" action="">
        <label for="name">Your Name</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Your Email</label>
        <input type="email" id="email" name="email" required>

        <label for="message">Your Message</label>
        <textarea id="message" name="message" rows="6" required></textarea>

        <button type="submit" name="send">Send Message</button>
      </form>

      <?php
      if (isset($_POST['send'])) {
          $name = htmlspecialchars($_POST['name']);
          $email = htmlspecialchars($_POST['email']);
          $message = htmlspecialchars($_POST['message']);

          // (For demo) Just show confirmation
          echo "<p style='margin-top:15px; color:green; font-weight:bold;'>Thank you, $name! Your message has been received.</p>";

          // 🚀 Later you can save to DB or send email with PHP mail() or PHPMailer
      }
      ?>
    </div>

    <div class="info">
      <h3>Our Address</h3>
      <p>123 School Street, City, State, ZIP</p>

      <h3>Email</h3>
      <p>info@schoolmanagement.com</p>

      <h3>Phone</h3>
      <p>+91 9876543210</p>
    </div>
  </div>

  <div class="footer">
    <p>&copy; <?php echo date("Y"); ?> School Management System | All Rights Reserved</p>
  </div>
</body>
</html>
