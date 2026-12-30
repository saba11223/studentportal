<?php
session_start();
include 'db.php';
$search="";
if(isset($_GET['search'])){ $search=$_GET['search']; }
$result=mysqli_query($conn,"SELECT * FROM internships WHERE title LIKE '%$search%' OR company LIKE '%$search%'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Internships - StudentPortal</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6fb}
nav{background:#4c1d95;padding:15px 30px;display:flex;flex-wrap:wrap;gap:18px;align-items:center}
.logo{color:#fff;font-size:24px;font-weight:bold;margin-right:20px}
nav a{color:#fff;text-decoration:none;font-weight:bold}
h1{text-align:center;color:#4c1d95;margin:35px 0 20px}
.search{text-align:center;margin-bottom:25px}
.search input{width:320px;padding:12px;border:1px solid #ccc;border-radius:25px}
.search button{padding:12px 25px;background:#4c1d95;color:#fff;border:none;border-radius:25px;font-weight:bold;cursor:pointer}
.cards{display:flex;flex-wrap:wrap;gap:20px;justify-content:center;padding:0 20px 40px}
.card{background:#fff;width:300px;padding:25px;border-radius:15px;box-shadow:0 4px 15px rgba(0,0,0,0.08)}
.card h2{color:#4c1d95;margin-bottom:10px}
.card p{color:#555;margin-bottom:8px}
.apply{display:inline-block;margin-top:12px;background:#4c1d95;color:#fff;padding:10px 25px;border-radius:20px;text-decoration:none;font-weight:bold}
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
<a href="login.php">Login</a>
<a href="register.php">Register</a>
</nav>

<h1>Available Internships</h1>
<form class="search" method="get">
<input type="text" name="search" placeholder="Search internship or company">
<button>Search</button>
</form>

<div class="cards">
<?php while($row=mysqli_fetch_assoc($result)){ ?>
<div class="card">
<h2><?php echo $row['title']; ?></h2>
<p><b>Company:</b> <?php echo $row['company']; ?></p>
<p><b>Location:</b> <?php echo $row['location']; ?></p>
<p><b>Stipend:</b> <?php echo $row['stipend']; ?></p>
<p><?php echo $row['description']; ?></p>
<a class="apply" href="apply.php?id=<?php echo $row['id']; ?>&type=internship">Apply Now</a>
</div>
<?php } ?>
</div>
</body>
</html>