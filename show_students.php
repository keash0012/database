<?php
session_start();
include("db.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $delete_sql = "DELETE FROM students WHERE id=$id";
    mysqli_query($conn, $delete_sql);
    header("Location: show_student.php"); // refresh after delete
    exit();
}

// Fetch students
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Show Students</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
    }
    .container {
      width: 90%;
      margin: 50px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #2575fc;
      margin-bottom: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    table, th, td {
      border: 1px solid #ddd;
    }
    th {
      background: #2575fc;
      color: white;
      padding: 10px;
      text-align: center;
    }
    td {
      padding: 10px;
      text-align: center;
    }
    tr:nth-child(even) {
      background: #f9f9f9;
    }
    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      text-decoration: none;
      font-size: 14px;
    }
    .edit-btn {
      background: #28a745;
      color: white;
    }
    .edit-btn:hover {
      background: #218838;
    }
    .delete-btn {
      background: #dc3545;
      color: white;
    }
    .delete-btn:hover {
      background: #c82333;
    }
    .back-btn {
      display: inline-block;
      margin-top: 15px;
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
    <h2>📋 Student Records</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Class</th>
        <th>Roll No</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Actions</th>
      </tr>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['class']; ?></td>
          <td><?php echo $row['roll_no']; ?></td>
          <td><?php echo $row['email']; ?></td>
          <td><?php echo $row['phone']; ?></td>
          <td>
            <a href="update_student.php?id=<?php echo $row['id']; ?>" class="btn edit-btn">✏ Edit</a>
            <a href='delete_student.php?id=<?php echo $row['id']; ?>' onclick="return confirm('Are you sure you want to delete this student?')" class="btn delete-btn">Delete</a>

          </td>
        </tr>
      <?php } ?>
    </table>
    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
