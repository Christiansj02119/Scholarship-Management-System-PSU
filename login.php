<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Scholarship Management System for Partido State University</h1>
    <style>

.login-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 75vh;
}

.login-card {
    background: white;
    padding: 30px;
    width: 350px;
    border-radius: 10px;
    box-shadow: 0 0 10px gray;
    text-align: center;
}

.login-card h2 {
    margin-bottom: 20px;
    color: #1461aa;
}

.login-card input {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.login-card button {
    width: 100%;
    margin-top: 15px;
    padding: 10px;
    background: #1461aa;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.login-card button:hover {
    background: #0f4f8a;
}

.login-error {
    color: red;
    font-size: 14px;
    margin-top: 10px;
}

.login-success {
    color: green;
    font-size: 14px;
    margin-top: 10px;
}
    </style>
</header>

<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students 
            WHERE student_id='$student_id' 
            AND password='$password'";

    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['student_id'] = $student_id;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Student ID or Password";
    }
}
?>

<div class="login-container">

    <div class="login-card">
        <h2>Student Login</h2>

        <form method="POST">
            <input type="text" name="student_id" placeholder="Student ID" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Login</button>
        </form>

        <?php if ($error != ""): ?>
            <div class="login-error"><?php echo $error; ?></div>
        <?php endif; ?>

    </div>

</div>

</body>
</html>