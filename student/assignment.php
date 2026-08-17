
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
   GET STUDENT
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


$studentName = $student['student_name'] ?? $user['full_name'];
$rollNo = $student['roll_no'] ?? '-';


/* ==============================
   GET ASSIGNMENTS
============================== */

$assignmentQuery = mysqli_query($conn,"

    SELECT
        assignments.*,
        subjects.subject_name,
        users.full_name AS teacher_name

    FROM assignments

    LEFT JOIN subjects
    ON assignments.subject_code = subjects.subject_code

    LEFT JOIN users
    ON assignments.teacher_id = users.id

    ORDER BY assignments.due_date ASC

");

?>

<!DOCTYPE html>

<html>

<head>

<title>Assignments | CampusConnect - JDCOEM</title>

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
    width:64px;
    height:64px;
    object-fit:contain;
}

.college-info h1{
    margin:0;
    color:#123b7a;
    font-size:21px;
}

.college-info p{
    margin:5px 0 0;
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
    padding:9px 15px;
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
    max-width:1250px;
    margin:30px auto;
}


/* ==============================
   PAGE INTRO
============================== */

.page-intro{
    background:white;
    padding:25px;
    border-radius:10px;
    border-left:5px solid #6f42c1;
    box-shadow:0 2px 9px rgba(0,0,0,.06);
    margin-bottom:22px;
}

.page-intro h2{
    margin:0 0 8px;
    color:#123b7a;
    font-size:24px;
}

.page-intro p{
    margin:0;
    color:#666;
    font-size:14px;
    line-height:1.6;
}


/* ==============================
   STUDENT INFO
============================== */

.student-info{
    background:white;
    padding:18px 22px;
    border-radius:9px;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
    margin-bottom:25px;
    display:flex;
    gap:35px;
    flex-wrap:wrap;
}

.info-item{
    font-size:13px;
    color:#666;
}

.info-item strong{
    display:block;
    color:#333;
    font-size:14px;
    margin-bottom:4px;
}


/* ==============================
   ASSIGNMENT GRID
============================== */

.assignment-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
}


/* ==============================
   ASSIGNMENT CARD
============================== */

.assignment-card{
    background:white;
    border-radius:10px;
    padding:23px;
    border:1px solid #e4e7ec;
    border-top:4px solid #6f42c1;
    box-shadow:0 2px 8px rgba(0,0,0,.06);
    transition:.2s;
}

.assignment-card:hover{
    transform:translateY(-3px);
    box-shadow:0 7px 18px rgba(0,0,0,.10);
}


/* SUBJECT */

.subject{
    display:inline-block;
    background:#f0e8ff;
    color:#6f42c1;
    padding:7px 11px;
    border-radius:5px;
    font-size:12px;
    font-weight:bold;
    margin-bottom:13px;
}


/* TITLE */

.assignment-card h2{
    margin:0 0 12px;
    color:#123b7a;
    font-size:20px;
    line-height:1.35;
}


/* DESCRIPTION */

.description{
    color:#555;
    font-size:13px;
    line-height:1.7;
}

.description p{
    margin:7px 0 0;
}


/* DETAILS */

.details{
    margin-top:18px;
    padding-top:15px;
    border-top:1px solid #edf0f3;
}

.details p{
    margin:9px 0;
    color:#555;
    font-size:13px;
}


/* ==============================
   DUE STATUS
============================== */

.status{
    display:inline-block;
    padding:7px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.due{
    color:#b42318 !important;
}

.due.status{
    background:#fdecec;
}

.upcoming{
    color:#16794c !important;
}

.upcoming.status{
    background:#e8f7ef;
}

.today{
    color:#b45309 !important;
}

.today.status{
    background:#fff3df;
}


/* ==============================
   EMPTY STATE
============================== */

.empty{
    background:white;
    padding:55px 25px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 2px 8px rgba(0,0,0,.06);
}

.empty-icon{
    font-size:55px;
    margin-bottom:12px;
}

.empty h2{
    margin:0 0 8px;
    color:#123b7a;
}

.empty p{
    color:#777;
    font-size:14px;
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
    margin:6px 0;
    font-size:12px;
    opacity:.9;
}

.footer .tagline{
    color:#dbe7ff;
    font-style:italic;
}


/* ==============================
   MOBILE
============================== */

@media(max-width:850px){

    .assignment-grid{
        grid-template-columns:1fr;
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

    .page-intro{
        padding:20px;
    }

    .page-intro h2{
        font-size:21px;
    }

    .student-info{
        display:block;
    }

    .info-item{
        margin-bottom:12px;
    }

    .info-item:last-child{
        margin-bottom:0;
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


<!-- PAGE INTRO -->

<div class="page-intro">

<h2>
📝 My Assignments
</h2>

<p>
View all academic assignments, subject details, faculty information and submission due dates.
</p>

</div>


<!-- STUDENT INFORMATION -->

<div class="student-info">

<div class="info-item">

<strong>
Student Name
</strong>

<?php echo htmlspecialchars($studentName); ?>

</div>


<div class="info-item">

<strong>
Roll Number
</strong>

<?php echo htmlspecialchars($rollNo); ?>

</div>


<div class="info-item">

<strong>
Portal
</strong>

CampusConnect Student ERP

</div>

</div>


<!-- ASSIGNMENTS -->

<?php

if(
    $assignmentQuery &&
    mysqli_num_rows($assignmentQuery) > 0
){

?>

<div class="assignment-grid">

<?php

while($row = mysqli_fetch_assoc($assignmentQuery)){

    $dueDate = $row['due_date'];

    $today = date('Y-m-d');

    if($dueDate < $today){

        $statusText = "⚠️ Overdue";
        $statusClass = "due";

    }
    elseif($dueDate == $today){

        $statusText = "🔥 Due Today";
        $statusClass = "today";

    }
    else{

        $statusText = "✅ Upcoming";
        $statusClass = "upcoming";

    }

?>

<div class="assignment-card">


<!-- SUBJECT -->

<span class="subject">

📚

<?php

echo htmlspecialchars(
    $row['subject_code']
);

?>

<?php

if(!empty($row['subject_name'])){

    echo " - " .
    htmlspecialchars(
        $row['subject_name']
    );

}

?>

</span>


<!-- TITLE -->

<h2>

<?php

echo htmlspecialchars(
    $row['title']
);

?>

</h2>


<!-- DESCRIPTION -->

<div class="description">

<b>
Description
</b>

<p>

<?php

echo nl2br(
    htmlspecialchars(
        $row['description']
    )
);

?>

</p>

</div>


<!-- DETAILS -->

<div class="details">


<p>

👨‍🏫

<b>
Teacher:
</b>

<?php

echo htmlspecialchars(
    $row['teacher_name']
    ?? 'Not Available'
);

?>

</p>


<p>

📅

<b>
Due Date:
</b>

<?php

echo htmlspecialchars(
    $row['due_date']
);

?>

</p>


<p>

<span class="status <?php echo $statusClass; ?>">

<?php

echo $statusText;

?>

</span>

</p>


</div>


</div>


<?php

}

?>

</div>


<?php

}else{

?>


<!-- EMPTY -->

<div class="empty">

<div class="empty-icon">
📭
</div>

<h2>
No Assignments Available
</h2>

<p>
There are currently no assignments available in CampusConnect.
</p>

</div>


<?php

}

?>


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
