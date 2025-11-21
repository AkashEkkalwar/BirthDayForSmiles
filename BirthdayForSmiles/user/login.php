<?php
session_start();
include '../db.php';  // db.php is in root

$message = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password, name FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hashed_password, $name);

    if($stmt->num_rows > 0){
        $stmt->fetch();
        if(password_verify($password, $hashed_password)){
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;

            // Absolute path redirect
            header("Location: /BirthdayForSmiles/user/dashboard.php");
            exit();
        } else {
            $message = "Incorrect password!";
        }
    } else {
        $message = "Email not registered!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login - BirthdayForSmiles</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #fdf6f0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    h2 {
        text-align: center;
        color: #ff6f61;
    }
    form {
        background-color: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.2);
        width: 350px;
    }
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 10px;
        margin: 10px 0 20px 0;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    input[type="submit"] {
        width: 100%;
        padding: 10px;
        background-color: #ff6f61;
        border: none;
        border-radius: 5px;
        color: white;
        font-weight: bold;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background-color: #ff4f3a;
    }
    p {
        text-align: center;
    }
    a {
        color: #ff6f61;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
    .message {
        background-color: #ffe6e1;
        border-left: 5px solid #ff6f61;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 5px;
    }
</style>

</head>
<body>
    <h2>User Login</h2>
    <?php if($message!="") echo "<p>$message</p>"; ?>
    <form method="post" action="">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="submit" name="login" value="Login">
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</body>
</html>
