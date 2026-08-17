<?php

session_start();
include("../config/config.php");

/* ==============================
   CHECK LOGIN
============================== */

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = intval($_SESSION['id']);


/* ==============================
   GET LOGGED-IN USER
============================== */

$userQuery = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE id='$user_id'
    LIMIT 1
");

if(!$userQuery){
    die("Database Error: ".mysqli_error($conn));
}

$user = mysqli_fetch_assoc($userQuery);

if(!$user){
    die("User record not found.");
}

$userName  = $user['full_name'] ?? 'Student';
$userEmail = $user['email'] ?? '';


/* ==============================
   GET STUDENT RECORD
============================== */

$studentNameSafe = mysqli_real_escape_string(
    $conn,
    $userName
);

$studentQuery = mysqli_query($conn,"
    SELECT *
    FROM students
    WHERE student_name='$studentNameSafe'
    LIMIT 1
");

if(!$studentQuery){
    die("Database Error: ".mysqli_error($conn));
}

$student = mysqli_fetch_assoc($studentQuery);

if(!$student){
    die("
        <div style='font-family:Arial;padding:40px;text-align:center'>
            <h2>Student record not found.</h2>
            <p>Login user exists, but corresponding student record was not found.</p>
        </div>
    ");
}


/* ==============================
   STUDENT INFORMATION
============================== */

$studentName    = $student['student_name'] ?? $userName;
$rollNo         = $student['roll_no'] ?? '-';
$email          = $userEmail;
$specialization = $student['specialization'] ?? '-';
$semester       = $student['semester'] ?? '-';
$mobile         = $student['mobile'] ?? '-';
$studentId      = $student['student_id'] ?? '-';
$status         = $student['status'] ?? 'Active';


/* ==============================
   ATTENDANCE
============================== */

$present = 0;
$totalAttendance = 0;
$attendancePercentage = 0;

$tableCheck = mysqli_query(
    $conn,
    "SHOW TABLES LIKE 'attendance'"
);

if($tableCheck && mysqli_num_rows($tableCheck) > 0){

    $rollNoSafe = mysqli_real_escape_string(
        $conn,
        $rollNo
    );

    $attendanceQuery = mysqli_query($conn,"
        SELECT
            COUNT(*) AS total,
            SUM(
                CASE
                    WHEN status='Present'
                    THEN 1
                    ELSE 0
                END
            ) AS present
        FROM attendance
        WHERE roll_no='$rollNoSafe'
    ");

    if($attendanceQuery){

        $attendanceData =
            mysqli_fetch_assoc($attendanceQuery);

        $totalAttendance =
            intval($attendanceData['total'] ?? 0);

        $present =
            intval($attendanceData['present'] ?? 0);

        if($totalAttendance > 0){

            $attendancePercentage =
                round(
                    ($present / $totalAttendance) * 100
                );
        }
    }
}


/* ==============================
   ASSIGNMENT COUNT
============================== */

$assignmentCount = 0;

$tableCheck = mysqli_query(
    $conn,
    "SHOW TABLES LIKE 'assignments'"
);

if($tableCheck && mysqli_num_rows($tableCheck) > 0){

    $assignmentQuery = mysqli_query($conn,"
        SELECT COUNT(*) AS total
        FROM assignments
    ");

    if($assignmentQuery){

        $assignmentData =
            mysqli_fetch_assoc($assignmentQuery);

        $assignmentCount =
            intval($assignmentData['total'] ?? 0);
    }
}


/* ==============================
   NOTICE COUNT
============================== */

$noticeCount = 0;

$tableCheck = mysqli_query(
    $conn,
    "SHOW TABLES LIKE 'notices'"
);

if($tableCheck && mysqli_num_rows($tableCheck) > 0){

    $noticeQuery = mysqli_query($conn,"
        SELECT COUNT(*) AS total
        FROM notices
    ");

    if($noticeQuery){

        $noticeData =
            mysqli_fetch_assoc($noticeQuery);

        $noticeCount =
            intval($noticeData['total'] ?? 0);
    }
}


/* ==============================
   SUBJECT COUNT
============================== */

$subjectCount = 0;

$tableCheck = mysqli_query(
    $conn,
    "SHOW TABLES LIKE 'subjects'"
);

if($tableCheck && mysqli_num_rows($tableCheck) > 0){

    $specializationSafe =
        mysqli_real_escape_string(
            $conn,
            $specialization
        );

    $subjectQuery = mysqli_query($conn,"
        SELECT COUNT(*) AS total
        FROM subjects
        WHERE specialization='$specializationSafe'
    ");

    if($subjectQuery){

        $subjectData =
            mysqli_fetch_assoc($subjectQuery);

        $subjectCount =
            intval($subjectData['total'] ?? 0);
    }
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Student Dashboard | CampusConnect - JDCOEM</title>

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<style>

*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:Arial,Helvetica,sans-serif;
    background:#f5f7fb;
    color:#202124;
}


/* ==============================
   COLLEGE HEADER
============================== */

.college-header{
    background:#ffffff;
    border-bottom:1px solid #e3e7ed;
    padding:12px 5%;
    display:flex;
    align-items:center;
    justify-content:space-between;
}

.college-left{
    display:flex;
    align-items:center;
    gap:15px;
}

.college-logo{
    width:64px;
    height:64px;
    object-fit:contain;
}

.college-info h1{
    margin:0;
    font-size:21px;
    color:#123b7a;
    font-weight:700;
}

.college-info p{
    margin:5px 0 0;
    font-size:12px;
    color:#777;
}

.college-right{
    text-align:right;
    color:#123b7a;
    font-size:13px;
    font-weight:bold;
    line-height:1.6;
}


/* ==============================
   NAVBAR
============================== */

.navbar{
    background:#123b7a;
    color:white;
    min-height:62px;
    padding:0 5%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    box-shadow:0 2px 8px rgba(0,0,0,.12);
}

.brand{
    display:flex;
    align-items:center;
    gap:10px;
}

.brand-icon{
    width:40px;
    height:40px;
    background:white;
    color:#123b7a;
    border-radius:7px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

.brand-text strong{
    display:block;
    font-size:19px;
}

.brand-text span{
    display:block;
    font-size:11px;
    opacity:.85;
}

.nav-right{
    display:flex;
    align-items:center;
    gap:14px;
}

.student-name{
    font-size:14px;
    font-weight:bold;
}

.logout{
    text-decoration:none;
    color:white;
    background:#c62828;
    padding:9px 16px;
    border-radius:5px;
    font-size:13px;
    font-weight:bold;
}

.logout:hover{
    background:#a91f1f;
}


/* ==============================
   MAIN CONTAINER
============================== */

.container{
    width:92%;
    max-width:1300px;
    margin:30px auto;
}


/* ==============================
   WELCOME
============================== */

.welcome{
    background:white;
    border-radius:10px;
    padding:28px;
    margin-bottom:22px;
    border-left:5px solid #123b7a;
    box-shadow:0 2px 9px rgba(0,0,0,.06);
}

.welcome h2{
    margin:0 0 8px;
    color:#123b7a;
    font-size:25px;
}

.welcome p{
    margin:0;
    color:#666;
    font-size:14px;
    line-height:1.6;
}


/* ==============================
   QUICK NAV
============================== */

.quick-nav{
    background:white;
    padding:12px;
    border-radius:9px;
    box-shadow:0 2px 9px rgba(0,0,0,.06);
    margin-bottom:25px;
    display:flex;
    gap:7px;
    flex-wrap:wrap;
}

.quick-nav a{
    text-decoration:none;
    color:#123b7a;
    padding:9px 14px;
    border-radius:5px;
    font-size:13px;
    font-weight:bold;
    transition:.2s;
}

.quick-nav a:hover{
    background:#eef4ff;
}


/* ==============================
   SECTION TITLE
============================== */

.section-title{
    margin:0 0 15px;
    color:#123b7a;
    font-size:20px;
}


/* ==============================
   STAT CARDS
============================== */

.cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
    margin-bottom:25px;
}

.stat-card{
    background:white;
    padding:22px;
    border-radius:9px;
    border:1px solid #e5e8ed;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
    transition:.2s;
}

.stat-card:hover{
    transform:translateY(-3px);
    box-shadow:0 6px 16px rgba(0,0,0,.09);
}

.stat-icon{
    width:48px;
    height:48px;
    border-radius:8px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:23px;
    margin-bottom:14px;
}

.stat-card h3{
    margin:0;
    font-size:28px;
    color:#123b7a;
}

.stat-card p{
    margin:5px 0 0;
    color:#666;
    font-size:13px;
}


/* CARD COLORS */

.attendance{
    border-top:4px solid #198754;
}

.attendance .stat-icon{
    background:#e8f5e9;
}

.assignment{
    border-top:4px solid #6f42c1;
}

.assignment .stat-icon{
    background:#f0e8ff;
}

.notice{
    border-top:4px solid #fd7e14;
}

.notice .stat-icon{
    background:#fff0e2;
}

.subject{
    border-top:4px solid #0d6efd;
}

.subject .stat-icon{
    background:#eaf2ff;
}


/* ==============================
   PROFILE
============================== */

.profile{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 9px rgba(0,0,0,.06);
}

.profile-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:15px;
}

.profile-header h2{
    margin:0;
    color:#123b7a;
    font-size:20px;
}

.profile-tag{
    background:#e8f5e9;
    color:#198754;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.info-table{
    width:100%;
    border-collapse:collapse;
}

.info-table td{
    padding:13px;
    border-bottom:1px solid #edf0f3;
}

.info-table td:first-child{
    width:28%;
    font-weight:bold;
    color:#555;
}

.info-table td:last-child{
    color:#222;
}


/* ==============================
   ACTION BUTTONS
============================== */

.actions{
    margin-top:23px;
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.btn{
    text-decoration:none;
    padding:10px 16px;
    border-radius:5px;
    color:white;
    font-size:13px;
    font-weight:bold;
    transition:.2s;
}

.btn:hover{
    transform:translateY(-1px);
    opacity:.92;
}

.profile-btn{
    background:#123b7a;
}

.subject-btn{
    background:#0d6efd;
}

.attendance-btn{
    background:#198754;
}

.assignment-btn{
    background:#6f42c1;
}

.notice-btn{
    background:#fd7e14;
}


/* ==============================
   FOOTER
============================== */

.footer{
    margin-top:40px;
    background:#123b7a;
    color:white;
    text-align:center;
    padding:25px 15px;
}

.footer strong{
    font-size:15px;
}

.footer p{
    margin:6px 0;
    font-size:12px;
    opacity:.9;
}

.footer .tagline{
    margin-top:10px;
    color:#dbe7ff;
    font-style:italic;
}


/* ==============================
   RESPONSIVE
============================== */

@media(max-width:1000px){

    .cards{
        grid-template-columns:repeat(2,1fr);
    }

    .college-right{
        display:none;
    }

}

@media(max-width:650px){

    .college-header{
        padding:10px 15px;
    }

    .college-logo{
        width:52px;
        height:52px;
    }

    .college-info h1{
        font-size:15px;
    }

    .college-info p{
        font-size:10px;
    }

    .navbar{
        padding:12px 15px;
        display:block;
        text-align:center;
    }

    .nav-right{
        justify-content:center;
        margin-top:10px;
    }

    .student-name{
        display:none;
    }

    .container{
        width:94%;
        margin:20px auto;
    }

    .welcome{
        padding:20px;
    }

    .welcome h2{
        font-size:21px;
    }

    .cards{
        grid-template-columns:1fr;
    }

    .profile-header{
        align-items:flex-start;
        flex-direction:column;
        gap:10px;
    }

    .info-table td{
        padding:11px 8px;
    }

    .info-table td:first-child{
        width:40%;
    }

    .actions{
        flex-direction:column;
    }

    .btn{
        text-align:center;
    }

}

</style>

</head>


<body>


<!-- ==============================
     COLLEGE HEADER
============================== -->

<div class="college-header">

<div class="college-left">

<img
src="../jdcoem logo.jpeg"
alt="JDCOEM Logo"
class="college-logo"
>

<div class="college-info">

<h1>
J D College of Engineering & Management
</h1>

<p>
An Autonomous Institute • Nagpur
</p>

</div>

</div>

<div class="college-right">

BCA<br>
CampusConnect ERP

</div>

</div>


<!-- ==============================
     NAVBAR
============================== -->

<div class="navbar">

<div class="brand">

<div class="brand-icon">
🎓
</div>

<div class="brand-text">

<strong>
CampusConnect
</strong>

<span>
Student ERP Portal
</span>

</div>

</div>


<div class="nav-right">

<div class="student-name">

👨‍🎓
<?php echo htmlspecialchars($studentName); ?>

</div>

<a
href="../logout.php"
class="logout"
>

Logout

</a>

</div>

</div>


<!-- ==============================
     MAIN
============================== -->

<div class="container">


<!-- WELCOME -->

<div class="welcome">

<h2>

Welcome,
<?php echo htmlspecialchars($studentName); ?>
👋

</h2>

<p>

Welcome to the CampusConnect Student Portal.
Manage your academics, attendance, assignments and notices from one place.

</p>

</div>


<!-- QUICK NAV -->

<div class="quick-nav">

<a href="dashboard.php">
🏠 Dashboard
</a>

<a href="profile.php">
👤 My Profile
</a>

<a href="subjects.php">
📚 My Subjects
</a>

<a href="attendance.php">
📅 Attendance
</a>

<a href="assignment.php">
📝 Assignments
</a>

<a href="notice.php">
📢 Notices
</a>

</div>


<!-- STATISTICS -->

<h2 class="section-title">
Academic Overview
</h2>


<div class="cards">


<!-- ATTENDANCE -->

<div class="stat-card attendance">

<div class="stat-icon">
📅
</div>

<h3>
<?php echo $attendancePercentage; ?>%
</h3>

<p>
Attendance
</p>

</div>


<!-- ASSIGNMENTS -->

<div class="stat-card assignment">

<div class="stat-icon">
📝
</div>

<h3>
<?php echo $assignmentCount; ?>
</h3>

<p>
Assignments
</p>

</div>


<!-- NOTICES -->

<div class="stat-card notice">

<div class="stat-icon">
📢
</div>

<h3>
<?php echo $noticeCount; ?>
</h3>

<p>
Notices
</p>

</div>


<!-- SUBJECTS -->

<div class="stat-card subject">

<div class="stat-icon">
📚
</div>

<h3>
<?php echo $subjectCount; ?>
</h3>

<p>
My Subjects
</p>

</div>


</div>


<!-- STUDENT INFORMATION -->

<div class="profile">

<div class="profile-header">

<h2>
👤 Student Information
</h2>

<span class="profile-tag">

<?php echo htmlspecialchars($status); ?>

</span>

</div>


<table class="info-table">


<tr>

<td>
Student ID
</td>

<td>
<?php echo htmlspecialchars($studentId); ?>
</td>

</tr>


<tr>

<td>
Roll Number
</td>

<td>
<?php echo htmlspecialchars($rollNo); ?>
</td>

</tr>


<tr>

<td>
Full Name
</td>

<td>
<?php echo htmlspecialchars($studentName); ?>
</td>

</tr>


<tr>

<td>
Email
</td>

<td>
<?php echo htmlspecialchars($email); ?>
</td>

</tr>


<tr>

<td>
Mobile
</td>

<td>
<?php echo htmlspecialchars($mobile); ?>
</td>

</tr>


<tr>

<td>
Specialization
</td>

<td>
<?php echo htmlspecialchars($specialization); ?>
</td>

</tr>


<tr>

<td>
Semester
</td>

<td>
<?php echo htmlspecialchars($semester); ?>
</td>

</tr>


</table>


<!-- ACTIONS -->

<div class="actions">

<a
href="profile.php"
class="btn profile-btn"
>
👤 My Profile
</a>

<a
href="subjects.php"
class="btn subject-btn"
>
📚 My Subjects
</a>

<a
href="attendance.php"
class="btn attendance-btn"
>
📅 Attendance
</a>

<a
href="assignment.php"
class="btn assignment-btn"
>
📝 Assignments
</a>

<a
href="notice.php"
class="btn notice-btn"
>
📢 Notices
</a>

</div>


</div>


</div>


<!-- ==============================
     FOOTER
============================== -->

<div class="footer">

<strong>
J D College of Engineering & Management
</strong>

<p>
CampusConnect — Student ERP Portal
</p>

<p class="tagline">
“Education to Eternity”
</p>

</div>


</body>

</html>