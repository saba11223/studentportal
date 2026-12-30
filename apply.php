<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$job_id = $_GET['id'] ?? $_GET['job_id'] ?? $_GET['internship_id'] ?? 0;
$type = $_GET['type'] ?? 'job';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $cover_letter = $_POST['cover_letter'];
    $cv_file = "";

    if (!empty($_FILES['cv']['name'])) {
        if (!file_exists('uploads')) {
            mkdir('uploads');
        }
        $cv_file = time() . "_" . basename($_FILES['cv']['name']);
        move_uploaded_file($_FILES['cv']['tmp_name'], 'uploads/' . $cv_file);
    }

    $sql = "INSERT INTO applications (user_id, job_id, type, status, full_name, phone, cover_letter, cv_file)
            VALUES ('$user_id', '$job_id', '$type', 'Pending', '$full_name', '$phone', '$cover_letter', '$cv_file')";

    if (mysqli_query($conn, $sql)) {
        $message = "Application submitted successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Apply</title>
<style>
body{font-family:Arial;background:#f3f0ff;margin:0}
nav{background:#6a1b9a;padding:15px;text-align:center}
nav a{color:white;text-decoration:none;margin:0 10px;font-weight:bold}
.box{background:white;width:450px;margin:40px auto;padding:30px;border-radius:10px;box-shadow:0 0 10px #ccc}
h2{color:#6a1b9a;text-align:center}
input,textarea{width:100%;padding:10px;margin:8px 0 15px;border:1px solid #ccc;border-radius:5px;box-sizing:border-box}
button{width:100%;background:#6a1b9a;color:white;padding:12px;border:none;border-radius:5px;font-size:16px;cursor:pointer}
.success{background:#e8f5e9;color:green;padding:10px;border-radius:5px;text-align:center}
</style>
</head>
<body>
<nav>
<a href="index.php">Home</a>
<a href="jobs.php">Jobs</a>
<a href="internships.php">Internships</a>
<a href="courses.php">Courses</a>
<a href="scholarships.php">Scholarships</a>
<a href="companies.php">Companies</a>
<a href="tips.php">Career Tips</a>
<a href="faq.php">FAQ</a>
<a href="about.php">About</a>
<a href="contact.php">Contact</a>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
</nav>

<div class="box">
<h2>Apply Now</h2>
<?php if ($message != "") { echo "<p class='success'>$message</p>"; } ?>
<form method="POST" enctype="multipart/form-data">
<label>Full Name</label>
<input type="text" name="full_name" required>

<label>Phone Number</label>
<input type="text" name="phone" required>

<label>Cover Letter / Message</label>
<textarea name="cover_letter" rows="5" required></textarea>

<label>Upload CV (PDF)</label>
<input type="file" name="cv" accept=".pdf,.doc,.docx" required>

<button type="submit">Submit Application</button>
</form>
</div>
</body>
</html>