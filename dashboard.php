<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Scholarship Portal - Partido State University</h1>
    <nav>
        <a href="index.html" class="active">Home</a>
        <a href="apply.php" class="active">Apply</a>
        <a href="status.php" class="active">Status</a>
        <a href="payments.php" class="active">Payments</a>
        <a href="admin-login.php" class="active">Admin</a>
    </nav>
</header>

<main class="center">

<div class="card">
    <h2>Welcome Student</h2>
    <p>You are logged in as: <b><?php echo $_SESSION['student_id']; ?></b></p>

    <p>Select a Category from the menu above.</p>
</div>

</main>

</body>
</html>