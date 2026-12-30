<?php
include 'db.php';
$jobs = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM jobs"))['total'];
$internships = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM internships"))['total'];
$users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM users"))['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>StudentPortal - Home</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6fb;color:#222}
nav{background:#4c1d95;padding:15px 30px;display:flex;flex-wrap:wrap;gap:18px;align-items:center}
.logo{color:#fff;font-size:24px;font-weight:bold;margin-right:20px}
nav a{color:#fff;text-decoration:none;font-weight:bold}
.hero{background:linear-gradient(135deg,#4c1d95,#7c3aed);color:#fff;text-align:center;padding:70px 20px}
.hero h1{font-size:42px;margin-bottom:15px}
.hero p{font-size:18px;margin-bottom:25px}
.btn{display:inline-block;background:#fff;color:#4c1d95;padding:12px 28px;border-radius:25px;text-decoration:none;font-weight:bold;margin:5px}
.cards{display:flex;flex-wrap:wrap;gap:20px;justify-content:center;padding:40px 20px}
.card{background:#fff;width:250px;padding:30px 20px;border-radius:15px;text-align:center;box-shadow:0 4px 15px rgba(0,0,0,0.08)}
.card h2{color:#4c1d95;margin-bottom:10px}
.card p{color:#555;margin-bottom:18px}
.card a{background:#4c1d95;color:#fff;padding:10px 22px;border-radius:20px;text-decoration:none;font-weight:bold}
footer{background:#4c1d95;color:#fff;text-align:center;padding:20px}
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
<a href="login.php">Login</a>
<a href="register.php">Register</a>
</nav>

<section class="hero">
<h1>Find Your Dream Job & Internship</h1>
<p>Jobs, internships, scholarships and courses, all in one place</p>
<a class="btn" href="jobs.php">View Jobs</a>
<a class="btn" href="internships.php">View Internships</a>
</section>

<section class="cards">
<div class="card"><h2>💼 <?php echo $jobs; ?> Jobs</h2><p>Find the latest jobs and apply</p><a href="jobs.php">Jobs</a></div>
<div class="card"><h2>🎯 <?php echo $internships; ?> Internships</h2><p>The best internships for students</p><a href="internships.php">Internships</a></div>
<div class="card"><h2>👥 <?php echo $users; ?> Students</h2><p>Students already registered</p><a href="register.php">Register</a></div>
<div class="card"><h2>🎓 Scholarships</h2><p>Scholarships for your studies</p><a href="scholarships.php">Scholarships</a></div>
</section>

<footer>© 2026 StudentPortal</footer>
</body>
</html>