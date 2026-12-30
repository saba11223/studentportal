<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Courses - StudentPortal</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6fb}
nav{background:#4c1d95;padding:15px 30px;display:flex;flex-wrap:wrap;gap:18px;align-items:center}
.logo{color:#fff;font-size:24px;font-weight:bold;margin-right:20px}
nav a{color:#fff;text-decoration:none;font-weight:bold}
h1{text-align:center;color:#4c1d95;margin:35px 0 25px}
.cards{display:flex;flex-wrap:wrap;gap:20px;justify-content:center;padding:0 20px 40px}
.card{background:#fff;width:300px;padding:25px;border-radius:15px;box-shadow:0 4px 15px rgba(0,0,0,0.08)}
.card h2{color:#4c1d95;margin-bottom:10px}
.card p{color:#555;margin-bottom:8px}
</style>
</head>
<body>
<nav>
<span class="logo">🎓 StudentPortal</span>
<a href="index.php">Home</a>
<a href="jobs.php">Jobs</a>
<a href="my_applications.php">My Applications</a>
<a href="internships.php">Internships</a>
<a href="scholarships.php">Scholarships</a>
<a href="courses.php">Courses</a>
<a href="companies.php">Companies</a>
<a href="faq.php">FAQ</a>
<a href="tips.php">Career Tips</a>
<a href="about.php">About</a>
<a href="contact.php">Contact</a>
</nav>

<h1>Courses</h1>
<div class="cards">
<div class="card"><h2>🌐 Web Development</h2><p><b>Duration:</b> 3 Months</p><p><b>Level:</b> Beginner</p><p>Learn HTML, CSS, JavaScript and PHP.</p></div>
<div class="card"><h2>🐍 Python Programming</h2><p><b>Duration:</b> 2 Months</p><p><b>Level:</b> Beginner</p><p>Learn Python from zero to hero.</p></div>
<div class="card"><h2>🎨 Graphic Designing</h2><p><b>Duration:</b> 2 Months</p><p><b>Level:</b> Beginner</p><p>Learn Photoshop and Illustrator.</p></div>
<div class="card"><h2>📱 Digital Marketing</h2><p><b>Duration:</b> 1 Month</p><p><b>Level:</b> Beginner</p><p>Learn social media marketing and ads.</p></div>
<div class="card"><h2>💻 MS Office</h2><p><b>Duration:</b> 1 Month</p><p><b>Level:</b> Beginner</p><p>Learn Word, Excel and PowerPoint.</p></div>
<div class="card"><h2>🗣️ English Speaking</h2><p><b>Duration:</b> 2 Months</p><p><b>Level:</b> All levels</p><p>Improve your spoken English.</p></div>
</div>
</body>
</html>