<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Scholarship Management System for Partido State University</h1>
    <nav>
        <a href="index.html">Home</a>
        <a href="apply.php">Apply</a>
        <a href="status.php">Status</a>
        <a href="payments.php">Payments</a>
        <a href="admin-login.php" class="active">Admin</a>
    </nav>
    <style>
    nav a{
        width: 100%;
    }
    .admin-container {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 30px;
}   

    .admin-card {
    background: white;
    width: 90%;
    max-width: 900px;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 10px gray;
}

    .admin-card h2 {
    text-align: center;
    color: #1461aa;
    margin-bottom: 20px;
}

    .admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

    .admin-table th {
    background: #1461aa;
    color: white;
    padding: 10px;
}

    .admin-table td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: center;
}

    .admin-table select {
    padding: 5px;
    border-radius: 5px;
}

    .admin-btn {
    margin-top: 15px;
    width: 100%;
    padding: 10px;
    background: #1461aa;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

    .admin-btn:hover {
    background: #0f4f8a;
}
    </style>
</header>

<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    foreach ($_POST['status'] as $app_id => $new_status) {
        $sql = "UPDATE applications 
                SET status='$new_status' 
                WHERE application_id='$app_id'";
        $conn->query($sql);
    }

    echo "<script>alert('Status updated successfully');</script>";
}
if (isset($_POST['payment_status'])) {

    foreach ($_POST['payment_status'] as $payment_id => $new_status) {
        $sql = "UPDATE payments 
                SET status='$new_status' 
                WHERE payment_id='$payment_id'";
        $conn->query($sql);
    }

    echo "<script>alert('Payment status updated successfully');</script>";
}
?>


<div class="admin-container">

<div class="admin-card">

    <h2>Admin Dashboard</h2>

    <form method="POST">

        <table class="admin-table">
            <tr>
                <th>Student ID</th>
                <th>Scholarship</th>
                <th>Status</th>
            </tr>

            <?php
            $sql = "SELECT * FROM applications";
            $result = $conn->query($sql);

            while ($row = $result->fetch_assoc()) {
            ?>
            <tr>
                <td><?php echo $row['student_id']; ?></td>
                <td><?php echo $row['scholarship_type']; ?></td>
                <td>
                    <select name="status[<?php echo $row['application_id']; ?>]">
                        <option <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
                        <option <?php if($row['status']=="Approved") echo "selected"; ?>>Approved</option>
                        <option <?php if($row['status']=="Rejected") echo "selected"; ?>>Rejected</option>
                    </select>
                </td>
            </tr>
            <?php } ?>

        </table>

        <button class="admin-btn" type="submit">Save Changes</button>

        <h2 style="margin-top:40px;">Payment Management</h2>

<form method="POST">

<table class="admin-table">
    <tr>
        <th>Student ID</th>
        <th>Amount</th>
        <th>Release Date</th>
        <th>Status</th>
    </tr>

    <?php
    $sql = "SELECT * FROM payments";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()):
    ?>

    <tr>
        <td><?php echo $row['student_id']; ?></td>
        <td>₱<?php echo $row['amount']; ?></td>
        <td><?php echo $row['payment_date']; ?></td>
        <td>
            <select name="payment_status[<?php echo $row['payment_id']; ?>]">
                <option <?php if($row['status']=="Pending") echo "selected"; ?>>
                    Pending
                </option>
                <option <?php if($row['status']=="Received") echo "selected"; ?>>
                    Received
                </option>
            </select>
        </td>
    </tr>

    <?php endwhile; ?>

</table>

<button class="admin-btn" type="submit">Save Payment Changes</button>

</form>

    </form>

</div>

</div>

</body>
</html>