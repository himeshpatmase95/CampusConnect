
<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = intval($_SESSION['id']);

/* =========================
   GET LOGGED-IN USER
========================= */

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
    die("Logged-in user not found.");
}


/* =========================
   GET STUDENT
========================= */

$userName = mysqli_real_escape_string(
    $conn,
    $user['full_name']
);

$studentQuery = mysqli_query($conn,"
    SELECT *
    FROM students
    WHERE student_name='$userName'
    LIMIT 1
");

if(!$studentQuery){
    die("Database Error: ".mysqli_error($conn));
}

$student = mysqli_fetch_assoc($studentQuery);

if(!$student){
    die("
        <h2>Student record not found.</h2>
        <p>No student record matches the logged-in user.</p>
    ");
}


/* =========================
   STUDENT DETAILS
========================= */

$studentName = $student['student_name'] ?? $user['full_name'];
$rollNo      = $student['roll_no'] ?? '-';
$specialization = $student['specialization'] ?? '-';
$semester = $student['semester'] ?? '-';


/* =========================
   ATTENDANCE
========================= */

$rollNoSafe = mysqli_real_escape_string(
    $conn,
    $rollNo
);

$attendance = mysqli_query($conn,"
    SELECT *
    FROM attendance
    WHERE roll_no='$rollNoSafe'
    ORDER BY attendance_date DESC
");


if(!$attendance){
    die("Attendance Database Error: ".mysqli_error($conn));
}


/* =========================
   ATTENDANCE SUMMARY
========================= */

$present = 0;
$absent = 0;
$total = 0;
$percentage = 0;

$summaryQuery = mysqli_query($conn,"
    SELECT
        COUNT(*) AS total,
        SUM(
            CASE
                WHEN status='Present'
                THEN 1
                ELSE 0
            END
        ) AS present,
        SUM(
            CASE
                WHEN status='Absent'
                THEN 1
                ELSE 0
            END
        ) AS absent
    FROM attendance
    WHERE roll_no='$rollNoSafe'
");


if($summaryQuery){

    $summary = mysqli_fetch_assoc($summaryQuery);

    $total   = intval($summary['total'] ?? 0);
    $present = intval($summary['present'] ?? 0);
    $absent  = intval($summary['absent'] ?? 0);

    if($total > 0){

        $percentage = round(
            ($present / $total) * 100,
            1
        );

    }
}


/* =========================
   ATTENDANCE COLOR STATUS
========================= */

if($percentage >= 75){

    $attendanceClass = "good";
    $attendanceMessage = "Attendance is good";

}
elseif($percentage >= 60){

    $attendanceClass = "warning";
    $attendanceMessage = "Attendance needs improvement";

}
else{

    $attendanceClass = "danger";
    $attendanceMessage = "Attendance is below 75%";

}

?>

<!DOCTYPE html>

<html>

<head>

<title>My Attendance | CampusConnect - JDCOEM</title>

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<style>

/* =========================
   GLOBAL
========================= */

*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:Arial,Helvetica,sans-serif;
    background:#f5f7fb;
    color:#222;
}


/* =========================
   COLLEGE HEADER
========================= */

.college-header{

    background:white;

    border-bottom:1px solid #e3e6ea;

    padding:12px 5%;

    display:flex;

    align-items:center;

    gap:15px;

}

.college-logo{

    width:62px;
    height:62px;

    object-fit:contain;

}

.college-info h2{

    margin:0;

    color:#123b7a;

    font-size:20px;

}

.college-info p{

    margin:4px 0 0;

    color:#777;

    font-size:13px;

}


/* =========================
   NAVBAR
========================= */

.navbar{

    background:#123b7a;

    color:white;

    padding:14px 5%;

    display:flex;

    justify-content:space-between;

    align-items:center;

}

.brand{

    font-size:19px;

    font-weight:bold;

}

.student-name{

    font-size:14px;

}


/* =========================
   MAIN CONTAINER
========================= */

.container{

    width:92%;

    max-width:1150px;

    margin:30px auto;

}


/* =========================
   PAGE TITLE
========================= */

.page-title{

    background:white;

    padding:24px;

    border-radius:10px;

    border-top:5px solid #123b7a;

    box-shadow:0 2px 10px rgba(0,0,0,.07);

    margin-bottom:22px;

}

.page-title h1{

    margin:0;

    color:#123b7a;

    font-size:27px;

}

.page-title p{

    margin:8px 0 0;

    color:#666;

}


/* =========================
   STUDENT INFO
========================= */

.student-info{

    display:grid;

    grid-template-columns:
        repeat(4,1fr);

    gap:15px;

    margin-bottom:25px;

}

.info-card{

    background:white;

    padding:18px;

    border-radius:9px;

    box-shadow:0 2px 8px rgba(0,0,0,.06);

}

.info-label{

    font-size:12px;

    color:#777;

    margin-bottom:7px;

    text-transform:uppercase;

}

.info-value{

    font-size:16px;

    font-weight:bold;

    color:#123b7a;

}


/* =========================
   SUMMARY
========================= */

.summary{

    display:grid;

    grid-template-columns:
        repeat(4,1fr);

    gap:18px;

    margin-bottom:25px;

}

.summary-card{

    background:white;

    padding:22px;

    border-radius:10px;

    box-shadow:0 2px 10px rgba(0,0,0,.07);

    position:relative;

    overflow:hidden;

}

.summary-card::before{

    content:"";

    position:absolute;

    left:0;

    top:0;

    bottom:0;

    width:5px;

    background:#123b7a;

}

.summary-icon{

    font-size:30px;

    margin-bottom:8px;

}

.summary-number{

    font-size:30px;

    font-weight:bold;

    color:#123b7a;

}

.summary-label{

    margin-top:5px;

    color:#666;

    font-size:14px;

}


/* =========================
   STATUS
========================= */

.attendance-status{

    background:white;

    padding:20px;

    border-radius:10px;

    box-shadow:0 2px 10px rgba(0,0,0,.07);

    margin-bottom:25px;

}

.status-top{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:12px;

}

.status-title{

    font-weight:bold;

    color:#333;

}

.status-percent{

    font-size:20px;

    font-weight:bold;

    color:#123b7a;

}


/* PROGRESS */

.progress{

    width:100%;

    height:12px;

    background:#e9ecef;

    border-radius:20px;

    overflow:hidden;

}

.progress-bar{

    height:100%;

    width:<?php echo min($percentage,100); ?>%;

    background:#123b7a;

    border-radius:20px;

}


/* MESSAGE */

.status-message{

    margin-top:10px;

    font-size:13px;

    font-weight:bold;

}

.good{

    color:#198754;

}

.warning{

    color:#fd7e14;

}

.danger{

    color:#dc3545;

}


/* =========================
   ATTENDANCE HISTORY
========================= */

.history{

    background:white;

    padding:22px;

    border-radius:10px;

    box-shadow:0 2px 10px rgba(0,0,0,.07);

}

.history-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:18px;

}

.history-header h2{

    margin:0;

    color:#123b7a;

}


/* TABLE */

.table-wrapper{

    overflow-x:auto;

}

table{

    width:100%;

    border-collapse:collapse;

    min-width:650px;

}

thead th{

    background:#123b7a;

    color:white;

    padding:13px;

    text-align:center;

    font-size:14px;

}

tbody td{

    padding:13px;

    border-bottom:1px solid #eee;

    text-align:center;

    font-size:14px;

}

tbody tr:hover{

    background:#f5f8ff;

}


/* STATUS BADGE */

.present-badge{

    display:inline-block;

    background:#e8f7ee;

    color:#198754;

    padding:6px 12px;

    border-radius:20px;

    font-weight:bold;

    font-size:12px;

}

.absent-badge{

    display:inline-block;

    background:#fdeaea;

    color:#dc3545;

    padding:6px 12px;

    border-radius:20px;

    font-weight:bold;

    font-size:12px;

}


/* EMPTY */

.empty{

    text-align:center;

    padding:45px 20px;

    color:#777;

}

.empty-icon{

    font-size:50px;

    margin-bottom:10px;

}

.empty h3{

    margin:5px 0;

    color:#123b7a;

}


/* BACK */

.back-btn{

    display:inline-block;

    margin-top:20px;

    background:#123b7a;

    color:white;

    text-decoration:none;

    padding:11px 18px;

    border-radius:6px;

    font-weight:bold;

}

.back-btn:hover{

    background:#0d2d60;

}


/* =========================
   MOBILE
========================= */

@media(max-width:900px){

    .student-info{

        grid-template-columns:
            repeat(2,1fr);

    }

    .summary{

        grid-template-columns:
            repeat(2,1fr);

    }

}


@media(max-width:650px){

    .college-header{

        padding:10px 15px;

    }

    .college-logo{

        width:50px;
        height:50px;

    }

    .college-info h2{

        font-size:15px;

    }

    .navbar{

        display:block;

        text-align:center;

    }

    .student-name{

        margin-top:7px;

    }

    .container{

        width:94%;

        margin:20px auto;

    }

    .student-info{

        grid-template-columns:1fr;

    }

    .summary{

        grid-template-columns:1fr 1fr;

    }

    .page-title{

        padding:20px;

    }

    .page-title h1{

        font-size:22px;

    }

}


@media(max-width:450px){

    .summary{

        grid-template-columns:1fr;

    }

}

</style>

</head>

<body>


<!-- =========================
     COLLEGE HEADER
========================= -->

<div class="college-header">

<img
src="../jdcoem logo.jpeg"
alt="JDCOEM Logo"
class="college-logo"
>

<div class="college-info">

<h2>
J D College of Engineering & Management
</h2>

<p>
An Autonomous Institute • Nagpur
</p>

</div>

</div>


<!-- =========================
     NAVBAR
========================= -->

<div class="navbar">

<div class="brand">
🎓 CampusConnect
</div>

<div class="student-name">

👨‍🎓
<?php echo htmlspecialchars($studentName); ?>

</div>

</div>


<!-- =========================
     MAIN
========================= -->

<div class="container">


<!-- PAGE TITLE -->

<div class="page-title">

<h1>
📅 My Attendance
</h1>

<p>
Track your attendance records and monitor your overall attendance percentage.
</p>

</div>


<!-- STUDENT INFO -->

<div class="student-info">

<div class="info-card">

<div class="info-label">
Student Name
</div>

<div class="info-value">
<?php echo htmlspecialchars($studentName); ?>
</div>

</div>


<div class="info-card">

<div class="info-label">
Roll Number
</div>

<div class="info-value">
<?php echo htmlspecialchars($rollNo); ?>
</div>

</div>


<div class="info-card">

<div class="info-label">
Specialization
</div>

<div class="info-value">
<?php echo htmlspecialchars($specialization); ?>
</div>

</div>


<div class="info-card">

<div class="info-label">
Semester
</div>

<div class="info-value">
<?php echo htmlspecialchars($semester); ?>
</div>

</div>

</div>


<!-- SUMMARY -->

<div class="summary">


<div class="summary-card">

<div class="summary-icon">
📊
</div>

<div class="summary-number">
<?php echo $percentage; ?>%
</div>

<div class="summary-label">
Overall Attendance
</div>

</div>


<div class="summary-card">

<div class="summary-icon">
📚
</div>

<div class="summary-number">
<?php echo $total; ?>
</div>

<div class="summary-label">
Total Classes
</div>

</div>


<div class="summary-card">

<div class="summary-icon">
✅
</div>

<div class="summary-number">
<?php echo $present; ?>
</div>

<div class="summary-label">
Present
</div>

</div>


<div class="summary-card">

<div class="summary-icon">
❌
</div>

<div class="summary-number">
<?php echo $absent; ?>
</div>

<div class="summary-label">
Absent
</div>

</div>


</div>


<!-- ATTENDANCE STATUS -->

<div class="attendance-status">

<div class="status-top">

<div class="status-title">
Attendance Progress
</div>

<div class="status-percent">
<?php echo $percentage; ?>%
</div>

</div>


<div class="progress">

<div class="progress-bar"></div>

</div>


<div class="status-message <?php echo $attendanceClass; ?>">

<?php echo $attendanceMessage; ?>

</div>

</div>


<!-- HISTORY -->

<div class="history">

<div class="history-header">

<h2>
📋 Attendance History
</h2>

</div>


<div class="table-wrapper">

<table>

<thead>

<tr>

<th>Sr. No.</th>

<th>Date</th>

<th>Subject Code</th>

<th>Status</th>

</tr>

</thead>

<tbody>


<?php

$sr = 1;

if(
    $attendance &&
    mysqli_num_rows($attendance) > 0
){

    while(
        $row = mysqli_fetch_assoc($attendance)
    ){

?>

<tr>

<td>
<?php echo $sr++; ?>
</td>

<td>
<?php
echo htmlspecialchars(
    $row['attendance_date']
);
?>
</td>

<td>

<strong>

<?php
echo htmlspecialchars(
    $row['subject_code']
);
?>

</strong>

</td>

<td>

<?php

if(
    strtolower(
        trim($row['status'] ?? '')
    )
    === 'present'
){

?>

<span class="present-badge">
✅ Present
</span>

<?php

}else{

?>

<span class="absent-badge">
❌ Absent
</span>

<?php

}

?>

</td>

</tr>

<?php

    }

}else{

?>

<tr>

<td colspan="4">

<div class="empty">

<div class="empty-icon">
📭
</div>

<h3>
No Attendance Records
</h3>

<p>
Your attendance records will appear here once attendance is marked.
</p>

</div>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>


<a
href="dashboard.php"
class="back-btn"
>

⬅ Back to Dashboard

</a>


</div>


</div>

</body>

</html>

