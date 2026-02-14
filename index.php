<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, fullname, password, created_at FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['created_at'] = $user['created_at'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Wrong password!";
        }
    } else {
        $error = "User not found!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    display: flex;
    height: 100vh;
}

.container {
    display: flex;
    flex: 1;
}

.left-side {
    flex: 1;
    background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSajKZUpkARQplzHOYUdfCm_5NI7XYESSD9FQ&s') center/cover no-repeat;
}

.right-side {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #f0f2f5;
}

.form-box {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    width: 300px;
    text-align: center;
}

.form-box h2 {
    margin-bottom: 30px;
}

.input-group {
    position: relative;
    margin-bottom: 25px;
}

.input-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    outline: none;
    transition: all 0.3s;
}

.input-group input:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0,123,255,0.5);
}

.input-group label {
    position: absolute;
    top: 12px;
    left: 12px;
    color: #888;
    pointer-events: none;
    transition: 0.3s;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label {
    top: -10px;
    left: 10px;
    font-size: 12px;
    color: #007bff;
    background: #f0f2f5;
    padding: 0 5px;
}

.show-hide {
    position: absolute;
    right: 10px;
    top: 12px;
    cursor: pointer;
    color: #888;
}

button {
    width: 100%;
    padding: 12px;
    background: #007bff;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    transition: background 0.3s;
}

button:hover {
    background: #0056b3;
}

p a {
    color: #007bff;
    text-decoration: none;
}
</style>
</head>
<body>

<div class="container">
    <div class="left-side"></div>
    <div class="right-side">
        <div class="form-box">
            <h2>Login</h2>

            <?php if(isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>

            <form method="POST">
                <div class="input-group">
                    <input type="email" name="email" placeholder=" " required>
                    <label>Email</label>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder=" " id="password" required>
                    <label>Password</label>
                    <span class="show-hide" onclick="togglePassword()">👁️</span>
                </div>
                <button type="submit">Login</button>
            </form>
            <p style="margin-top:15px;">Don't have an account? <a href="signup.php">Signup here</a></p>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById('password');
    if(pass.type === 'password') {
        pass.type = 'text';
    } else {
        pass.type = 'password';
    }
}
</script>

</body>
</html>
