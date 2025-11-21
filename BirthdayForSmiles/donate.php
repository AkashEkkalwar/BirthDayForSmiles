<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: user/login.php");
    exit();
}
include 'db.php';
$user_name = $_SESSION['user_name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = $_POST['amount'];
    $occasion = $_POST['occasion'];
    $message = $_POST['message'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO donations (user_id, amount, occasion, message, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("idss", $user_id, $amount, $occasion, $message);

    if($stmt->execute()){
        $success = "Thank you for your kind donation, $user_name! 🎉";
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donate - Birthday For Smiles</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
    * { box-sizing: border-box; margin:0; padding:0; }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #fff8fb, #ffe6f0);
      color: #333;
    }

    /* Navbar */
    nav {
      background: linear-gradient(90deg, #ff4da6, #ff85c1);
      padding: 14px 36px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    nav h1 { color:#fff; font-size:22px; font-weight:700; letter-spacing:0.6px; }
    nav ul { list-style:none; display:flex; gap:18px; align-items:center; }
    nav ul li a {
      color: #fff; text-decoration:none; font-weight:600;
      padding:6px 10px; border-radius:8px; transition: all .25s ease;
    }
    nav ul li a:hover { background:#fff; color:#ff4da6; transform:scale(1.03); }

    /* Page Header */
    .header {
      text-align:center;
      padding:70px 20px 40px;
      background: linear-gradient(90deg, #fff0f7, #fff);
    }
    .header h2 { color:#ff3f82; font-size:34px; animation: fadeInDown .9s ease; }
    .header p { color:#555; font-size:17px; animation: fadeInUp 1s ease; }
    @keyframes fadeInDown { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:none;} }
    @keyframes fadeInUp { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:none;} }

    /* Donation Form */
    .donation-container {
      max-width:600px;
      margin: 0 auto 60px;
      background:#fff;
      padding:40px 30px;
      border-radius:20px;
      box-shadow:0 10px 30px rgba(0,0,0,0.08);
      animation: fadeIn 1s ease;
    }
    @keyframes fadeIn { from {opacity:0; transform:translateY(15px);} to {opacity:1; transform:none;} }

    form label {
      display:block;
      margin-bottom:8px;
      font-weight:600;
      color:#555;
    }
    form input, form textarea, form select {
      width:100%;
      padding:12px;
      margin-bottom:20px;
      border-radius:10px;
      border:1px solid #ddd;
      font-family:'Poppins',sans-serif;
      transition: all .3s ease;
    }
    form input:focus, form textarea:focus, form select:focus {
      outline:none;
      border-color:#ff4da6;
      box-shadow:0 0 8px rgba(255,77,166,0.3);
    }

    button {
      width:100%;
      background:linear-gradient(90deg,#ff4da6,#ff85c1);
      color:#fff;
      border:none;
      padding:12px;
      font-size:16px;
      border-radius:10px;
      font-weight:600;
      cursor:pointer;
      transition: all .3s ease;
    }
    button:hover { background:linear-gradient(90deg,#ff3f82,#ff73b3); transform:translateY(-2px); }

    .message {
      text-align:center;
      font-weight:600;
      margin-top:10px;
      border-radius:10px;
      padding:10px;
    }
    .success { background:#e6ffe9; color:#008f3d; }
    .error { background:#ffe6e6; color:#b30000; }

    /* Info Section */
    .info-section {
      text-align:center;
      padding:40px 20px;
    }
    .info-section h3 {
      color:#ff3f82;
      font-size:26px;
      margin-bottom:10px;
    }
    .info-section p {
      max-width:700px;
      margin:auto;
      color:#555;
      line-height:1.7;
    }

    /* Footer */
    footer {
      text-align:center;
      background:linear-gradient(90deg,#ff4da6,#ff85c1);
      color:#fff;
      padding:16px 10px;
      font-size:15px;
      margin-top:30px;
    }

    @media (max-width:600px){
      nav h1 { font-size:18px; }
      .donation-container { padding:30px 20px; }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav>
    <h1>Birthday For Smiles</h1>
    <ul>
      <li><a href="user/dashboard.php">Home</a></li>
      <li><a href="donate.php">Donate</a></li>
      <li><a href="user/founders.php">Founders</a></li>
      <li><a href="user/about.php">About</a></li>
      <li><a href="user/logout.php">Logout</a></li>
    </ul>
  </nav>

  <!-- Header -->
  <section class="header">
    <h2>Make a Donation 🎁</h2>
    <p>Join us in creating smiles! Your donation helps celebrate birthdays for underprivileged children and elders.</p>
  </section>

  <!-- Donation Form -->
  <section class="donation-container">
    <?php if(isset($success)): ?>
      <div class="message success"><?php echo $success; ?></div>
    <?php elseif(isset($error)): ?>
      <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <label for="amount">Donation Amount (₹)</label>
      <input type="number" name="amount" id="amount" placeholder="Enter amount" required>

      <label for="occasion">Occasion</label>
      <select name="occasion" id="occasion" required>
        <option value="">-- Select Occasion --</option>
        <option value="Birthday">Birthday</option>
        <option value="Anniversary">Anniversary</option>
        <option value="Festival">Festival</option>
        <option value="Other">Other</option>
      </select>

      <label for="message">Message</label>
      <textarea name="message" id="message" rows="4" placeholder="Write a message for the celebration..."></textarea>

      <button type="submit">Donate Now</button>
    </form>
  </section>

  <!-- Info Section -->
  <section class="info-section">
    <h3>How Your Donation Helps 💖</h3>
    <p>
      Every rupee you contribute is transformed into pure happiness! Your support helps us organize birthday parties,
      buy gifts, cakes, and create unforgettable memories for those who need them most.
    </p>
  </section>

  <!-- Footer -->
  <footer>
    &copy; 2025 Birthday For Smiles | Designed with ❤️ to spread happiness
  </footer>

</body>
</html>
