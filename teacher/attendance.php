
<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$userId = intval($_SESSION['id']);

/* ==============================
   GET LOGGED-IN USER
============================== */

$userQuery = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE id='$userId'
    LIMIT 1
");

if(!$userQuery){
    die("Database Error: " . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($userQuery);

if(!$user){
    die("User account not found.");
}

if(strtolower($user['role'] ?? '') !== 'teacher'){
    die("Access denied. Teacher account required.");
}


/* ==============================
   GET TEACHER DETAILS
============================== */

$userEmail = $user['email'] ?? '';

$emailSafe = mysqli_real_escape_string(
    $conn,
    $userEmail
);

$teacherQuery = mysqli_query($conn,"
    SELECT *
    FROM teachers
    WHERE email='$emailSafe'
    LIMIT 1
");

$teacher = mysqli_fetch_assoc($teacherQuery);

if($teacher){

    $teacherName = trim(
        $teacher['teacher_name'] ?? ''
    );

}else{

    $teacherName = trim(
        $user['full_name'] ?? 'Teacher'
    );

}


/* ==============================
   TEACHER NAME MATCHING
============================== */

if(stripos($teacherName, 'Prof.') === 0){

    $plainTeacherName = trim(
        substr($teacherName, 5)
    );

}else{

    $plainTeacherName = $teacherName;

}

$teacherNameSafe = mysqli_real_escape_string(
    $conn,
    $teacherName
);

$plainTeacherNameSafe = mysqli_real_escape_string(
    $conn,
    $plainTeacherName
);


/* ==============================
   GET ONLY LOGGED-IN TEACHER
   SUBJECTS
============================== */

$subjectsQuery = mysqli_query($conn,"

    SELECT
        id,
        subject_code,
        subject_name,
        specialization,
        type,
        faculty_name

    FROM subjects

    WHERE
        faculty_name='$teacherNameSafe'
        OR faculty_name='$plainTeacherNameSafe'
        OR faculty_name='Prof. $plainTeacherNameSafe'

    ORDER BY subject_code ASC

");

if(!$subjectsQuery){
    die("Database Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Take Attendance | CampusConnect - JDCOEM</title>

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

.teacher{
    font-size:14px;
}

.logout{
    display:inline-block;
    margin-left:12px;
    padding:8px 14px;
    background:#c62828;
    color:white;
    text-decoration:none;
    border-radius:4px;
    font-size:13px;
    font-weight:bold;
}

.logout:hover{
    background:#a91f1f;
}


/* ==============================
   CONTAINER
============================== */

.container{
    width:92%;
    max-width:800px;
    margin:35px auto;
}


/* ==============================
   CARD
============================== */

.card{
    background:white;
    padding:30px;
    border-radius:8px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
    border-top:5px solid #123b7a;
}

.card h1{
    margin:0 0 8px;
    color:#123b7a;
}

.card p{
    color:#666;
    font-size:14px;
}


/* ==============================
   FORM
============================== */

label{
    display:block;
    margin-top:20px;
    margin-bottom:7px;
    font-weight:bold;
    color:#333;
}

select,
input[type="date"],
input[type="text"]{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:14px;
    background:white;
}

select:focus,
input[type="date"]:focus{
    outline:none;
    border-color:#123b7a;
}


/* ==============================
   SPECIALIZATION DISPLAY
============================== */

.specialization-display{
    background:#f5f7fb !important;
    color:#555;
    cursor:not-allowed;
}


/* ==============================
   INFO BOX
============================== */

.info{
    margin-top:20px;
    padding:14px;
    background:#eef4ff;
    border-left:4px solid #123b7a;
    color:#555;
    font-size:13px;
    line-height:1.6;
}


/* ==============================
   BUTTON
============================== */

button{
    width:100%;
    margin-top:25px;
    padding:13px;
    border:none;
    border-radius:5px;
    background:#123b7a;
    color:white;
    font-size:15px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#0d2d60;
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

.back:hover{
    text-decoration:underline;
}


/* ==============================
   NO SUBJECTS
============================== */

.no-subjects{
    padding:15px;
    background:#fff3cd;
    border-left:4px solid #ffc107;
    color:#664d03;
    border-radius:4px;
}


/* ==============================
   MOBILE
============================== */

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

    .college-info p{
        font-size:11px;
    }

    .navbar{
        display:block;
        text-align:center;
    }

    .teacher{
        margin-top:10px;
    }

    .container{
        width:94%;
        margin:20px auto;
    }

    .card{
        padding:20px;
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
<?php echo htmlspecialchars($teacherName); ?>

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

<div class="card">

<h1>
📅 Take Attendance
</h1>

<p>
Select your assigned subject and attendance date.
</p>


<!-- ==============================
     IMPORTANT FORM
============================== -->

<form
action="../admin/attendance_students.php"
method="GET"
>


<!-- ==============================
     SUBJECT
============================== -->

<label>
Select Subject
</label>

<?php if(mysqli_num_rows($subjectsQuery) > 0){ ?>

<select
name="subject_id"
id="subject_id"
required
onchange="updateSpecialization()"
>

<option value="">
-- Select Your Subject --
</option>

<?php

while($subject = mysqli_fetch_assoc($subjectsQuery)){

    $subjectId = intval(
        $subject['id']
    );

    $subjectCode =
        $subject['subject_code'] ?? '';

    $subjectName =
        $subject['subject_name'] ?? '';

    $specialization =
        trim(
            $subject['specialization'] ?? 'Common'
        );

?>

<option
value="<?php echo $subjectId; ?>"
data-specialization="<?php echo htmlspecialchars($specialization); ?>"
>

<?php

echo htmlspecialchars(
    $subjectCode
    . " - "
    . $subjectName
    . " ["
    . $specialization
    . "]"
);

?>

</option>

<?php } ?>

</select>

<?php }else{ ?>

<div class="no-subjects">

⚠️ <strong>No subjects assigned.</strong>

<br>

No subjects were found for
<strong><?php echo htmlspecialchars($teacherName); ?></strong>.

</div>

<?php } ?>


<!-- ==============================
     SPECIALIZATION
============================== -->

<label>
Specialization
</label>

<input
type="text"
id="specializationDisplay"
class="specialization-display"
value="Select a subject first"
readonly
>


<!-- IMPORTANT:
     This hidden field is actually
     submitted to attendance_students.php
-->

<input
type="hidden"
name="specialization"
id="specialization"
value=""
>


<!-- ==============================
     DATE
============================== -->

<label>
Select Date
</label>

<input
type="date"
name="date"
value="<?php echo date('Y-m-d'); ?>"
required
>


<!-- ==============================
     INFO
============================== -->

<div class="info">

<strong>How attendance works:</strong>

<br><br>

1. Select your assigned subject.

<br>

2. The subject specialization will automatically appear.

<br>

3. Select the attendance date.

<br>

4. Click <strong>Continue to Student Attendance</strong>.

<br><br>

For a <strong>Common</strong> subject, students from both
<strong>AI & ML</strong> and
<strong>Data Science</strong>
will be displayed.

</div>


<!-- ==============================
     SUBMIT
============================== -->

<button
type="submit"
>

Continue to Student Attendance →

</button>


</form>


<a
href="dashboard.php"
class="back"
>

⬅ Back to Teacher Dashboard

</a>


</div>

</div>


<script>

function updateSpecialization(){

    const subject =
        document.getElementById("subject_id");

    const display =
        document.getElementById(
            "specializationDisplay"
        );

    const hidden =
        document.getElementById(
            "specialization"
        );

    if(!subject || !subject.value){

        display.value =
            "Select a subject first";

        hidden.value =
            "";

        return;
    }

    const selected =
        subject.options[
            subject.selectedIndex
        ];

    const specialization =
        selected.getAttribute(
            "data-specialization"
        );

    if(specialization){

        display.value =
            specialization;

        hidden.value =
            specialization;

    }else{

        display.value =
            "Common";

        hidden.value =
            "Common";

    }

}

</script>


</body>

</html>

