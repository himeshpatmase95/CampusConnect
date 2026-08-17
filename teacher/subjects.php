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
    die("Database Error: ".mysqli_error($conn));
}

$user = mysqli_fetch_assoc($userQuery);

if(!$user){
    die("User account not found.");
}

if(strtolower($user['role']) !== 'teacher'){
    die("Access denied. Teacher account required.");
}


/* ==============================
   GET TEACHER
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


/*
   Prefer teachers table name.
   Otherwise use users table name.
*/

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
   SUBJECT SEARCH
   ============================== */

$teacherNameSafe = mysqli_real_escape_string(
    $conn,
    $teacherName
);


/*
   Handle both:
   Rahul Ingle
   Prof. Rahul Ingle

   This avoids mismatch between
   users / teachers / subjects tables.
*/

if(stripos($teacherName,'Prof.') === 0){

    $plainTeacherName = trim(
        substr($teacherName,5)
    );

}else{

    $plainTeacherName = $teacherName;

}

$plainTeacherNameSafe = mysqli_real_escape_string(
    $conn,
    $plainTeacherName
);


/* ==============================
   GET TEACHER SUBJECTS
   ============================== */

$sql = "
    SELECT
        id,
        subject_code,
        subject_name,
        faculty_name,
        specialization,
        type
    FROM subjects
    WHERE
        faculty_name='$teacherNameSafe'
        OR faculty_name='Prof. $plainTeacherNameSafe'
        OR faculty_name='$plainTeacherNameSafe'
    ORDER BY subject_code ASC
";

$result = mysqli_query($conn,$sql);

if(!$result){
    die("Database Error: ".mysqli_error($conn));
}

$totalSubjects = mysqli_num_rows($result);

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

*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:Arial,Helvetica,sans-serif;
    background:#f5f7fb;
    color:#222;
}

/* COLLEGE HEADER */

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

/* NAVBAR */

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

/* CONTAINER */

.container{
    width:92%;
    max-width:1250px;
    margin:30px auto;
}

/* TITLE */

.title-card{
    background:white;
    padding:25px;
    border-left:5px solid #123b7a;
    border-radius:8px;
    box-shadow:0 2px 8px rgba(0,0,0,.07);
    margin-bottom:25px;
}

.title-card h1{
    margin:0 0 8px;
    color:#123b7a;
}

.title-card p{
    margin:0;
    color:#666;
}

/* COUNT */

.count{
    margin-bottom:15px;
    color:#123b7a;
    font-weight:bold;
}

/* TABLE */

.table-card{
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 8px rgba(0,0,0,.07);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:800px;
}

th{
    background:#123b7a;
    color:white;
    padding:13px;
    text-align:center;
}

td{
    padding:13px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f4f7fc;
}

/* BADGES */

.badge{
    display:inline-block;
    padding:6px 10px;
    border-radius:5px;
    font-size:12px;
    font-weight:bold;
}

.common{
    background:#e8f0ff;
    color:#123b7a;
}

.ai{
    background:#eee8ff;
    color:#5b35a8;
}

.ds{
    background:#e8f7ef;
    color:#157347;
}

.type{
    background:#f1f3f5;
    color:#555;
}

/* EMPTY */

.empty{
    text-align:center;
    padding:45px;
    color:#666;
}

.empty h2{
    color:#123b7a;
}

/* BUTTON */

.btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 18px;
    background:#123b7a;
    color:white;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
}

.btn:hover{
    background:#0d2d60;
}

/* MOBILE */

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

    .teacher{
        margin-top:7px;
    }

    .container{
        width:94%;
    }

}

</style>

</head>

<body>


<!-- COLLEGE HEADER -->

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


<!-- NAVBAR -->

<div class="navbar">

<div class="brand">
🎓 CampusConnect
</div>

<div class="teacher">
👨‍🏫 <?php echo htmlspecialchars($teacherName); ?>
</div>

</div>


<div class="container">


<!-- TITLE -->

<div class="title-card">

<h1>
📚 My Subjects
</h1>

<p>
Subjects assigned to you as a faculty member.
</p>

</div>


<div class="count">

Total Assigned Subjects:
<?php echo $totalSubjects; ?>

</div>


<!-- TABLE -->

<div class="table-card">


<?php if($totalSubjects > 0){ ?>

<table>

<thead>

<tr>

<th>Subject Code</th>
<th>Subject Name</th>
<th>Faculty</th>
<th>Specialization</th>
<th>Type</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<strong>
<?php
echo htmlspecialchars(
    $row['subject_code'] ?? '-'
);
?>
</strong>
</td>

<td>
<?php
echo htmlspecialchars(
    $row['subject_name'] ?? '-'
);
?>
</td>

<td>
<?php
echo htmlspecialchars(
    $row['faculty_name'] ?? '-'
);
?>
</td>

<td>

<?php

$spec = trim(
    $row['specialization'] ?? ''
);

$specLower = strtolower($spec);

if($specLower === 'common'){

    echo '<span class="badge common">Common</span>';

}elseif(
    $specLower === 'ai & ml' ||
    $specLower === 'ai/ml' ||
    $specLower === 'aiml'
){

    echo '<span class="badge ai">AI & ML</span>';

}elseif(
    $specLower === 'data science' ||
    $specLower === 'ds'
){

    echo '<span class="badge ds">Data Science</span>';

}else{

    echo '<span class="badge common">'
        .htmlspecialchars($spec)
        .'</span>';

}

?>

</td>

<td>

<span class="badge type">

<?php
echo htmlspecialchars(
    $row['type'] ?? '-'
);
?>

</span>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<?php }else{ ?>

<div class="empty">

<h2>
📭 No Subjects Assigned
</h2>

<p>
No subjects are currently assigned to
<strong>
<?php echo htmlspecialchars($teacherName); ?>
</strong>.
</p>

<p>
Please check the <b>faculty_name</b> value in your
<strong>subjects</strong> table.
</p>

</div>

<?php } ?>


</div>


<a
href="dashboard.php"
class="btn"
>

⬅ Back to Dashboard

</a>


</div>

</body>

</html>