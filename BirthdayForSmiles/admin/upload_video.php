<?php
include("../db.php");

// Fetch users for dropdown (change 'name' to match your table)
$result = mysqli_query($conn, "SELECT id, name FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upload Birthday Video | BirthdayForSmiles</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #eaf6ff, #f8e6ff);
       
        background-size: cover;
        background-repeat: no-repeat;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        color: #333;
    }

    .upload-container {
        background: rgba(255, 255, 255, 0.9);
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        max-width: 600px;
        width: 90%;
        text-align: center;
        animation: fadeIn 1s ease-in-out;
    }

    h1 {
        color: #d63384;
        margin-bottom: 15px;
        font-size: 28px;
    }

    .back-btn {
        display: inline-block;
        margin-bottom: 20px;
        text-decoration: none;
        color: white;
        background: linear-gradient(45deg, #ff4da6, #ff85a1);
        padding: 8px 16px;
        border-radius: 30px;
        font-weight: 500;
        transition: 0.3s;
    }

    .back-btn:hover {
        background: linear-gradient(45deg, #ff85a1, #ff4da6);
        transform: scale(1.05);
    }

    select, input[type="file"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 15px;
        outline: none;
        transition: 0.3s;
    }

    select:focus, input[type="file"]:focus {
        border-color: #ff4da6;
        box-shadow: 0 0 8px rgba(255, 77, 166, 0.3);
    }

    button {
        background: linear-gradient(45deg, #ff4da6, #ff85a1);
        border: none;
        color: white;
        font-size: 16px;
        padding: 12px 25px;
        border-radius: 30px;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: linear-gradient(45deg, #ff85a1, #ff4da6);
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(255, 77, 166, 0.3);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>

<div class="upload-container">
    <h1>🎬 Upload Birthday Celebration Video</h1>
    <a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

    <form action="upload_video_action.php" method="POST" enctype="multipart/form-data">
        <label for="user">Select User:</label>
        <select name="user_id" id="user" required>
            <option value="">--Select User--</option>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo htmlspecialchars($row['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="file" name="video" accept="video/*" required>

        <button type="submit">Upload Video</button>
    </form>
</div>

</body>
</html>
