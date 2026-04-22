<?php
include "db.php";

$student_id = "";
$results = null;

if (isset($_GET['student_id'])) {

    $student_id = $_GET['student_id'];

    $sql = "SELECT * FROM applications 
            WHERE student_id='$student_id'";

    $results = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Application Status</title>
    <link rel="stylesheet" href="style.css">
    <style>
        nav a{
            width: 100%;
        }
    </style>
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

<main class="center">

<div class="card">

    <h2>Check Application Status</h2>

    <form method="GET">
        <input type="text" name="student_id" placeholder="Enter Student ID" required>
        <button type="submit">Search</button>
    </form>

    <?php if ($results !== null): ?>

        <table>
            <tr>
                <th>Scholarship</th>
                <th>Status</th>
            </tr>

            <?php if ($results->num_rows > 0): ?>

                <?php while ($row = $results->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['scholarship_type']; ?></td>
                        <td>
                            <?php echo $row['status']; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="2">No applications found</td>
                </tr>

            <?php endif; ?>

        </table>

    <?php endif; ?>

</div>

</main>

</body>
</html>