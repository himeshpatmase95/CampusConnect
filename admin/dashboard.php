
<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$adminName = $_SESSION['name'] ?? 'Administrator';
?>

<!DOCTYPE html>
<html lang="en">

<head>

<title>CampusConnect | Admin Dashboard</title>

<meta charset="UTF-8">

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
    font-family:Arial, Helvetica, sans-serif;
    background:#f4f7fb;
    color:#222;
}


/* ==============================
   COLLEGE HEADER
============================== */

.college-header{
    background:white;
    border-bottom:1px solid #e2e6ec;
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


/* ==============================
   NAVBAR
============================== */

.navbar{
    background:#123b7a;
    color:white;
    padding:15px 5%;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.brand{
    font-size:21px;
    font-weight:bold;
}

.admin-info{
    display:flex;
    align-items:center;
    gap:15px;
    font-size:14px;
}

.logout{
    text-decoration:none;
    color:white;
    background:#c62828;
    padding:8px 14px;
    border-radius:5px;
    font-weight:bold;
}

.logout:hover{
    background:#a51f1f;
}


/* ==============================
   MAIN CONTAINER
============================== */

.container{
    width:92%;
    max-width:1200px;
    margin:35px auto;
}


/* ==============================
   WELCOME
============================== */

.welcome{
    background:white;
    padding:25px 28px;
    border-radius:10px;
    border-left:5px solid #123b7a;
    box-shadow:0 3px 12px rgba(0,0,0,.07);
    margin-bottom:28px;
}

.welcome h1{
    margin:0;
    color:#123b7a;
    font-size:27px;
}

.welcome p{
    margin:8px 0 0;
    color:#666;
}


/* ==============================
   SECTION TITLE
============================== */

.section-title{
    margin-bottom:18px;
}

.section-title h2{
    margin:0;
    color:#123b7a;
}

.section-title p{
    margin:5px 0 0;
    color:#777;
    font-size:14px;
}


/* ==============================
   DASHBOARD GRID
============================== */

.dashboard-grid{
    display:grid;
    grid-template-columns:
        repeat(4, 1fr);

    gap:20px;
}


/* ==============================
   MODULE CARD
============================== */

.module-card{
    background:white;
    border-radius:10px;
    padding:23px;
    min-height:190px;

    box-shadow:
        0 3px 12px rgba(0,0,0,.07);

    border-top:4px solid #123b7a;

    transition:
        transform .2s ease,
        box-shadow .2s ease;
}

.module-card:hover{
    transform:translateY(-4px);

    box-shadow:
        0 7px 20px rgba(0,0,0,.12);
}

.icon{
    width:55px;
    height:55px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:#eef4ff;

    border-radius:10px;

    font-size:28px;

    margin-bottom:15px;
}

.module-card h3{
    margin:0 0 8px;
    color:#123b7a;
    font-size:18px;
}

.module-card p{
    margin:0 0 18px;
    color:#777;
    font-size:13px;
    line-height:1.5;
}

.module-btn{
    display:inline-block;

    text-decoration:none;

    background:#123b7a;

    color:white;

    padding:9px 14px;

    border-radius:5px;

    font-size:13px;

    font-weight:bold;
}

.module-btn:hover{
    background:#0d2d60;
}


/* ==============================
   QUICK ACTION
============================== */

.quick-actions{
    margin-top:30px;

    background:white;

    padding:22px;

    border-radius:10px;

    box-shadow:
        0 3px 12px rgba(0,0,0,.07);
}

.quick-actions h2{
    margin:0 0 15px;
    color:#123b7a;
}

.quick-links{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
}

.quick-link{
    text-decoration:none;

    padding:10px 16px;

    border-radius:6px;

    background:#eef4ff;

    color:#123b7a;

    font-weight:bold;

    font-size:13px;
}

.quick-link:hover{
    background:#dce9ff;
}


/* ==============================
   FOOTER
============================== */

.footer{
    text-align:center;

    color:#777;

    font-size:13px;

    padding:30px 10px;
}


/* ==============================
   TABLET
============================== */

@media(max-width:1000px){

    .dashboard-grid{
        grid-template-columns:
            repeat(2, 1fr);
    }

}


/* ==============================
   MOBILE
============================== */

@media(max-width:600px){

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

    .college-info p{
        font-size:11px;
    }

    .navbar{
        display:block;
        text-align:center;
    }

    .admin-info{
        justify-content:center;
        margin-top:10px;
        flex-wrap:wrap;
    }

    .container{
        width:94%;
        margin:22px auto;
    }

    .welcome{
        padding:20px;
    }

    .welcome h1{
        font-size:23px;
    }

    .dashboard-grid{
        grid-template-columns:1fr;
    }

    .module-card{
        min-height:auto;
    }

}

</style>

</head>


<body>


<!-- ==============================
     COLLEGE HEADER
============================== -->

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


<!-- ==============================
     NAVBAR
============================== -->

<div class="navbar">

<div class="brand">
🎓 CampusConnect
</div>

<div class="admin-info">

<span>
👨‍💼 <?php echo htmlspecialchars($adminName); ?>
</span>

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

<h1>
Welcome, <?php echo htmlspecialchars($adminName); ?> 👋
</h1>

<p>
Manage students, teachers, subjects, attendance,
assignments and college notices from the CampusConnect
Administration Panel.
</p>

</div>


<!-- MODULES -->

<div class="section-title">

<h2>
⚙️ Administration Modules
</h2>

<p>
Select a module to manage the CampusConnect ERP system.
</p>

</div>


<div class="dashboard-grid">


<!-- STUDENTS -->

<div class="module-card">

<div class="icon">
👨‍🎓
</div>

<h3>
Students
</h3>

<p>
Add, view and manage student records.
</p>

<a
href="students.php"
class="module-btn"
>
Manage Students →
</a>

</div>


<!-- TEACHERS -->

<div class="module-card">

<div class="icon">
👨‍🏫
</div>

<h3>
Teachers
</h3>

<p>
Manage faculty and teacher information.
</p>

<a
href="teachers.php"
class="module-btn"
>
Manage Teachers →
</a>

</div>


<!-- SUBJECTS -->

<div class="module-card">

<div class="icon">
📚
</div>

<h3>
Subjects
</h3>

<p>
Manage subjects, codes and specializations.
</p>

<a
href="subjects.php"
class="module-btn"
>
Manage Subjects →
</a>

</div>


<!-- ATTENDANCE -->

<div class="module-card">

<div class="icon">
📅
</div>

<h3>
Attendance
</h3>

<p>
Take and manage student attendance.
</p>

<a
href="attendance.php"
class="module-btn"
>
Take Attendance →
</a>

</div>


<!-- ATTENDANCE REPORT -->

<div class="module-card">

<div class="icon">
📊
</div>

<h3>
Attendance Report
</h3>

<p>
View and filter detailed attendance records.
</p>

<a
href="attendance_report.php"
class="module-btn"
>
View Report →
</a>

</div>


<!-- NOTICES -->

<div class="module-card">

<div class="icon">
📢
</div>

<h3>
Notices
</h3>

<p>
Create and manage college announcements.
</p>

<a
href="notice.php"
class="module-btn"
>
Notice Board →
</a>

</div>


<!-- ASSIGNMENTS -->

<div class="module-card">

<div class="icon">
📝
</div>

<h3>
Assignments
</h3>

<p>
Create and manage student assignments.
</p>

<a
href="assignment.php"
class="module-btn"
>
Manage Assignments →
</a>

</div>


<!-- SYSTEM -->

<div class="module-card">

<div class="icon">
⚙️
</div>

<h3>
System Panel
</h3>

<p>
Access the main CampusConnect administration tools.
</p>

<a
href="dashboard.php"
class="module-btn"
>
Admin Home →
</a>

</div>


</div>


<!-- QUICK ACTIONS -->

<div class="quick-actions">

<h2>
⚡ Quick Actions
</h2>

<div class="quick-links">

<a
href="students.php"
class="quick-link"
>
👨‍🎓 Students
</a>

<a
href="teachers.php"
class="quick-link"
>
👨‍🏫 Teachers
</a>

<a
href="subjects.php"
class="quick-link"
>
📚 Subjects
</a>

<a
href="attendance.php"
class="quick-link"
>
📅 Attendance
</a>

<a
href="attendance_report.php"
class="quick-link"
>
📊 Reports
</a>

<a
href="notice.php"
class="quick-link"
>
📢 Notices
</a>

<a
href="assignment.php"
class="quick-link"
>
📝 Assignments
</a>

</div>

</div>


</div>


<!-- FOOTER -->

<div class="footer">

© 2026 CampusConnect ERP •
J D College of Engineering & Management

</div>


</body>

</html>
