
<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$userId = intval($_SESSION['id']);

/* =========================
   GET LOGGED-IN USER
========================= */

$userQuery = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE id='$userId'
    LIMIT 1
");

$user = mysqli_fetch_assoc($userQuery);

if(!$user){
    die("User record not found.");
}

$teacherEmail = $user['email'] ?? '';

$teacherEmailSafe = mysqli_real_escape_string(
    $conn,
    $teacherEmail
);

/* =========================
   GET TEACHER
========================= */

$teacherQuery = mysqli_query($conn,"
    SELECT *
    FROM teachers
    WHERE email='$teacherEmailSafe'
    LIMIT 1
");

$teacher = mysqli_fetch_assoc($teacherQuery);

if($teacher){
    $teacherName = $teacher['teacher_name'] ?? 'Teacher';
}else{
    $teacherName = $user['full_name'] ?? 'Teacher';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Teacher Dashboard | CampusConnect - JDCOEM</title>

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
    font-family:Arial, Helvetica, sans-serif;
    background:#f4f7fb;
    color:#222;
}


/* =========================
   COLLEGE HEADER
========================= */

.college-header{

    background:white;

    padding:12px 5%;

    display:flex;

    align-items:center;

    justify-content:space-between;

    border-bottom:1px solid #dce3ec;

    box-shadow:0 2px 8px rgba(0,0,0,.05);

}

.college-left{

    display:flex;

    align-items:center;

    gap:15px;

}

.college-logo{

    width:72px;

    height:72px;

    object-fit:contain;

}

.college-info h2{

    margin:0;

    color:#003b73;

    font-size:21px;

    font-weight:bold;

}

.college-info p{

    margin:5px 0 0;

    color:#6c757d;

    font-size:13px;

}

.college-right{

    color:#003b73;

    font-size:13px;

    font-weight:bold;

}


/* =========================
   NAVBAR
========================= */

.navbar{

    background:linear-gradient(
        135deg,
        #003b73,
        #0066b3
    );

    color:white;

    padding:0 5%;

    min-height:60px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    box-shadow:0 3px 10px rgba(0,0,0,.15);

}

.brand{

    font-size:21px;

    font-weight:bold;

}

.brand span{

    color:#ffc107;

}

.nav-right{

    display:flex;

    align-items:center;

    gap:18px;

}

.teacher-name{

    font-size:14px;

    font-weight:bold;

}

.logout{

    text-decoration:none;

    color:white;

    background:#dc3545;

    padding:9px 16px;

    border-radius:6px;

    font-size:13px;

    font-weight:bold;

    transition:.2s;

}

.logout:hover{

    background:#b02a37;

}


/* =========================
   MAIN
========================= */

.container{

    width:92%;

    max-width:1250px;

    margin:30px auto;

}


/* =========================
   WELCOME
========================= */

.welcome{

    background:white;

    padding:27px;

    border-radius:12px;

    margin-bottom:28px;

    border-left:5px solid #0066b3;

    box-shadow:0 4px 14px rgba(0,0,0,.07);

}

.welcome h1{

    margin:0 0 8px;

    color:#003b73;

    font-size:26px;

}

.welcome p{

    margin:0;

    color:#666;

    font-size:14px;

}


/* =========================
   SECTION
========================= */

.section-title{

    margin:0 0 18px;

    color:#003b73;

    font-size:22px;

}


/* =========================
   DASHBOARD GRID
========================= */

.dashboard-grid{

    display:grid;

    grid-template-columns:
        repeat(3,1fr);

    gap:20px;

}


/* =========================
   CARD
========================= */

.card{

    background:white;

    border-radius:12px;

    padding:25px;

    text-align:center;

    border:1px solid #e1e7ef;

    box-shadow:
        0 3px 12px rgba(0,0,0,.07);

    transition:.25s;

    position:relative;

    overflow:hidden;

}

.card:hover{

    transform:translateY(-5px);

    box-shadow:
        0 8px 20px rgba(0,0,0,.12);

}

.card::before{

    content:"";

    position:absolute;

    top:0;

    left:0;

    width:100%;

    height:4px;

    background:#0066b3;

}


/* =========================
   CARD ICON
========================= */

.card-icon{

    width:65px;

    height:65px;

    margin:5px auto 15px;

    border-radius:50%;

    background:#eaf4ff;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:30px;

}


/* =========================
   CARD CONTENT
========================= */

.card h3{

    margin:0 0 10px;

    color:#003b73;

    font-size:19px;

}

.card p{

    color:#666;

    font-size:13px;

    line-height:1.5;

    min-height:40px;

    margin-bottom:15px;

}


/* =========================
   CARD BUTTON
========================= */

.card a{

    display:inline-block;

    margin-top:5px;

    padding:10px 20px;

    background:#0066b3;

    color:white;

    text-decoration:none;

    border-radius:6px;

    font-size:13px;

    font-weight:bold;

    transition:.2s;

}

.card a:hover{

    background:#003b73;

}


/* =========================
   DIFFERENT CARD COLORS
========================= */

.profile-card::before{
    background:#003b73;
}

.subject-card::before{
    background:#0066b3;
}

.attendance-card::before{
    background:#198754;
}

.assignment-card::before{
    background:#6f42c1;
}

.notice-card::before{
    background:#fd7e14;
}

.student-card::before{
    background:#0d6efd;
}


/* =========================
   FOOTER
========================= */

.footer{

    margin-top:45px;

    background:#003b73;

    color:white;

    text-align:center;

    padding:25px 15px;

    font-size:13px;

    line-height:1.8;

}

.footer strong{

    font-size:15px;

}

.footer .tagline{

    color:#dbe7ff;

}


/* =========================
   MOBILE
========================= */

@media(max-width:900px){

    .dashboard-grid{

        grid-template-columns:
            repeat(2,1fr);

    }

    .college-right{

        display:none;

    }

}


@media(max-width:650px){

    .college-header{

        padding:12px 15px;

    }

    .college-logo{

        width:55px;

        height:55px;

    }

    .college-info h2{

        font-size:16px;

    }

    .college-info p{

        font-size:11px;

    }

    .navbar{

        padding:12px 15px;

        display:block;

        text-align:center;

    }

    .brand{

        font-size:19px;

    }

    .nav-right{

        margin-top:10px;

        justify-content:center;

        flex-wrap:wrap;

    }

    .container{

        width:94%;

        margin:20px auto;

    }

    .dashboard-grid{

        grid-template-columns:1fr;

    }

    .welcome{

        padding:20px;

    }

    .welcome h1{

        font-size:21px;

    }

    .section-title{

        font-size:20px;

    }

}


/* =========================
   SMALL PHONES
========================= */

@media(max-width:400px){

    .college-left{

        gap:9px;

    }

    .college-logo{

        width:48px;

        height:48px;

    }

    .college-info h2{

        font-size:14px;

    }

    .college-info p{

        font-size:10px;

    }

    .card{

        padding:20px 15px;

    }

    .logout{

        padding:8px 13px;

    }

}

</style>

</head>


<body>


<!-- =========================
     COLLEGE HEADER
========================= -->

<div class="college-header">

<div class="college-left">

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


<div class="college-right">

BCA • CampusConnect

</div>

</div>


<!-- =========================
     NAVBAR
========================= -->

<div class="navbar">

<div class="brand">

🎓 Campus<span>Connect</span>

</div>


<div class="nav-right">

<div class="teacher-name">

👨‍🏫
<?php echo htmlspecialchars($teacherName); ?>

</div>


<a
href="../logout.php"
class="logout"
>

Logout

</a>

</div>

</div>


<!-- =========================
     MAIN
========================= -->

<div class="container">


<div class="welcome">

<h1>

Welcome,
<?php echo htmlspecialchars($teacherName); ?>
👋

</h1>

<p>

Teacher Management Portal — Manage your academic activities through CampusConnect.

</p>

</div>


<h2 class="section-title">

Teacher Services

</h2>


<div class="dashboard-grid">


<!-- PROFILE -->

<div class="card profile-card">

<div class="card-icon">
👨‍🏫
</div>

<h3>
My Profile
</h3>

<p>
View your faculty profile and academic information.
</p>

<a href="profile.php">
View Profile
</a>

</div>


<!-- SUBJECTS -->

<div class="card subject-card">

<div class="card-icon">
📚
</div>

<h3>
My Subjects
</h3>

<p>
View the subjects assigned to you.
</p>

<a href="subjects.php">
View Subjects
</a>

</div>


<!-- ATTENDANCE -->

<div class="card attendance-card">

<div class="card-icon">
📅
</div>

<h3>
Attendance
</h3>

<p>
Take and manage attendance for your students.
</p>

<a href="attendance.php">
Take Attendance
</a>

</div>


<!-- ASSIGNMENTS -->

<div class="card assignment-card">

<div class="card-icon">
📝
</div>

<h3>
Assignments
</h3>

<p>
Create and manage assignments for students.
</p>

<a href="assignment.php">
Manage Assignments
</a>

</div>


<!-- NOTICES -->

<div class="card notice-card">

<div class="card-icon">
📢
</div>

<h3>
Notices
</h3>

<p>
Publish and manage important college notices.
</p>

<a href="notice.php">
Manage Notices
</a>

</div>


<!-- STUDENTS -->

<div class="card student-card">

<div class="card-icon">
👨‍🎓
</div>

<h3>
Students
</h3>

<p>
View student records and academic information.
</p>

<a href="students.php">
Student List
</a>

</div>


</div>

</div>


<!-- =========================
     FOOTER
========================= -->

<div class="footer">

<strong>

J D College of Engineering & Management

</strong>

<br>

CampusConnect Teacher Portal

<br>

<span class="tagline">

Education to Eternity

</span>

</div>


</body>

</html>

