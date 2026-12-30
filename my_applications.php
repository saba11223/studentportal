<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$user_id=$_SESSION['user_id'];
$result=mysqli_query($conn,"
SELECT applications.type, applications.status, applications.applied_at, jobs.title, jobs.company
FROM applications JOIN jobs ON applications.job_id=jobs.id
WHERE applications.user_id='$user_id' AND applications.type='job'
UNION
SELECT applications.type, applications.status, applications.applied_at, internships.title, internships.company
FROM applications JOIN internships ON applications.job_id=internships.id
WHERE applications.user_id='$user_id' AND applications.type='internship'
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Applications - StudentPortal</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f6fb}
nav{background:#4c1d95;padding:15px 30px;display:flex;flex-wrap:wrap;gap:18px;align-items:center}
.logo{color:#fff;font-size:24px;font-weight:bold;margin-right:20px}
nav a{color:#fff;text-decoration:none;font-weight:bold}
h1{text-align:center;color:#4c1d95;margin:35px 0 25px}
table{width:85%;margin:auto;background:#fff;border-collapse:collapse;border-radius:12px;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.08)}
th{background:#4c1d95;color:#fff;padding:15px;text-align:left}
td{padding:15px;border-bottom:1px solid #eee}
.empty{text-align:center;color:#555}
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
<a href="logout.php">Logout</a>
</nav>

<h1>My Applications</h1>

<?php if(mysqli_num_rows($result)>0){ ?>
<table>
<tr><th>Title</th><th>Company</th><th>Type</th><th>Status</th><th>Applied On</th></tr>
<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['company']; ?></td>
<td><?php echo ucfirst($row['type']); ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo date("d M Y",strtotime($row['applied_at'])); ?></td>
</tr>
<?php } ?>
</table>
<?php }else{ ?>
<p class="empty">You have not applied for anything yet.</p>
<?php } ?>

</body>
</html>