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


/* ==============================
   GET STUDENT RECORD
============================== */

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

    die("Student record not found.");

}


/* ==============================
   STUDENT INFORMATION
============================== */

$studentId =
    $student['student_id']
    ?? '-';

$studentName =
    $student['student_name']
    ?? $user['full_name'];

$rollNo =
    $student['roll_no']
    ?? '-';

$email =
    $user['email']
    ?? '-';

$mobile =
    $student['mobile']
    ?? '-';

$specialization =
    $student['specialization']
    ?? '-';

$semester =
    $student['semester']
    ?? '-';

$division =
    $student['division']
    ?? '-';

$status =
    $student['status']
    ?? 'Active';

?>

<!DOCTYPE html>

<html>

<head>

<title>My Profile | CampusConnect - JDCOEM</title>

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>


<style>

/* ==============================
   RESET
============================== */

*{
    box-sizing:border-box;
}


/* ==============================
   BODY
============================== */

body{

    margin:0;

    font-family:
    Arial,
    Helvetica,
    sans-serif;

    background:#f5f7fb;

    color:#222;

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

    width:62px;

    height:62px;

    object-fit:contain;

}


.college-info h1{

    margin:0;

    color:#123b7a;

    font-size:21px;

    font-weight:700;

}


.college-info p{

    margin:4px 0 0;

    color:#777;

    font-size:12px;

}


.college-right{

    text-align:right;

    color:#123b7a;

    font-size:13px;

    font-weight:bold;

}


/* ==============================
   NAVBAR
============================== */

.navbar{

    background:#123b7a;

    color:white;

    min-height:60px;

    padding:0 5%;

    display:flex;

    align-items:center;

    justify-content:space-between;

    box-shadow:
    0 2px 8px rgba(0,0,0,.12);

}


.brand{

    display:flex;

    align-items:center;

    gap:10px;

}


.brand-icon{

    width:38px;

    height:38px;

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

    gap:12px;

}


.student-name{

    font-size:14px;

    font-weight:bold;

}


.dashboard-btn{

    text-decoration:none;

    background:white;

    color:#123b7a;

    padding:8px 14px;

    border-radius:5px;

    font-size:13px;

    font-weight:bold;

}


.dashboard-btn:hover{

    background:#eef4ff;

}


/* ==============================
   MAIN CONTAINER
============================== */

.container{

    width:92%;

    max-width:1000px;

    margin:32px auto;

}


/* ==============================
   PAGE TITLE
============================== */

.page-title{

    margin-bottom:20px;

}


.page-title h2{

    margin:0 0 6px;

    color:#123b7a;

    font-size:25px;

}


.page-title p{

    margin:0;

    color:#666;

    font-size:14px;

}


/* ==============================
   PROFILE CARD
============================== */

.profile-card{

    background:white;

    border-radius:10px;

    box-shadow:
    0 2px 10px rgba(0,0,0,.06);

    overflow:hidden;

    border:1px solid #e5e8ed;

}


/* ==============================
   PROFILE TOP
============================== */

.profile-top{

    background:#123b7a;

    color:white;

    padding:30px;

    display:flex;

    align-items:center;

    gap:20px;

}


.profile-avatar{

    width:82px;

    height:82px;

    background:white;

    color:#123b7a;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:42px;

    flex-shrink:0;

}


.profile-heading h1{

    margin:0 0 6px;

    font-size:24px;

}


.profile-heading p{

    margin:0;

    font-size:13px;

    opacity:.85;

}


.status{

    display:inline-block;

    margin-top:10px;

    padding:6px 13px;

    border-radius:20px;

    background:#d1e7dd;

    color:#146c43;

    font-size:12px;

    font-weight:bold;

}


/* ==============================
   INFORMATION
============================== */

.profile-body{

    padding:28px;

}


.section-title{

    margin:0 0 18px;

    color:#123b7a;

    font-size:19px;

}


.info-grid{

    display:grid;

    grid-template-columns:
    repeat(2,1fr);

    gap:15px;

}


.info-item{

    background:#f8faff;

    border:1px solid #e7ebf2;

    border-radius:7px;

    padding:16px;

}


.info-label{

    display:block;

    color:#777;

    font-size:12px;

    margin-bottom:7px;

    font-weight:bold;

    text-transform:uppercase;

    letter-spacing:.3px;

}


.info-value{

    display:block;

    color:#222;

    font-size:14px;

    font-weight:600;

    word-break:break-word;

}


/* ==============================
   SPECIALIZATION BADGE
============================== */

.specialization{

    display:inline-block;

    background:#eef4ff;

    color:#123b7a;

    padding:6px 11px;

    border-radius:5px;

    font-size:12px;

    font-weight:bold;

}


/* ==============================
   ACTIONS
============================== */

.actions{

    margin-top:28px;

    padding-top:22px;

    border-top:1px solid #e8ebef;

    display:flex;

    gap:10px;

    flex-wrap:wrap;

}


.btn{

    text-decoration:none;

    color:white;

    padding:11px 17px;

    border-radius:5px;

    font-size:13px;

    font-weight:bold;

    transition:.2s;

}


.btn:hover{

    transform:translateY(-2px);

    opacity:.92;

}


.dashboard{

    background:#123b7a;

}


.attendance{

    background:#198754;

}


.assignment{

    background:#6f42c1;

}


.notice{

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

    padding:24px 15px;

}


.footer strong{

    font-size:15px;

}


.footer p{

    margin:6px 0 0;

    font-size:12px;

    opacity:.9;

}


.footer .tagline{

    margin-top:9px;

    color:#dbe7ff;

    font-style:italic;

}


/* ==============================
   MOBILE
============================== */

@media(max-width:800px){

    .college-right{

        display:none;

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

        margin:22px auto;

    }


    .page-title h2{

        font-size:21px;

    }


    .profile-top{

        padding:24px 20px;

        flex-direction:column;

        text-align:center;

    }


    .profile-heading h1{

        font-size:21px;

    }


    .profile-body{

        padding:20px;

    }


    .info-grid{

        grid-template-columns:1fr;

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
<?php

echo htmlspecialchars(
    $studentName
);

?>

</div>


<a
href="dashboard.php"
class="dashboard-btn"
>

← Dashboard

</a>


</div>


</div>



<!-- ==============================
     MAIN
============================== -->

<div class="container">


<div class="page-title">

<h2>
👤 My Profile
</h2>

<p>
View your personal and academic information.
</p>

</div>



<div class="profile-card">


<!-- PROFILE HEADER -->

<div class="profile-top">


<div class="profile-avatar">

👨‍🎓

</div>


<div class="profile-heading">

<h1>

<?php

echo htmlspecialchars(
    $studentName
);

?>

</h1>


<p>
Student Profile • CampusConnect ERP
</p>


<span class="status">

<?php

echo htmlspecialchars(
    $status
);

?>

</span>


</div>


</div>



<!-- PROFILE BODY -->

<div class="profile-body">


<h2 class="section-title">
Student Information
</h2>


<div class="info-grid">


<!-- STUDENT ID -->

<div class="info-item">

<span class="info-label">
Student ID
</span>

<span class="info-value">

<?php

echo htmlspecialchars(
    $studentId
);

?>

</span>

</div>


<!-- ROLL NUMBER -->

<div class="info-item">

<span class="info-label">
Roll Number
</span>

<span class="info-value">

<?php

echo htmlspecialchars(
    $rollNo
);

?>

</span>

</div>


<!-- FULL NAME -->

<div class="info-item">

<span class="info-label">
Full Name
</span>

<span class="info-value">

<?php

echo htmlspecialchars(
    $studentName
);

?>

</span>

</div>


<!-- EMAIL -->

<div class="info-item">

<span class="info-label">
Email Address
</span>

<span class="info-value">

<?php

echo htmlspecialchars(
    $email
);

?>

</span>

</div>


<!-- MOBILE -->

<div class="info-item">

<span class="info-label">
Mobile Number
</span>

<span class="info-value">

<?php

echo htmlspecialchars(
    $mobile
);

?>

</span>

</div>


<!-- SPECIALIZATION -->

<div class="info-item">

<span class="info-label">
Specialization
</span>

<span class="info-value">

<span class="specialization">

<?php

echo htmlspecialchars(
    $specialization
);

?>

</span>

</span>

</div>


<!-- SEMESTER -->

<div class="info-item">

<span class="info-label">
Semester
</span>

<span class="info-value">

<?php

echo htmlspecialchars(
    $semester
);

?>

</span>

</div>


<!-- DIVISION -->

<div class="info-item">

<span class="info-label">
Division
</span>

<span class="info-value">

<?php

echo htmlspecialchars(
    $division
);

?>

</span>

</div>


</div>



<!-- ACTIONS -->

<div class="actions">


<a
href="dashboard.php"
class="btn dashboard"
>

🏠 Dashboard

</a>


<a
href="attendance.php"
class="btn attendance"
>

📅 Attendance

</a>


<a
href="assignment.php"
class="btn assignment"
>

📝 Assignments

</a>


<a
href="notice.php"
class="btn notice"
>

📢 Notices

</a>


</div>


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