<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins 
            WHERE username='$username' 
            AND password='$password'";

    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $username;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
    
</head>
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
    margin-top: 10px;
    font-size: 14px;
}
</style>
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

<div class="login-container">

    <div class="login-card">

        <h2>Admin Login</h2>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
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