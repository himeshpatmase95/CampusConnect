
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


/* ==============================
   CHECK REQUIRED DATA
============================== */

$subject_id = isset($_GET['subject_id'])
    ? intval($_GET['subject_id'])
    : 0;

$date = isset($_GET['date'])
    ? trim($_GET['date'])
    : '';

$specialization = isset($_GET['specialization'])
    ? trim($_GET['specialization'])
    : '';


if($subject_id <= 0 || empty($date) || empty($specialization)){

    die("
        <div style='
            font-family:Arial;
            padding:40px;
            text-align:center;
        '>
            <h2 style='color:#c62828;'>
                Required attendance data missing!
            </h2>

            <p>
                Please go back and select Subject,
                Date and Specialization.
            </p>

            <a
                href='../teacher/attendance.php'
                style='
                    display:inline-block;
                    margin-top:15px;
                    padding:10px 18px;
                    background:#123b7a;
                    color:white;
                    text-decoration:none;
                    border-radius:5px;
                '
            >
                ← Back to Attendance
            </a>
        </div>
    ");

}


/* ==============================
   GET SUBJECT
============================== */

$subject_id_safe = intval($subject_id);

$subjectQuery = mysqli_query($conn,"
    SELECT *
    FROM subjects
    WHERE id='$subject_id_safe'
    LIMIT 1
");

if(!$subjectQuery){
    die("Database Error: ".mysqli_error($conn));
}

$subject = mysqli_fetch_assoc($subjectQuery);

if(!$subject){
    die("Invalid subject selected.");
}


/* ==============================
   SUBJECT DETAILS
============================== */

$subjectCode = $subject['subject_code'] ?? '';

$subjectName = $subject['subject_name'] ?? '';

$subjectSpecialization =
    trim($subject['specialization'] ?? 'Common');


/* ==============================
   GET STUDENTS
============================== */

$students = false;


/*
   COMMON SUBJECT
   ------------------------------
   Show AI & ML + Data Science
*/

if(strtolower($specialization) === 'common'){

    $students = mysqli_query($conn,"

        SELECT
            id,
            roll_no,
            student_name,
            specialization

        FROM students

        WHERE
            specialization='AI & ML'
            OR specialization='Data Science'

        ORDER BY roll_no ASC

    ");

}


/*
   SPECIFIC SPECIALIZATION
*/

else{

    $specializationSafe =
        mysqli_real_escape_string(
            $conn,
            $specialization
        );

    $students = mysqli_query($conn,"

        SELECT
            id,
            roll_no,
            student_name,
            specialization

        FROM students

        WHERE specialization='$specializationSafe'

        ORDER BY roll_no ASC

    ");

}


if(!$students){

    die(
        "Student Database Error: "
        .mysqli_error($conn)
    );

}

?>

<!DOCTYPE html>

<html>

<head>

<title>
Attendance Sheet | CampusConnect - JDCOEM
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

    background:#f5f7fb;

    color:#222;

}


/* ==============================
   COLLEGE HEADER
============================== */

.college-header{

    background:#ffffff;

    border-bottom:
        1px solid #ddd;

    padding:
        12px 5%;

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

    margin:
        4px 0 0;

    color:#777;

    font-size:13px;

}


/* ==============================
   NAVBAR
============================== */

.navbar{

    background:#123b7a;

    color:white;

    padding:
        14px 5%;

    display:flex;

    justify-content:space-between;

    align-items:center;

}

.brand{

    font-size:19px;

    font-weight:bold;

}

.teacher{

    font-size:14px;

}

.logout{

    display:inline-block;

    margin-left:12px;

    padding:
        8px 14px;

    background:#c62828;

    color:white;

    text-decoration:none;

    border-radius:4px;

    font-size:13px;

    font-weight:bold;

}


/* ==============================
   CONTAINER
============================== */

.container{

    width:94%;

    max-width:1200px;

    margin:
        30px auto;

}


/* ==============================
   TITLE
============================== */

.page-title{

    background:white;

    padding:22px;

    border-radius:8px;

    box-shadow:
        0 2px 8px rgba(0,0,0,.07);

    border-left:
        5px solid #123b7a;

    margin-bottom:20px;

}

.page-title h1{

    margin:
        0 0 10px;

    color:#123b7a;

    font-size:24px;

}

.page-title p{

    margin:5px 0;

    color:#666;

}


/* ==============================
   INFO
============================== */

.info-grid{

    display:grid;

    grid-template-columns:
        repeat(4,1fr);

    gap:15px;

    margin-bottom:20px;

}

.info-box{

    background:white;

    padding:15px;

    border-radius:7px;

    box-shadow:
        0 2px 7px rgba(0,0,0,.06);

    border-top:
        3px solid #123b7a;

}

.info-box small{

    display:block;

    color:#777;

    margin-bottom:5px;

}

.info-box strong{

    color:#123b7a;

}


/* ==============================
   COUNTER
============================== */

.counter{

    background:white;

    padding:18px;

    border-radius:8px;

    box-shadow:
        0 2px 7px rgba(0,0,0,.06);

    margin-bottom:20px;

    font-size:16px;

    font-weight:bold;

}

.present-count{

    color:#198754;

}

.absent-count{

    color:#c62828;

}


/* ==============================
   TOP BUTTONS
============================== */

.actions{

    background:white;

    padding:15px;

    border-radius:8px;

    box-shadow:
        0 2px 7px rgba(0,0,0,.06);

    margin-bottom:20px;

}

.action-btn{

    border:none;

    padding:
        10px 16px;

    border-radius:5px;

    color:white;

    font-weight:bold;

    cursor:pointer;

    margin-right:8px;

}

.present-all{

    background:#198754;

}

.absent-all{

    background:#c62828;

}


/* ==============================
   TABLE
============================== */

.table-card{

    background:white;

    padding:15px;

    border-radius:8px;

    box-shadow:
        0 2px 8px rgba(0,0,0,.07);

    overflow-x:auto;

}

table{

    width:100%;

    border-collapse:collapse;

    min-width:750px;

}

th{

    background:#123b7a;

    color:white;

    padding:13px;

    text-align:center;

}

td{

    padding:11px;

    text-align:center;

    border-bottom:
        1px solid #e5e5e5;

}

tr:hover{

    background:#f7f9fc;

}


/* ==============================
   RADIO
============================== */

input[type="radio"]{

    width:18px;

    height:18px;

    cursor:pointer;

}


/* ==============================
   SAVE BUTTON
============================== */

.save-area{

    text-align:center;

    margin-top:20px;

}

.save-btn{

    border:none;

    background:#123b7a;

    color:white;

    padding:
        13px 30px;

    border-radius:5px;

    font-size:15px;

    font-weight:bold;

    cursor:pointer;

}

.save-btn:hover{

    background:#0d2d60;

}


/* ==============================
   EMPTY
============================== */

.empty{

    background:white;

    padding:50px;

    text-align:center;

    border-radius:8px;

    box-shadow:
        0 2px 8px rgba(0,0,0,.07);

}

.empty h2{

    color:#c62828;

}


/* ==============================
   BACK
============================== */

.back{

    display:inline-block;

    margin-top:20px;

    color:#123b7a;

    text-decoration:none;

    font-weight:bold;

}


/* ==============================
   MOBILE
============================== */

@media(max-width:850px){

    .info-grid{

        grid-template-columns:
            repeat(2,1fr);

    }

}

@media(max-width:600px){

    .college-header{

        padding:
            10px 15px;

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

    .teacher{

        margin-top:8px;

    }

    .container{

        width:95%;

    }

    .info-grid{

        grid-template-columns:1fr;

    }

    .action-btn{

        width:100%;

        margin:
            5px 0;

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

<div class="teacher">

👨‍🏫
<?php
echo htmlspecialchars(
    $_SESSION['name'] ?? 'Teacher'
);
?>

<a
href="../logout.php"
class="logout"
>
Logout
</a>

</div>

</div>


<div class="container">


<!-- ==============================
     TITLE
============================== -->

<div class="page-title">

<h1>
📅 Student Attendance
</h1>

<p>
Mark attendance for the selected subject and date.
</p>

</div>


<!-- ==============================
     INFORMATION
============================== -->

<div class="info-grid">

<div class="info-box">

<small>
Subject Code
</small>

<strong>
<?php
echo htmlspecialchars($subjectCode);
?>
</strong>

</div>


<div class="info-box">

<small>
Subject
</small>

<strong>
<?php
echo htmlspecialchars($subjectName);
?>
</strong>

</div>


<div class="info-box">

<small>
Specialization
</small>

<strong>
<?php
echo htmlspecialchars($specialization);
?>
</strong>

</div>


<div class="info-box">

<small>
Date
</small>

<strong>
<?php
echo htmlspecialchars($date);
?>
</strong>

</div>

</div>


<?php

$studentCount =
    mysqli_num_rows($students);

if($studentCount > 0){

?>


<!-- ==============================
     COUNTER
============================== -->

<div class="counter">

🟢 Present:
<span
class="present-count"
id="presentCount"
>
0
</span>

&nbsp;&nbsp;&nbsp;

🔴 Absent:
<span
class="absent-count"
id="absentCount"
>
<?php
echo $studentCount;
?>
</span>

&nbsp;&nbsp;&nbsp;

👨‍🎓 Total:
<span id="totalCount">
<?php
echo $studentCount;
?>
</span>

</div>


<!-- ==============================
     QUICK ACTIONS
============================== -->

<div class="actions">

<button
type="button"
class="action-btn present-all"
onclick="selectAllPresent()"
>
✅ Select All Present
</button>

<button
type="button"
class="action-btn absent-all"
onclick="selectAllAbsent()"
>
❌ Select All Absent
</button>

</div>


<!-- ==============================
     ATTENDANCE FORM
============================== -->

<form
action="../teacher/save_attendance.php"
method="POST"
>


<input
type="hidden"
name="date"
value="<?php echo htmlspecialchars($date); ?>"
>

<input
type="hidden"
name="subject_id"
value="<?php echo intval($subject_id); ?>"
>

<input
type="hidden"
name="specialization"
value="<?php echo htmlspecialchars($specialization); ?>"
>


<!-- ==============================
     TABLE
============================== -->

<div class="table-card">

<table>

<thead>

<tr>

<th>
#
</th>

<th>
Roll No
</th>

<th>
Student Name
</th>

<th>
Specialization
</th>

<th>
Present
</th>

<th>
Absent
</th>

</tr>

</thead>


<tbody>

<?php

$count = 1;

while(
    $student =
    mysqli_fetch_assoc($students)
){

    $studentId =
        intval($student['id']);

?>

<tr>

<td>
<?php
echo $count++;
?>
</td>

<td>

<strong>
<?php
echo htmlspecialchars(
    $student['roll_no']
);
?>
</strong>

</td>

<td>

<?php
echo htmlspecialchars(
    $student['student_name']
);
?>

</td>

<td>

<?php
echo htmlspecialchars(
    $student['specialization']
);
?>

</td>


<td>

<input
type="radio"
class="present"
name="attendance[<?php echo $studentId; ?>]"
value="Present"
>

</td>


<td>

<input
type="radio"
class="absent"
name="attendance[<?php echo $studentId; ?>]"
value="Absent"
checked
>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>


<!-- ==============================
     SAVE
============================== -->

<div class="save-area">

<button
type="submit"
class="save-btn"
>
💾 Save Attendance
</button>

</div>


</form>


<?php

}else{

?>


<!-- ==============================
     NO STUDENTS
============================== -->

<div class="empty">

<h2>
📭 No Students Found
</h2>

<p>
No students were found for
<strong>
<?php
echo htmlspecialchars(
    $specialization
);
?>
</strong>.
</p>

<p>
Please check the student's specialization
in the database.
</p>

</div>


<?php

}

?>


<a
href="../teacher/attendance.php"
class="back"
>
← Back to Attendance
</a>


</div>


<script>

/* ==============================
   UPDATE COUNTERS
============================== */

function updateCount(){

    const present =
        document.querySelectorAll(
            ".present:checked"
        ).length;

    const absent =
        document.querySelectorAll(
            ".absent:checked"
        ).length;

    document.getElementById(
        "presentCount"
    ).innerText = present;

    document.getElementById(
        "absentCount"
    ).innerText = absent;

    document.getElementById(
        "totalCount"
    ).innerText =
        present + absent;

}


/* ==============================
   SELECT ALL PRESENT
============================== */

function selectAllPresent(){

    document.querySelectorAll(
        ".present"
    ).forEach(function(radio){

        radio.checked = true;

    });

    updateCount();

}


/* ==============================
   SELECT ALL ABSENT
============================== */

function selectAllAbsent(){

    document.querySelectorAll(
        ".absent"
    ).forEach(function(radio){

        radio.checked = true;

    });

    updateCount();

}


/* ==============================
   RADIO CHANGE
============================== */

document.querySelectorAll(
    "input[type='radio']"
).forEach(function(radio){

    radio.addEventListener(
        "change",
        updateCount
    );

});


updateCount();

</script>


</body>

</html>

