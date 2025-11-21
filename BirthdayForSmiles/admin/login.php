<?php
session_start();
include '../db.php';  // db.php is in root

$message = "";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hashed_password);

    if($stmt->num_rows > 0){
        $stmt->fetch();
        if(password_verify($password, $hashed_password)){
            $_SESSION['admin_id'] = $id;
            $_SESSION['admin_username'] = $username;
            header("Location: /BirthdayForSmiles/admin/dashboard.php");
            exit();
        } else {
            $message = "Incorrect password!";
        }
    } else {
        $message = "Username not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - BirthdayForSmiles</title>
     <link rel="stylesheet" href="../style.css">
    
</head>
<body>
    <h2>Admin Login</h2>
    <?php if($message!="") echo "<p>$message</p>"; ?>
    <form method="post" action="">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="submit" name="login" value="Login">
    </form>
</body>
</html>
