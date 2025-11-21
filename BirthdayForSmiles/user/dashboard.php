<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
include '../db.php';
$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Birthday For Smiles - User Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
    * { box-sizing: border-box; margin:0; padding:0; }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #fff8fb, #ffe6f0);
      color: #333;
      overflow-x: hidden;
    }

    /* Sticky Navbar */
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

    /* Floating balloons (decor) */
    .balloon {
      position: absolute;
      bottom: -140px;
      width: 44px; height: 60px; border-radius:50%;
      animation: float 9s linear infinite;
      opacity: 0.85;
      z-index: 0;
    }
    .balloon::after {
      content: ''; position: absolute; bottom:-12px; left:50%;
      width:2px; height:18px; background:#555; transform:translateX(-50%);
    }
    @keyframes float {
      0% { transform: translateY(0) rotate(0deg); opacity:1 }
      100% { transform: translateY(-120vh) rotate(20deg); opacity:0 }
    }

    /* Welcome Banner */
    .welcome-banner {
      text-align:center;
      padding:72px 20px;
      background: linear-gradient(90deg, #fff0f7, #fff);
      position:relative;
      z-index:1;
      margin-bottom:18px;
    }
    .welcome-banner h2 { font-size:34px; color:#ff3f82; margin-bottom:8px; animation: fadeInDown .9s ease; }
    .welcome-banner p { color:#555; font-size:17px; animation: fadeInUp 1.1s ease; }

    @keyframes fadeInDown { from {opacity:0; transform:translateY(-20px)} to {opacity:1; transform:none} }
    @keyframes fadeInUp   { from {opacity:0; transform:translateY(20px)}  to {opacity:1; transform:none} }

    /* How It Works (image + text) */
    .how-it-works {
      display:flex; gap:36px; align-items:center; justify-content:center;
      padding:56px 6%; background:transparent; z-index:1;
      flex-wrap:wrap;
    }
    .how-it-works .how-img {
      flex:0 1 460px; max-width:460px; width:100%;
      border-radius:16px; box-shadow:0 10px 30px rgba(0,0,0,0.08);
      overflow:hidden;
      animation: popIn .9s ease;
    }
    .how-it-works .how-img img { width:100%; display:block; object-fit:cover; height:320px; }
    .how-it-works .how-text { flex:0 1 480px; max-width:520px; width:100%; animation: fadeIn .9s ease; }
    .how-it-works h3 { color:#ff3f82; font-size:26px; margin-bottom:12px; }
    .how-it-works p { color:#444; line-height:1.7; font-size:16.5px; }
    .tagline { margin-top:14px; color:#a12f8a; font-weight:600; font-style:italic; }

    @keyframes popIn { from {transform:scale(.96); opacity:0} to {transform:none; opacity:1} }
    @keyframes fadeIn { from {opacity:0; transform:translateY(12px)} to {opacity:1; transform:none} }

    /* Celebration History */
    .history {
      text-align:center; padding:56px 8%; background:#fff; border-top:1px solid rgba(0,0,0,0.02);
    }
    .history h3 { color:#ff3f82; font-size:26px; margin-bottom:12px; }
    .history p { max-width:900px; margin:12px auto 0; color:#555; line-height:1.75; font-size:16.8px; }

    /* Founders */
    .founders { padding:56px 6%; background:transparent; }
    .founders h3 { text-align:center; color:#9c27b0; font-size:26px; margin-bottom:18px; }
    .founder-list { display:flex; gap:22px; justify-content:center; flex-wrap:wrap; }
    .founder {
      background:#fff4fb; border-radius:14px; padding:16px; width:230px; text-align:center;
      box-shadow:0 8px 24px rgba(0,0,0,0.06);
      transition:transform .25s ease, box-shadow .25s ease;
    }
    .founder:hover { transform:translateY(-6px); box-shadow:0 14px 40px rgba(0,0,0,0.09); }
    .founder img { width:100%; height:190px; object-fit:cover; border-radius:10px; margin-bottom:10px; }
    .founder h4 { color:#9c27b0; margin-bottom:6px; }
    .founder p { color:#555; font-size:14px; }

    /* About + Address */
    .about { background:#fff9fc; padding:56px 8%; text-align:center; }
    .about h3 { color:#ff3f82; font-size:26px; margin-bottom:14px; }
    .about p { max-width:900px; margin:10px auto; color:#444; line-height:1.75; font-size:16.6px; }
    .address { margin-top:18px; color:#555; font-size:15.6px; line-height:1.7; }

    /* Photo gallery */
    .gallery { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:18px; padding:38px 6%; background:transparent; }
    .gallery img { width:100%; height:200px; object-fit:cover; border-radius:12px; box-shadow:0 12px 28px rgba(0,0,0,0.06); transition:transform .25s ease; }
    .gallery img:hover { transform:scale(1.04); }

    /* Footer */
    footer { text-align:center; background:linear-gradient(90deg,#ff4da6,#ff85c1); color:#fff; padding:16px 10px; margin-top:22px; font-size:15px; }

    /* Responsive */
    @media (max-width:880px){
      .how-it-works { padding:40px 6%; gap:20px; }
      .how-it-works .how-img, .how-it-works .how-text { max-width:100%; width:100%; }
      .how-it-works .how-img img { height:240px; }
      .founder { width:45%; }
    }
    @media (max-width:520px){
      nav { padding:12px 16px; }
      nav h1 { font-size:18px; }
      .founder { width:100%; }
      .gallery img { height:160px; }
    }
  </style>
</head>
<body>

  <!-- Balloons decor -->
  <div class="balloon" style="left:6%; background:#ffb6d9; animation-delay:0s;"></div>
  <div class="balloon" style="left:24%; background:#ffc9e8; animation-delay:2s;"></div>
  <div class="balloon" style="left:44%; background:#ff9ad6; animation-delay:1s;"></div>
  <div class="balloon" style="left:64%; background:#ffd0ea; animation-delay:3s;"></div>
  <div class="balloon" style="left:84%; background:#ff80bf; animation-delay:4s;"></div>

  <!-- NAV -->
  <nav>
    <h1>Birthday For Smiles🎂🎊</h1>
    <ul>
      <li><a href="dashboard.php">Home</a></li>
      <li><a href="../donate.php">Donate</a></li>
      <li><a href="#founders">Founders</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

  <!-- Welcome -->
  <div class="welcome-banner">
    <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> 🎂</h2>
    <p>Thanks for being with us — let's spread smiles and celebrate meaningful birthdays together.</p>
  </div>

  <!-- How It Works -->
  <section class="how-it-works" aria-label="How it works">
    <div class="how-img">
      <!-- image must be at: C:\xampp\htdocs\BirthdayForSmiles\images\howitworks.jpg -->
      <img src="../admin/images/bdy4.jpg" alt="Volunteers celebrating with children">
    </div>
    <div class="how-text">
      <h3>How Birthday For Smiles Works 🎁</h3>
      <p>
        We connect kind donors with children and elders who seldom experience birthday joy.
        Donors contribute via the platform — then our volunteers organize the event (cake, gifts, decorations, and a small party).
        We document the celebration and share memories (photos/videos) with donors so they can see the impact.
      </p>
      <p class="tagline">✨ “Every Smile Deserves a Celebration!” ✨</p>
    </div>
  </section>

  <!-- Celebration History -->
  <section class="history" aria-label="Celebration history">
    <h3>Our Celebration History 🎉</h3>
    <p>
      Since our start, we have celebrated multiple birthdays across care homes, orphanages, and community centers —
      creating moments of joy, togetherness and long-lasting memories. Volunteers, donors and local partners work together
      to craft each event with love and respect.
    </p>
  </section>

  <!-- Founders -->
  <section id="founders" class="founders" aria-label="Founders">
    <h3>Meet Our Founders 👩‍💼👨‍💼</h3>
    <div class="founder-list">
      <div class="founder">
        <img src="../admin/images/zoro.jpg" alt="Akash">
        <h4>Zoro</h4>
        <p>Founder & Visionary — leads community outreach and platform strategy.</p>
      </div>
      <div class="founder">
        <img src="../admin/images/Luffy.jpeg" alt="Sneha Rao">
        <h4>Luffy</h4>
        <p>Co-Founder & Event Manager — coordinates celebrations and volunteer teams.</p>
      </div>
      <div class="founder">
        <img src="../admin/images/sanji.jpg" alt="Rohit Kumar">
        <h4>Sanji</h4>
        <p>Operations Lead — handles logistics and partner coordination.</p>
      </div>
    </div>
  </section>

  <!-- About + Address -->
  <section id="about" class="about" aria-label="About and address">
    <h3>About Birthday For Smiles 💫</h3>
    <p>
      Birthday For Smiles is a community-driven non-profit-style initiative focused on bringing the warmth of celebration
      to underprivileged kids and elders. We believe small acts of kindness can create big memories — one birthday at a time.
      Donations are handled transparently and our events prioritize dignity, safety and joy.
    </p>
    <div class="address">
      <p><strong>📍 Address:</strong> Hyderabad, Telangana, India</p>
      <p><strong>📞 Contact:</strong> +91 98765 43210</p>
      <p><strong>✉️ Email:</strong> support@birthdayforsmiles.org</p>
    </div>
  </section>

  <!-- Photo gallery -->
  <section class="gallery" aria-label="Gallery">
    <img src="../admin/images/alludu.jpg" alt="Celebration 1">
    <img src="../admin/images/bdy2.jpeg" alt="Celebration 2">
    <img src="../admin/images/bdy.jpeg" alt="Celebration 3">
    <img src="../admin/images/bdy3.jpeg" alt="Celebration 4">
  </section>

  <!-- Footer -->
  <footer>
    &copy; 2025 Birthday For Smiles | Made with ❤️ to spread happiness
  </footer>

</body>
</html>
