
<?php

session_start();
include("../config/config.php");


/* ==========================================
   CHECK LOGIN
========================================== */

if(!isset($_SESSION['id'])){

    header("Location: ../login.php");

    exit();

}


/* ==========================================
   GET STUDENT ID
========================================== */

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){

    die("
        <h2 style='font-family:Arial;text-align:center;margin-top:50px;'>
        Invalid Student ID
        </h2>
    ");

}

$studentId = intval($_GET['id']);


/* ==========================================
   GET STUDENT
========================================== */

$studentQuery = mysqli_query($conn,"
    SELECT *
    FROM students
    WHERE id='$studentId'
    LIMIT 1
");


if(!$studentQuery){

    die(
        "Database Error: " .
        mysqli_error($conn)
    );

}


$student = mysqli_fetch_assoc($studentQuery);


if(!$student){

    die("
        <div style='
            font-family:Arial;
            text-align:center;
            margin-top:50px;
        '>

            <h2>Student Not Found</h2>

            <p>
            The requested student record does not exist.
            </p>

            <a href='students.php'>
            ← Back to Student List
            </a>

        </div>
    ");

}


/* ==========================================
   STUDENT DATA
========================================== */

$abcId =
    $student['student_id'] ?? '-';

$rollNo =
    $student['roll_no'] ?? '-';

$studentName =
    $student['student_name'] ?? '-';

$email =
    $student['email'] ?? '-';

$mobile =
    $student['mobile'] ?? '-';

$specialization =
    $student['specialization'] ?? '-';

$semester =
    $student['semester'] ?? '-';

$division =
    $student['division'] ?? '-';

$status =
    $student['status'] ?? 'Active';


/* ==========================================
   ATTENDANCE
========================================== */

$present = 0;

$absent = 0;

$totalAttendance = 0;

$attendancePercentage = 0;


/* Check attendance table */

$tableCheck = mysqli_query(
    $conn,
    "SHOW TABLES LIKE 'attendance'"
);


if(
    $tableCheck &&
    mysqli_num_rows($tableCheck) > 0
){

    $rollNoSafe =
        mysqli_real_escape_string(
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


    if($attendanceQuery){

        $attendanceData =
            mysqli_fetch_assoc(
                $attendanceQuery
            );


        $totalAttendance =
            intval(
                $attendanceData['total'] ?? 0
            );


        $present =
            intval(
                $attendanceData['present'] ?? 0
            );


        $absent =
            intval(
                $attendanceData['absent'] ?? 0
            );


        if($totalAttendance > 0){

            $attendancePercentage =
                round(
                    ($present / $totalAttendance) * 100
                );

        }

    }

}


/* ==========================================
   SUBJECT COUNT
========================================== */

$subjectCount = 0;

$tableCheck = mysqli_query(
    $conn,
    "SHOW TABLES LIKE 'subjects'"
);


if(
    $tableCheck &&
    mysqli_num_rows($tableCheck) > 0
){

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
            mysqli_fetch_assoc(
                $subjectQuery
            );


        $subjectCount =
            intval(
                $subjectData['total'] ?? 0
            );

    }

}

?>

<!DOCTYPE html>

<html>

<head>

<title>
Student Profile - CampusConnect | JDCOEM
</title>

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

    font-family:
    Arial,
    Helvetica,
    sans-serif;

    background:#f4f6fa;

    color:#222;
}


/* ==========================================
   COLLEGE HEADER
========================================== */

.college-header{

    background:#ffffff;

    padding:12px 5%;

    display:flex;

    align-items:center;

    justify-content:space-between;

    border-bottom:1px solid #ddd;
}


.college-left{

    display:flex;

    align-items:center;

    gap:15px;
}


.college-logo{

    width:68px;

    height:68px;

    object-fit:contain;
}


.college-info h2{

    margin:0;

    color:#123b7a;

    font-size:21px;
}


.college-info p{

    margin:5px 0 0;

    color:#777;

    font-size:13px;
}


.college-right{

    color:#123b7a;

    font-size:13px;

    font-weight:bold;
}


/* ==========================================
   NAVBAR
========================================== */

.navbar{

    background:#123b7a;

    color:white;

    padding:0 5%;

    min-height:58px;

    display:flex;

    justify-content:space-between;

    align-items:center;
}


.brand{

    font-size:20px;

    font-weight:bold;
}


.nav-right{

    display:flex;

    align-items:center;

    gap:18px;
}


.logout{

    text-decoration:none;

    color:white;

    background:#c62828;

    padding:8px 15px;

    border-radius:4px;

    font-size:13px;

    font-weight:bold;
}


.logout:hover{

    background:#a91f1f;
}


/* ==========================================
   CONTAINER
========================================== */

.container{

    width:94%;

    max-width:1200px;

    margin:30px auto;
}


/* ==========================================
   PROFILE HEADER
========================================== */

.profile-header{

    background:white;

    padding:30px;

    border-radius:8px;

    margin-bottom:20px;

    border-left:5px solid #123b7a;

    box-shadow:
    0 2px 8px rgba(0,0,0,.07);

    display:flex;

    align-items:center;

    gap:25px;
}


.profile-avatar{

    width:90px;

    height:90px;

    border-radius:50%;

    background:#eef4ff;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:45px;

    border:3px solid #dbe7ff;
}


.profile-header h1{

    margin:0 0 8px;

    color:#123b7a;

    font-size:27px;
}


.profile-header p{

    margin:4px 0;

    color:#666;

    font-size:14px;
}


.status{

    display:inline-block;

    margin-top:8px;

    padding:5px 12px;

    background:#198754;

    color:white;

    border-radius:20px;

    font-size:12px;

    font-weight:bold;
}


/* ==========================================
   STAT CARDS
========================================== */

.stats{

    display:grid;

    grid-template-columns:
    repeat(3,1fr);

    gap:20px;

    margin-bottom:20px;
}


.stat-card{

    background:white;

    padding:22px;

    border-radius:8px;

    text-align:center;

    box-shadow:
    0 2px 8px rgba(0,0,0,.07);

    border-top:4px solid #123b7a;
}


.stat-icon{

    font-size:30px;

    margin-bottom:8px;
}


.stat-card h2{

    margin:5px 0;

    color:#123b7a;

    font-size:28px;
}


.stat-card p{

    margin:0;

    color:#666;

    font-size:13px;
}


/* ==========================================
   INFORMATION CARD
========================================== */

.info-card{

    background:white;

    padding:25px;

    border-radius:8px;

    box-shadow:
    0 2px 8px rgba(0,0,0,.07);

    margin-bottom:20px;
}


.info-card h2{

    margin:0 0 20px;

    color:#123b7a;

    font-size:21px;

    border-bottom:1px solid #eee;

    padding-bottom:12px;
}


.info-grid{

    display:grid;

    grid-template-columns:
    repeat(2,1fr);

    gap:0;
}


.info-item{

    padding:15px;

    border-bottom:1px solid #eee;
}


.info-label{

    display:block;

    color:#777;

    font-size:12px;

    margin-bottom:5px;

    font-weight:bold;

    text-transform:uppercase;
}


.info-value{

    color:#222;

    font-size:15px;

    font-weight:500;
}


/* ==========================================
   ATTENDANCE
========================================== */

.attendance-card{

    background:white;

    padding:25px;

    border-radius:8px;

    box-shadow:
    0 2px 8px rgba(0,0,0,.07);

    margin-bottom:20px;
}


.attendance-card h2{

    margin:0 0 20px;

    color:#123b7a;
}


.attendance-progress{

    background:#e9ecef;

    height:12px;

    border-radius:10px;

    overflow:hidden;

    margin:12px 0 18px;
}


.progress-bar{

    height:100%;

    background:#198754;

    border-radius:10px;

}


.attendance-details{

    display:flex;

    gap:30px;

    flex-wrap:wrap;

    color:#555;

    font-size:14px;
}


.present{

    color:#198754;

    font-weight:bold;
}


.absent{

    color:#dc3545;

    font-weight:bold;
}


/* ==========================================
   BUTTONS
========================================== */

.actions{

    display:flex;

    gap:12px;

    flex-wrap:wrap;

    margin-top:20px;
}


.btn{

    display:inline-block;

    padding:11px 20px;

    border-radius:5px;

    text-decoration:none;

    color:white;

    font-size:14px;

    font-weight:bold;
}


.back-btn{

    background:#123b7a;
}


.back-btn:hover{

    background:#0d2d60;
}


.attendance-btn{

    background:#198754;
}


.attendance-btn:hover{

    background:#157347;
}


/* ==========================================
   FOOTER
========================================== */

.footer{

    margin-top:40px;

    background:#123b7a;

    color:white;

    text-align:center;

    padding:22px 15px;

    font-size:13px;

    line-height:1.8;
}


.footer strong{

    font-size:15px;
}


.footer .tagline{

    color:#dbe7ff;
}


/* ==========================================
   MOBILE
========================================== */

@media(max-width:750px){

    .college-header{

        padding:10px 15px;
    }


    .college-logo{

        width:52px;

        height:52px;
    }


    .college-info h2{

        font-size:16px;
    }


    .college-info p{

        font-size:11px;
    }


    .college-right{

        display:none;
    }


    .navbar{

        padding:12px 15px;

        display:block;

        text-align:center;
    }


    .nav-right{

        margin-top:10px;

        justify-content:center;
    }


    .profile-header{

        display:block;

        text-align:center;
    }


    .profile-avatar{

        margin:0 auto 15px;
    }


    .stats{

        grid-template-columns:1fr;
    }


    .info-grid{

        grid-template-columns:1fr;
    }


    .container{

        width:94%;
    }

}

</style>

</head>


<body>


<!-- ==========================================
     COLLEGE HEADER
========================================== -->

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



<!-- ==========================================
     NAVBAR
========================================== -->

<div class="navbar">


<div class="brand">

🎓 CampusConnect

</div>


<div class="nav-right">

<a
href="../logout.php"
class="logout"
>

Logout

</a>

</div>


</div>



<!-- ==========================================
     MAIN CONTAINER
========================================== -->

<div class="container">



<!-- ==========================================
     PROFILE HEADER
========================================== -->

<div class="profile-header">


<div class="profile-avatar">

👨‍🎓

</div>


<div>

<h1>

<?php

echo htmlspecialchars(
    $studentName
);

?>

</h1>


<p>

🎓 Roll No:

<strong>

<?php

echo htmlspecialchars(
    $rollNo
);

?>

</strong>

</p>


<p>

📚

<?php

echo htmlspecialchars(
    $specialization
);

?>

&nbsp; | &nbsp;

Semester

<?php

echo htmlspecialchars(
    $semester
);

?>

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



<!-- ==========================================
     STATISTICS
========================================== -->

<div class="stats">


<div class="stat-card">

<div class="stat-icon">
📅
</div>


<h2>

<?php

echo $attendancePercentage;

?>%

</h2>


<p>
Attendance
</p>

</div>



<div class="stat-card">

<div class="stat-icon">
📚
</div>


<h2>

<?php

echo $subjectCount;

?>

</h2>


<p>
Subjects
</p>

</div>



<div class="stat-card">

<div class="stat-icon">
🆔
</div>


<h2>

<?php

echo htmlspecialchars(
    $abcId
);

?>

</h2>


<p>
ABC ID
</p>

</div>


</div>



<!-- ==========================================
     STUDENT INFORMATION
========================================== -->

<div class="info-card">


<h2>
👤 Student Information
</h2>


<div class="info-grid">



<div class="info-item">

<span class="info-label">
ABC ID
</span>

<div class="info-value">

<?php

echo htmlspecialchars(
    $abcId
);

?>

</div>

</div>



<div class="info-item">

<span class="info-label">
Roll Number
</span>

<div class="info-value">

<?php

echo htmlspecialchars(
    $rollNo
);

?>

</div>

</div>



<div class="info-item">

<span class="info-label">
Student Name
</span>

<div class="info-value">

<?php

echo htmlspecialchars(
    $studentName
);

?>

</div>

</div>



<div class="info-item">

<span class="info-label">
Email
</span>

<div class="info-value">

<?php

echo htmlspecialchars(
    $email
);

?>

</div>

</div>



<div class="info-item">

<span class="info-label">
Mobile
</span>

<div class="info-value">

<?php

echo htmlspecialchars(
    $mobile
);

?>

</div>

</div>



<div class="info-item">

<span class="info-label">
Specialization
</span>

<div class="info-value">

<?php

echo htmlspecialchars(
    $specialization
);

?>

</div>

</div>



<div class="info-item">

<span class="info-label">
Semester
</span>

<div class="info-value">

<?php

echo htmlspecialchars(
    $semester
);

?>

</div>

</div>



<div class="info-item">

<span class="info-label">
Division
</span>

<div class="info-value">

<?php

echo htmlspecialchars(
    $division
);

?>

</div>

</div>



<div class="info-item">

<span class="info-label">
Status
</span>

<div class="info-value">

<?php

echo htmlspecialchars(
    $status
);

?>

</div>

</div>


</div>

</div>



<!-- ==========================================
     ATTENDANCE
========================================== -->

<div class="attendance-card">


<h2>
📅 Attendance Summary
</h2>


<div>

Attendance:

<strong>

<?php

echo $attendancePercentage;

?>%

</strong>

</div>


<div class="attendance-progress">

<div
class="progress-bar"
style="width:<?php echo $attendancePercentage; ?>%;"
>
</div>

</div>


<div class="attendance-details">


<div>

Total Classes:

<strong>

<?php

echo $totalAttendance;

?>

</strong>

</div>


<div class="present">

Present:

<?php

echo $present;

?>

</div>


<div class="absent">

Absent:

<?php

echo $absent;

?>

</div>


</div>


</div>



<!-- ==========================================
     ACTIONS
========================================== -->

<div class="actions">


<a
href="students.php"
class="btn back-btn"
>

← Back to Student List

</a>


<a
href="attendance.php"
class="btn attendance-btn"
>

📅 Attendance

</a>


</div>



</div>



<!-- ==========================================
     FOOTER
========================================== -->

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


