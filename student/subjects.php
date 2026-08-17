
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

$userName = $user['full_name'];


/* ==============================
   GET STUDENT RECORD
============================== */

$userNameSafe = mysqli_real_escape_string(
    $conn,
    $userName
);

$studentQuery = mysqli_query($conn,"
    SELECT *
    FROM students
    WHERE student_name='$userNameSafe'
    LIMIT 1
");

if(!$studentQuery){

    die("Student Database Error: ".mysqli_error($conn));

}

$student = mysqli_fetch_assoc($studentQuery);

if(!$student){

    die("
        <div style='
            font-family:Arial;
            padding:40px;
            text-align:center;
        '>

        <h2>Student record not found.</h2>

        <p>
        Login user exists, but corresponding student record was not found.
        </p>

        </div>
    ");

}


/* ==============================
   STUDENT INFORMATION
============================== */

$studentName =
    $student['student_name']
    ?? $userName;

$specialization =
    $student['specialization']
    ?? '-';

$semester =
    $student['semester']
    ?? '-';

$rollNo =
    $student['roll_no']
    ?? '-';


/* ==============================
   GET SUBJECTS
   SPECIALIZATION + COMMON
============================== */

$specializationSafe =
    mysqli_real_escape_string(
        $conn,
        $specialization
    );


$subjectQuery = mysqli_query($conn,"

    SELECT *

    FROM subjects

    WHERE
        specialization='$specializationSafe'
        OR specialization='Common'

    ORDER BY

        CASE

            WHEN specialization='$specializationSafe'
                THEN 1

            WHEN specialization='Common'
                THEN 2

            ELSE 3

        END,

        subject_code ASC

");


if(!$subjectQuery){

    die(
        "Subject Database Error: "
        . mysqli_error($conn)
    );

}

?>

<!DOCTYPE html>

<html>

<head>

<title>My Subjects | CampusConnect - JDCOEM</title>

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>


<style>

/* ==============================
   GLOBAL
============================== */

*{
    box-sizing:border-box;
}

body{

    margin:0;

    font-family:Arial, Helvetica, sans-serif;

    background:#f5f7fb;

    color:#222;

}


/* ==============================
   COLLEGE HEADER
============================== */

.college-header{

    background:white;

    border-bottom:1px solid #ddd;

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


/* ==============================
   CONTAINER
============================== */

.container{

    width:92%;

    max-width:1100px;

    margin:30px auto;

}


/* ==============================
   PAGE HEADER
============================== */

.page-header{

    background:white;

    padding:25px;

    border-radius:8px;

    box-shadow:0 2px 8px rgba(0,0,0,.08);

    border-top:5px solid #123b7a;

    margin-bottom:22px;

}

.page-header h1{

    margin:0;

    color:#123b7a;

    font-size:26px;

}

.page-header p{

    margin:8px 0 0;

    color:#666;

    font-size:14px;

}


/* ==============================
   STUDENT INFO
============================== */

.student-info{

    display:grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap:15px;

    margin-bottom:22px;

}

.info-box{

    background:white;

    padding:17px;

    border-radius:8px;

    box-shadow:0 2px 8px rgba(0,0,0,.07);

}

.info-label{

    font-size:12px;

    color:#777;

    margin-bottom:7px;

    text-transform:uppercase;

    font-weight:bold;

}

.info-value{

    color:#123b7a;

    font-size:16px;

    font-weight:bold;

}


/* ==============================
   SPECIALIZATION COLORS
============================== */

.ai{

    color:#6f42c1;

}

.ds{

    color:#198754;

}

.common{

    color:#f08c00;

}


/* ==============================
   SUBJECT CARD
============================== */

.subject-card{

    background:white;

    border-radius:8px;

    padding:22px;

    box-shadow:0 2px 8px rgba(0,0,0,.08);

}

.subject-card-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:18px;

}

.subject-card-header h2{

    margin:0;

    color:#123b7a;

    font-size:21px;

}

.subject-count{

    background:#eef4ff;

    color:#123b7a;

    padding:7px 12px;

    border-radius:20px;

    font-size:12px;

    font-weight:bold;

}


/* ==============================
   TABLE
============================== */

.table-wrapper{

    overflow-x:auto;

}

table{

    width:100%;

    border-collapse:collapse;

    min-width:700px;

}

thead th{

    background:#123b7a;

    color:white;

    padding:14px 12px;

    text-align:center;

    font-size:13px;

}

tbody td{

    padding:14px 12px;

    border-bottom:1px solid #eee;

    text-align:center;

    font-size:14px;

}

tbody tr{

    transition:.15s;

}

tbody tr:hover{

    background:#f5f8ff;

}

.subject-number{

    color:#777;

    font-weight:bold;

}

.subject-code{

    color:#123b7a;

    font-weight:bold;

}


/* ==============================
   SPECIALIZATION BADGE
============================== */

.spec-badge{

    display:inline-block;

    padding:6px 11px;

    border-radius:20px;

    font-size:12px;

    font-weight:bold;

}

.spec-ai{

    background:#eee5ff;

    color:#6f42c1;

}

.spec-ds{

    background:#e2f5ea;

    color:#198754;

}

.spec-common{

    background:#fff3cd;

    color:#856404;

}


/* ==============================
   TYPE BADGE
============================== */

.type-badge{

    display:inline-block;

    padding:6px 11px;

    border-radius:20px;

    background:#eef4ff;

    color:#123b7a;

    font-size:11px;

    font-weight:bold;

}


/* ==============================
   EMPTY
============================== */

.empty{

    text-align:center;

    padding:55px 20px;

}

.empty-icon{

    font-size:55px;

    margin-bottom:10px;

}

.empty h3{

    margin:5px 0;

    color:#123b7a;

}

.empty p{

    color:#777;

}


/* ==============================
   BACK BUTTON
============================== */

.back-btn{

    display:inline-block;

    margin-top:22px;

    padding:11px 18px;

    background:#123b7a;

    color:white;

    text-decoration:none;

    border-radius:5px;

    font-weight:bold;

}

.back-btn:hover{

    background:#0d2d60;

}


/* ==============================
   MOBILE
============================== */

@media(max-width:800px){

    .student-info{

        grid-template-columns:
            repeat(2, 1fr);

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

    .page-header{

        padding:20px;

    }

    .student-info{

        grid-template-columns:1fr;

    }

    .subject-card{

        padding:15px;

    }

    .subject-card-header{

        display:block;

    }

    .subject-count{

        display:inline-block;

        margin-top:10px;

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

<div class="student-name">

👨‍🎓
<?php

echo htmlspecialchars(
    $studentName
);

?>

</div>

</div>


<!-- ==============================
     MAIN CONTAINER
============================== -->

<div class="container">


<!-- PAGE HEADER -->

<div class="page-header">

<h1>
📚 My Subjects
</h1>

<p>
View all subjects assigned to your specialization and common subjects.
</p>

</div>


<!-- ==============================
     STUDENT INFORMATION
============================== -->

<div class="student-info">


<div class="info-box">

<div class="info-label">
Student
</div>

<div class="info-value">

<?php

echo htmlspecialchars(
    $studentName
);

?>

</div>

</div>


<div class="info-box">

<div class="info-label">
Roll Number
</div>

<div class="info-value">

<?php

echo htmlspecialchars(
    $rollNo
);

?>

</div>

</div>


<div class="info-box">

<div class="info-label">
Specialization
</div>

<div class="info-value">

<?php

$specLower =
    strtolower(
        trim(
            $specialization
        )
    );


if($specLower == 'ai & ml'){

    echo '<span class="ai">AI & ML</span>';

}elseif($specLower == 'data science'){

    echo '<span class="ds">Data Science</span>';

}else{

    echo '<span class="common">'
        .htmlspecialchars($specialization)
        .'</span>';

}

?>

</div>

</div>


<div class="info-box">

<div class="info-label">
Semester
</div>

<div class="info-value">

<?php

echo htmlspecialchars(
    $semester
);

?>

</div>

</div>


</div>


<!-- ==============================
     SUBJECT LIST
============================== -->

<div class="subject-card">


<div class="subject-card-header">

<h2>
📖 Subject List
</h2>

<span class="subject-count">

<?php

echo mysqli_num_rows(
    $subjectQuery
);

?>

 Subjects

</span>

</div>


<?php

if(mysqli_num_rows($subjectQuery) > 0){

?>


<div class="table-wrapper">

<table>

<thead>

<tr>

<th>
#
</th>

<th>
Subject Code
</th>

<th>
Subject Name
</th>

<th>
Specialization
</th>

<th>
Type
</th>

</tr>

</thead>


<tbody>


<?php

$count = 1;

while(
    $subject =
    mysqli_fetch_assoc(
        $subjectQuery
    )
){

    $subjectSpec =
        $subject['specialization']
        ?? '-';

    $subjectSpecLower =
        strtolower(
            trim(
                $subjectSpec
            )
        );

?>


<tr>


<td class="subject-number">

<?php

echo $count++;

?>

</td>


<td class="subject-code">

<?php

echo htmlspecialchars(
    $subject['subject_code']
);

?>

</td>


<td>

<?php

echo htmlspecialchars(
    $subject['subject_name']
);

?>

</td>


<td>


<?php

if($subjectSpecLower == 'ai & ml'){

?>

<span class="spec-badge spec-ai">
AI & ML
</span>

<?php

}elseif($subjectSpecLower == 'data science'){

?>

<span class="spec-badge spec-ds">
Data Science
</span>

<?php

}else{

?>

<span class="spec-badge spec-common">

<?php

echo htmlspecialchars(
    $subjectSpec
);

?>

</span>

<?php

}

?>


</td>


<td>

<?php

if($subjectSpecLower == 'common'){

?>

<span class="spec-badge spec-common">

COMMON

</span>

<?php

}else{

?>

<span class="type-badge">

MY SPECIALIZATION

</span>

<?php

}

?>

</td>


</tr>


<?php

}

?>


</tbody>

</table>

</div>


<?php

}else{

?>


<div class="empty">

<div class="empty-icon">
📭
</div>

<h3>
No Subjects Found
</h3>

<p>
No subjects are currently assigned to your specialization.
</p>

</div>


<?php

}

?>


<a
href="dashboard.php"
class="back-btn"
>

⬅ Back to Student Dashboard

</a>


</div>


</div>


</body>

</html>

