<!DOCTYPE html>
<html>
<head>
    <title>Apply</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Scholarship Management System for Partido State University</h1>
    <nav>
        <a href="index.html" class="active">Home</a>
        <a href="apply.php" class="active">Apply</a>
        <a href="status.php" class="active">Status</a>
        <a href="payments.php" class="active">Payments</a>
        <a href="admin-login.php" class="active">Admin</a>
    </nav>
</header>

<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_POST['student_id'];
    $scholarship_type = $_POST['scholarship_type'];

    $sql = "INSERT INTO applications (student_id, scholarship_type, status)
            VALUES ('$student_id', '$scholarship_type', 'Pending')";

    if ($conn->query($sql) === TRUE) {
        $message = "Application submitted successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}
?>

<main class="center">
    <div class="card">
        <h2>Apply for Scholarship</h2>
        <?php
        if (!empty($message)) {
          echo "<p style='color:green;'>$message</p>";
        }
        ?>
        <form method="POST">
    
    <input type="text" name="student_id" placeholder="Student ID" required>

    <select name="scholarship_type" required>
        <option value="">Select Scholarship</option>
        <option value="Academic">Academic Scholarship</option>
        <option value="Sports">Sports Scholarship</option>
    </select>

    <button type="submit">Submit</button>
</form>
    </div>
</main>

</body>
</html>