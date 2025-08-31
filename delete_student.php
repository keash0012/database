<?php
include("db.php");

// ✅ Check if id is passed
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete query
    $sql = "DELETE FROM students WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        // ✅ Redirect back to student list with success message
        header("Location: show_students.php?msg=Student deleted successfully");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "⚠️ No student ID provided.";
}
?>
