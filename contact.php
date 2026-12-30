<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact - StudentPortal</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6fb}
nav{background:#4c1d95;padding:15px 30px;display:flex;flex-wrap:wrap;gap:18px;align-items:center}
.logo{color:#fff;font-size:24px;font-weight:bold;margin-right:20px}
nav a{color:#fff;text-decoration:none;font-weight:bold}
h1{text-align:center;color:#4c1d95;margin:35px 0 25px}
.box{background:#fff;width:450px;max-width:92%;margin:0 auto 40px;padding:35px;border-radius:15px;box-shadow:0 4px 15px rgba(0,0,0,0.08)}
input,textarea{width:100%;padding:12px;margin-bottom:15px;border:1px solid #ccc;border-radius:8px;font-family:Arial,sans-serif}
button{width:100%;padding:12px;background:#4c1d95;color:#fff;border:none;border-radius:8px;font-weight:bold;cursor:pointer}
.info{text-align:center;color:#555;margin-bottom:20px}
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

<h1>Contact Us</h1>
<div class="box">
<p class="info">📧 info@studentportal.com<br>📍 Rawalpindi, Pakistan</p>
<form onsubmit="alert('Thank you! Your message has been sent.'); return false;">
<input type="text" placeholder="Your Name" required>
<input type="email" placeholder="Your Email" required>
<textarea rows="5" placeholder="Your Message" required></textarea>
<button>Send Message</button>
</form>
</div>
</body>
</html>