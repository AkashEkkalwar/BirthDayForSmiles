<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: /BirthdayForSmiles/user/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch videos for this user
$videos = $conn->query("SELECT * FROM birthday_videos WHERE user_id=$user_id ORDER BY uploaded_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Birthday Videos</title>
     <link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Your Birthday Celebration Videos</h2>
<p><a href="dashboard.php">Back to Dashboard</a></p>

<?php if($videos->num_rows == 0) { ?>
<p>No videos uploaded yet.</p>
<?php } else { ?>
<?php while($row = $videos->fetch_assoc()){ ?>
<div>
    <p>Uploaded on: <?php echo $row['uploaded_at']; ?></p>
    <video width="400" controls>
        <source src="../videos/<?php echo $row['video']; ?>" type="video/mp4">
        Your browser does not support HTML video.
    </video>
</div>
<hr>
<?php } ?>
<?php } ?>
</body>
</html>
