<?php
include "db.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $fullname, $email, $password);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Signup successful! <a href='index.php'>Login here</a></p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signup</title>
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

/* Left image side */
.left-side {
    flex: 1;
    background: url('https://cdni.iconscout.com/illustration/premium/thumb/registration-page-illustration-svg-download-png-8111289.png') center/cover no-repeat;
}

/* Form side */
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
}

.form-box h2 {
    text-align: center;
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
            <h2>Signup</h2>
            <form method="POST">
                <div class="input-group">
                    <input type="text" name="fullname" placeholder=" " required>
                    <label>Full Name</label>
                </div>
                <div class="input-group">
                    <input type="email" name="email" placeholder=" " required>
                    <label>Email</label>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder=" " id="password" required>
                    <label>Password</label>
                    <span class="show-hide" onclick="togglePassword()">👁️</span>
                </div>
                <button type="submit">Signup</button>
            </form>
            <p style="text-align:center; margin-top:15px;">Already have an account? <a href="index.php">Login here</a></p>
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
