<?php
session_start();

// Protect page: only logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.dashboard-container {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    text-align: center;
    width: 350px;
}

h1 {
    color: #333;
    margin-bottom: 10px;
}

p {
    color: #555;
    margin-bottom: 30px;
    font-size: 14px;
}

a.logout-btn {
    display: inline-block;
    text-decoration: none;
    background: #007bff;
    color: #fff;
    padding: 12px 25px;
    border-radius: 8px;
    transition: background 0.3s;
}

a.logout-btn:hover {
    background: #0056b3;
}
</style>
</head>
<body>

<div class="dashboard-container">
    <h1>Welcome, <?php echo $_SESSION['fullname']; ?>!</h1>
    <p>Account created at: <?php echo $_SESSION['created_at']; ?></p>
    <a class="logout-btn" href="logout.php">Logout</a>
</div>

</body>
</html>
