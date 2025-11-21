<?php
session_start();
include '../db.php';
$message = "";

if(isset($_POST['send'])){
    $user_id = $_SESSION['user_id'];
    $subject = $_POST['subject'];
    $body = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO messages (user_id, subject, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $subject, $body);
    if($stmt->execute()){
        $message = "✅ Message sent successfully!";
    } else {
        $message = "❌ Failed to send message.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Contact Admin - BirthdayForSmiles</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="container">
    <h2>💌 Contact Admin</h2>
    <?php if($message!="") echo "<p>$message</p>"; ?>
    <form method="post">
      <input type="text" name="subject" placeholder="Subject" required><br>
      <textarea name="message" placeholder="Your Message" rows="4" required></textarea><br>
      <input type="submit" name="send" value="Send Message">
    </form>
    <p><a href="dashboard.php">⬅ Back to Dashboard</a></p>
  </div>
  <footer>© 2025 BirthdayForSmiles</footer>
</body>
</html>
