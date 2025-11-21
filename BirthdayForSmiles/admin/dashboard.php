<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: /BirthdayForSmiles/admin/login.php");
    exit();
}

include '../db.php';

// Fetch all donations
$donations = $conn->query("
    SELECT donations.id, users.name, users.email, donations.amount, donations.occasion, donations.message, donations.image, donations.created_at
    FROM donations
    JOIN users ON donations.user_id = users.id
    ORDER BY donations.id DESC
");

// Get total counts
$total_donations = $conn->query("SELECT COUNT(*) AS total FROM donations")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | BirthdayForSmiles</title>
    <style>
        :root {
            --soft-pink: #ffd6e0;
            --peach: #ffb6b9;
            --lavender: #c9b6e4;
            --cream: #fff5e4;
            --gold: #ffcf81;
            --text-dark: #4a4a4a;
        }

        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            color: var(--text-dark);
            background: linear-gradient(120deg, var(--soft-pink), var(--cream), var(--lavender));
            background-attachment: fixed;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: url('images/bdy3.jpeg');
            background-size: contain;
            background-repeat: no-repeat;
             background-position: center;
            opacity: 0.15;
            z-index: 0;
        }

        header {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(12px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            border-bottom: 2px solid var(--gold);
            position: relative;
            z-index: 1;
        }

        header h1 {
            font-size: 2em;
            color: #b5179e;
            text-align: center;
            flex: 1;
        }

        nav {
            flex: 1;
            text-align: right;
        }

        nav a {
            color: var(--text-dark);
            text-decoration: none;
            margin-left: 20px;
            font-weight: 600;
            transition: 0.3s;
        }

        nav a:hover {
            color: #d95f76;
        }

        .hero {
            text-align: center;
            padding: 50px;
            position: relative;
            z-index: 1;
        }

        .hero h2 {
            color: #5a189a;
            font-size: 2em;
            margin-bottom: 10px;
        }

        .hero p {
            color: #6d597a;
            font-size: 1.1em;
            width: 60%;
            margin: 10px auto;
        }

        .cards {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            padding: 20px;
            position: relative;
            z-index: 1;
        }

        .card {
            background: rgba(255,255,255,0.8);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            width: 250px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: 2px solid var(--gold);
        }

        .card h3 {
            margin: 0;
            color: #b5179e;
        }

        .card p {
            font-size: 1.4em;
            margin-top: 10px;
            color: #4a4a4a;
        }

        .table-container {
            width: 90%;
            margin: 40px auto;
            background: rgba(255,255,255,0.8);
            border-radius: 10px;
            padding: 20px;
            border: 2px solid var(--gold);
            overflow-x: auto;
            z-index: 1;
            position: relative;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #4a4a4a;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e4c1f9;
        }

        th {
            background: var(--lavender);
        }

        tr:hover {
            background: rgba(255, 182, 185, 0.2);
        }

        /* About section */
        .about {
            width: 85%;
            margin: 60px auto;
            background: rgba(255,255,255,0.85);
            padding: 40px;
            border-radius: 15px;
            border: 2px solid var(--gold);
            line-height: 1.8;
            color: #4a4a4a;
        }

        .about h2 {
            text-align: center;
            color: #b5179e;
            margin-bottom: 20px;
        }

        .about p {
            text-align: justify;
            margin-bottom: 15px;
        }

       .about-images {
    position: relative;
    width: 100%;
    margin-top: 40px;
    min-height: 400px;
}

.about-images img {
    position: absolute;
    width: 240px;
    height: 180px;
    object-fit: cover;
    border-radius: 12px;
    border: 3px solid #ffd6e0;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

/* Slightly random placements */
.about-images img:nth-child(1) {
    top: 0;
    left: 10%;
    transform: rotate(-5deg);
}
.about-images img:nth-child(2) {
    top: 40px;
    left: 50%;
    transform: rotate(8deg);
}
.about-images img:nth-child(3) {
    top: 160px;
    left: 25%;
    transform: rotate(-10deg);
}
.about-images img:nth-child(4) {
    top: 200px;
    left: 65%;
    transform: rotate(6deg);
}

/* Hover effect - lift photo */
.about-images img:hover {
    transform: scale(1.08) rotate(0deg);
    box-shadow: 0 12px 25px rgba(0,0,0,0.25);
    z-index: 10;
}


        footer {
            text-align: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.6);
            color: #5a189a;
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>

    <header>
        <h1>🎂 BirthdayForSmiles 🎈</h1>
        <nav>
            <a href="dashboard.php">Home</a>
            <a href="#donations">Donations</a>
            <a href="about.php#founders">Founders</a>
            <a href="#about">About</a>
            <a href="upload_video.php">Send Wishes</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <section class="hero">
        <h2>Welcome, <?php echo $_SESSION['admin_username']; ?> 🎈</h2>
        <p>Manage donations, celebrate birthdays, and make every smile brighter with your heartfelt wishes. 💖</p>
    </section>

    <div class="cards">
        <div class="card">
            <h3>Total Donations</h3>
            <p><?php echo $total_donations; ?></p>
        </div>
        <div class="card">
            <h3>Total Users</h3>
            <p><?php echo $total_users; ?></p>
        </div>
        <div class="card">
            <h3>Active Birthdays</h3>
            <p>5</p>
        </div>
    </div>

    <div id="donations" class="table-container">
        <h2 style="text-align:center;color:#b5179e;">Recent Donations</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Email</th>
                <th>Amount</th>
                <th>Occasion</th>
                <th>Message</th>
                <th>Image</th>
                <th>Dete</th>
                <th>Action</th>
            </tr>
            <?php while($row = $donations->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['email']; ?></td>
                <td>₹<?= $row['amount']; ?></td>
                <td><?= $row['occasion']; ?></td>
                <td><?= $row['message']; ?></td>
                <td>
                    <?php if(!empty($row['image'])): ?>
                        <img src="../uploads/<?= $row['image']; ?>" alt="Donation Image" width="80" style="border-radius:8px;">
                    <?php endif; ?>
                </td>
               <td><?= $row['created_at']; ?></td>
<td>
    <a href="delete_donation.php?id=<?= $row['id']; ?>" 
       onclick="return confirm('Are you sure you want to delete this donation?');"
       style="background:#e63946;color:white;padding:6px 12px;border-radius:6px;text-decoration:none;font-weight:500;">
       🗑 Delete
    </a>
</td>

            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <section id="founders" style="padding: 80px 20px; background: linear-gradient(135deg, #fef9ef, #fff1f3); text-align: center;">
  <h2 style="font-size: 2.5em; color: #ff4da6; margin-bottom: 40px;">🌟 Founders of BirthdayForSmiles</h2>
  
  <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 40px;">
    <!-- Founder 1 -->
    <div style="background: white; width: 280px; padding: 20px; border-radius: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: 0.3s;">
      <img src="images/sanji.jpg" alt="Founder 1" style="width: 100%; height: 250px; object-fit: cover; border-radius: 15px;">
      <h3 style="margin-top: 15px; color: #333;">Sanji</h3>
      <p style="color: #666;">Visionary behind spreading happiness through birthdays. Passionate about helping underprivileged kids celebrate special moments.</p>
    </div>

    <!-- Founder 2 -->
    <div style="background: white; width: 280px; padding: 20px; border-radius: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: 0.3s;">
      <img src="images/Luffy.jpeg" alt="Founder 2" style="width: 100%; height: 250px; object-fit: cover; border-radius: 15px;">
      <h3 style="margin-top: 15px; color: #333;">Luffy</h3>
      <p style="color: #666;">Co-founder and creative mind behind BirthdayForSmiles. Dedicated to designing joyful and impactful events.</p>
    </div>

    <!-- Founder 3 -->
    <div style="background: white; width: 280px; padding: 20px; border-radius: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: 0.3s;">
      <img src="images/zoro.jpg" alt="Founder 3" style="width: 100%; height: 250px; object-fit: cover; border-radius: 15px;">
      <h3 style="margin-top: 15px; color: #333;">Zoro</h3>
      <p style="color: #666;">Handles coordination and donation drives. Ensures every contribution turns into a smile for someone in need.</p>
    </div>
  </div>
</section>


    <div id="about" class="about">
        <h2>About BirthdayForSmiles 🎉</h2>
        <p>BirthdayForSmiles was born with one simple dream — to make every child feel loved, seen, and celebrated on their special day. In a world where many children grow up without even a simple cake or gift, our mission is to bring hope and happiness through small acts of kindness.</p>
       
      
        <p>Our vision is simple yet powerful: <strong>“Every child deserves a smile on their birthday.”</strong></p>
        <div class="about-images">
    <img src="images/bdy.jpeg" alt="Smiling child 1">
    <img src="images/bdy2.jpeg" alt="Smiling child 2">
    <img src="images/bdy3.jpeg" alt="Smiling child 3">
    <img src="images/download.jpeg" alt="Smiling child 4">
</div>

    </div>

    <footer>
        🎉 © 2025 BirthdayForSmiles | Made with 💖 by Admin 🎈
    </footer>

</body>
</html>
