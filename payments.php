<?php
session_start();
include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Scholarship Management System for Partido State University</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>My Scholarship Payments</h1>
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

    <h2>Payment Records</h2>

    <table>
        <tr>
            <th>Amount</th>
            <th>Release Date</th>
            <th>Status</th>
        </tr>

        <?php
        $sql = "SELECT * FROM payments WHERE student_id='$student_id'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>

        <tr>
            <td>₱<?php echo $row['amount']; ?></td>
            <td><?php echo $row['payment_date']; ?></td>
            <td>
                <?php if ($row['status'] == "Received"): ?>
                    <span style="color:green;">✅ Received</span>
                <?php else: ?>
                    <span style="color:orange;">⏳ Pending</span>
                <?php endif; ?>
            </td>
        </tr>

        <?php
            endwhile;
        else:
        ?>
            <tr>
                <td colspan="3">No payment records found</td>
            </tr>
        <?php endif; ?>

    </table>

</div>

</main>

</body>
</html>