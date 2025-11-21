<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: /BirthdayForSmiles/admin/login.php");
    exit();
}

$result = $conn->query("SELECT messages.id, users.name, users.email, messages.subject, messages.message, messages.created_at 
                        FROM messages 
                        JOIN users ON messages.user_id = users.id 
                        ORDER BY messages.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Messages - BirthdayForSmiles</title>
</head>
<body>
<h2>User Messages</h2>
<p><a href="dashboard.php">Back to Dashboard</a></p>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>User Name</th>
    <th>Email</th>
    <th>Subject</th>
    <th>Message</th>
    <th>Date</th>
</tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['subject']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>
</table>
</body>
</html>
