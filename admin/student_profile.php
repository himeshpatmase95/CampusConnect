<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Invalid Student ID");
}

$id = intval($_GET['id']);

$result = mysqli_query(
    $conn,
    "SELECT * FROM students WHERE id = $id LIMIT 1"
);

if(!$result){
    die("Database Error: " . mysqli_error($conn));
}

if(mysqli_num_rows($result) == 0){
    die("Student not found");
}

$student = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

<title>Student Profile - CampusConnect</title>

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f4f6f9;
}

.header{
    background:#0d6efd;
    color:white;
    padding:20px;
    text-align:center;
}

.container{
    width:90%;
    max-width:800px;
    margin:30px auto;
}

.profile-card{
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 2px 10px #ccc;
}

.profile-title{
    text-align:center;
    color:#0d6efd;
    margin-bottom:25px;
}

.profile-row{
    display:flex;
    border-bottom:1px solid #eee;
    padding:14px 5px;
}

.label{
    width:35%;
    font-weight:bold;
    color:#555;
}

.value{
    width:65%;
    color:#222;
}

.status{
    color:#198754;
    font-weight:bold;
}

.ai{
    color:#6f42c1;
    font-weight:bold;
}

.ds{
    color:#198754;
    font-weight:bold;
}

.back-btn{
    display:inline-block;
    margin-top:20px;
    background:#0d6efd;
    color:white;
    padding:10px 18px;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
}

.edit-btn{
    display:inline-block;
    margin-top:20px;
    margin-left:10px;
    background:#198754;
    color:white;
    padding:10px 18px;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="header">

<h2>🎓 CampusConnect</h2>

<p>Student Profile</p>

</div>


<div class="container">

<div class="profile-card">

<h2 class="profile-title">

👨‍🎓 Student Profile

</h2>


<div class="profile-row">

<div class="label">Student ID</div>

<div class="value">

<?php echo htmlspecialchars($student['id']); ?>

</div>

</div>


<div class="profile-row">

<div class="label">ABC ID</div>

<div class="value">

<?php echo htmlspecialchars($student['student_id'] ?? '-'); ?>

</div>

</div>


<div class="profile-row">

<div class="label">Roll No</div>

<div class="value">

<?php echo htmlspecialchars($student['roll_no'] ?? '-'); ?>

</div>

</div>


<div class="profile-row">

<div class="label">Full Name</div>

<div class="value">

<?php echo htmlspecialchars($student['student_name'] ?? '-'); ?>

</div>

</div>


<div class="profile-row">

<div class="label">Email</div>

<div class="value">

<?php echo htmlspecialchars($student['email'] ?? '-'); ?>

</div>

</div>


<div class="profile-row">

<div class="label">Mobile</div>

<div class="value">

<?php echo htmlspecialchars($student['mobile'] ?? '-'); ?>

</div>

</div>


<div class="profile-row">

<div class="label">Specialization</div>

<div class="value">

<?php

$spec = $student['specialization'] ?? '-';

if(strtolower(trim($spec)) == 'ai & ml'){

    echo '<span class="ai">AI & ML</span>';

}else{

    echo '<span class="ds">'
        . htmlspecialchars($spec)
        . '</span>';

}

?>

</div>

</div>


<div class="profile-row">

<div class="label">Semester</div>

<div class="value">

<?php echo htmlspecialchars($student['semester'] ?? '-'); ?>

</div>

</div>


<div class="profile-row">

<div class="label">Division</div>

<div class="value">

<?php echo htmlspecialchars($student['division'] ?? '-'); ?>

</div>

</div>


<div class="profile-row">

<div class="label">Status</div>

<div class="value status">

<?php echo htmlspecialchars($student['status'] ?? 'Active'); ?>

</div>

</div>


<a
href="students.php"
class="back-btn"
>

⬅ Back to Students

</a>


<a
href="edit_student.php?id=<?php echo $student['id']; ?>"
class="edit-btn"
>

✏️ Edit Student

</a>


</div>

</div>

</body>

</html>