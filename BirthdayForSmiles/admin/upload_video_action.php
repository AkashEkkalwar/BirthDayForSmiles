<?php
include("../db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];

    // Upload directory
    $target_dir = "../uploads/videos/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Get file details
    $video_name = basename($_FILES["video"]["name"]);
    $target_file = $target_dir . $video_name;

    // Move uploaded file
    if (move_uploaded_file($_FILES["video"]["tmp_name"], $target_file)) {
        // Insert into database (optional: create 'birthday_videos' table)
        $stmt = $conn->prepare("INSERT INTO birthday_videos (user_id, video_path, uploaded_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $user_id, $video_name);
        $stmt->execute();

        // 🎉 Success message
        echo "
        <html>
        <head>
            <title>Wish Sent | BirthdayForSmiles</title>
            <style>
                body {
                    background: linear-gradient(135deg, #ffb6c1, #ffe4e1);
                    font-family: 'Poppins', sans-serif;
                    text-align: center;
                    color: #333;
                    margin-top: 100px;
                }
                h1 {
                    color: #d63384;
                    font-size: 2.5em;
                }
                p {
                    font-size: 1.2em;
                }
                a {
                    display: inline-block;
                    margin-top: 30px;
                    text-decoration: none;
                    background: #ff4da6;
                    color: white;
                    padding: 12px 24px;
                    border-radius: 30px;
                    transition: 0.3s;
                }
                a:hover {
                    background: #ff85a1;
                    transform: scale(1.05);
                }

                /* Confetti */
                .confetti {
                    position: absolute;
                    width: 10px;
                    height: 10px;
                    background-color: #ff85a1;
                    top: -10px;
                    animation: fall 3s infinite ease-in;
                }
                @keyframes fall {
                    0% { transform: translateY(0) rotate(0); }
                    100% { transform: translateY(100vh) rotate(720deg); }
                }
            </style>
        </head>
        <body>
            <h1>🎉 Wish Sent Successfully!</h1>
            <p>The birthday video has been uploaded and shared with the user.</p>
            <a href='dashboard.php'>⬅ Back to Dashboard</a>

            <script>
                for(let i=0;i<50;i++){
                    let conf = document.createElement('div');
                    conf.className='confetti';
                    conf.style.left = Math.random()*100 + 'vw';
                    conf.style.backgroundColor = 'hsl(' + Math.random()*360 + ',100%,70%)';
                    conf.style.animationDelay = Math.random()*3 + 's';
                    document.body.appendChild(conf);
                }
            </script>
        </body>
        </html>
        ";
    } else {
        echo "<h2 style='color:red;text-align:center;margin-top:50px;'>❌ Error uploading the video. Please try again.</h2>";
    }
}
?>
