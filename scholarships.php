<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Scholarships - StudentPortal</title>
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

<h1>Scholarships</h1>
<div class="cards">
<div class="card"><h2>HEC Need Based Scholarship</h2><p><b>For:</b> Undergraduate students</p><p><b>Amount:</b> Full tuition fee</p><p>For students who cannot afford university fees.</p></div>
<div class="card"><h2>Ehsaas Scholarship</h2><p><b>For:</b> Undergraduate students</p><p><b>Amount:</b> Tuition fee + stipend</p><p>Government scholarship for deserving students.</p></div>
<div class="card"><h2>PEEF Scholarship</h2><p><b>For:</b> Matric and Intermediate students</p><p><b>Amount:</b> Monthly stipend</p><p>Punjab Educational Endowment Fund scholarship.</p></div>
<div class="card"><h2>Merit Scholarship</h2><p><b>For:</b> Position holders</p><p><b>Amount:</b> 50% to 100% fee off</p><p>For students with excellent marks.</p></div>
</div>
</body>
</html>