<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: /BirthdayForSmiles/admin/login.php");
    exit();
}

$message = "";

// Upload image
if(isset($_POST['upload'])){
    $file = $_FILES['image'];
    $filename = $file['name'];
    $tmpname = $file['tmp_name'];
    $destination = '../gallery/' . $filename;

    if(move_uploaded_file($tmpname, $destination)){
        $stmt = $conn->prepare("INSERT INTO gallery (image) VALUES (?)");
        $stmt->bind_param("s", $filename);
        $stmt->execute();
        $message = "Image uploaded successfully!";
    } else {
        $message = "Failed to upload image.";
    }
}

// Fetch gallery images
$result = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gallery Management - BirthdayForSmiles</title>
</head>
<body>
<h2>Gallery Management</h2>
<p><a href="dashboard.php">Back to Dashboard</a></p>

<?php if($message!="") echo "<p>$message</p>"; ?>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <input type="submit" name="upload" value="Upload Image">
</form>

<h3>Gallery Images</h3>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Action</th>
</tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><img src="../gallery/<?php echo $row['image']; ?>" width="100"></td>
    <td><a href="delete_image.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
</tr>
<?php } ?>
</table>
</body>
</html>
