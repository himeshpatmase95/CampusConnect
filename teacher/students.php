
<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$userId = intval($_SESSION['id']);


/* ==========================================
   GET LOGGED-IN USER
========================================== */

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

$userEmail = $user['email'] ?? '';

$userEmailSafe = mysqli_real_escape_string(
    $conn,
    $userEmail
);


/* ==========================================
   GET TEACHER DETAILS
========================================== */

$teacherQuery = mysqli_query($conn,"
    SELECT *
    FROM teachers
    WHERE email='$userEmailSafe'
    LIMIT 1
");

$teacher = mysqli_fetch_assoc($teacherQuery);

if(!$teacher){
    die("
        <h2>Teacher record not found.</h2>
        <p>Please check the teacher email in the teachers table.</p>
    ");
}


$teacherName = $teacher['teacher_name'] ?? 'Teacher';

$teacherSpecialization =
    trim($teacher['specialization'] ?? '');


/* ==========================================
   SEARCH
========================================== */

$search = '';

if(isset($_GET['search'])){

    $search = trim($_GET['search']);

}

$searchSafe = mysqli_real_escape_string(
    $conn,
    $search
);


/* ==========================================
   GET STUDENTS
========================================== */

/*
   SPECIALIZATION LOGIC

   Common teacher
   -> Show ALL students

   AI & ML teacher
   -> Show AI & ML students

   Data Science teacher
   -> Show Data Science students
*/


$sql = "SELECT * FROM students";


if(
    strtolower($teacherSpecialization) != 'common'
    &&
    $teacherSpecialization != ''
){

    $specializationSafe =
        mysqli_real_escape_string(
            $conn,
            $teacherSpecialization
        );

    $sql .= "
        WHERE specialization='$specializationSafe'
    ";

}


/* ==========================================
   SEARCH FILTER
========================================== */

if($search != ""){

    if(
        strtolower($teacherSpecialization) == 'common'
        ||
        $teacherSpecialization == ''
    ){

        $sql .= "
            WHERE
            (
                student_name LIKE '%$searchSafe%'
                OR roll_no LIKE '%$searchSafe%'
                OR email LIKE '%$searchSafe%'
                OR division LIKE '%$searchSafe%'
                OR specialization LIKE '%$searchSafe%'
                OR student_id LIKE '%$searchSafe%'
            )
        ";

    }else{

        $sql .= "
            AND
            (
                student_name LIKE '%$searchSafe%'
                OR roll_no LIKE '%$searchSafe%'
                OR email LIKE '%$searchSafe%'
                OR division LIKE '%$searchSafe%'
                OR student_id LIKE '%$searchSafe%'
            )
        ";

    }

}


/* ==========================================
   ORDER
========================================== */

$sql .= " ORDER BY roll_no ASC";


/* ==========================================
   EXECUTE QUERY
========================================== */

$result = mysqli_query($conn,$sql);

if(!$result){

    die(
        "Database Error: "
        . mysqli_error($conn)
    );

}

$total = mysqli_num_rows($result);

?>

<!DOCTYPE html>

<html>

<head>

<title>
Student List - CampusConnect | JDCOEM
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

.teacher-name{

    font-size:14px;

    font-weight:bold;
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

    max-width:1400px;

    margin:30px auto;
}


/* ==========================================
   PAGE HEADER
========================================== */

.page-header{

    background:white;

    padding:25px;

    border-radius:8px;

    margin-bottom:20px;

    border-left:5px solid #123b7a;

    box-shadow:
    0 2px 8px rgba(0,0,0,.07);
}

.page-header h1{

    margin:0 0 8px;

    color:#123b7a;

    font-size:25px;
}

.page-header p{

    margin:0;

    color:#666;

    font-size:14px;
}


/* ==========================================
   INFO BAR
========================================== */

.info-bar{

    background:white;

    padding:15px 20px;

    border-radius:8px;

    margin-bottom:20px;

    box-shadow:
    0 2px 7px rgba(0,0,0,.06);

    display:flex;

    justify-content:space-between;

    align-items:center;

    flex-wrap:wrap;

    gap:10px;
}

.teacher-info{

    color:#555;

    font-size:14px;
}

.teacher-info strong{

    color:#123b7a;
}

.total{

    color:#123b7a;

    font-weight:bold;
}


/* ==========================================
   SEARCH BAR
========================================== */

.search-box{

    background:white;

    padding:18px;

    border-radius:8px;

    margin-bottom:20px;

    box-shadow:
    0 2px 7px rgba(0,0,0,.06);
}

.search-form{

    display:flex;

    gap:10px;

    flex-wrap:wrap;
}

.search-input{

    flex:1;

    min-width:250px;

    padding:11px 13px;

    border:1px solid #ccc;

    border-radius:5px;

    outline:none;

    font-size:14px;
}

.search-input:focus{

    border-color:#123b7a;
}

.search-btn{

    padding:11px 20px;

    background:#123b7a;

    color:white;

    border:none;

    border-radius:5px;

    cursor:pointer;

    font-weight:bold;
}

.search-btn:hover{

    background:#0d2d60;
}

.clear-btn{

    padding:11px 20px;

    background:#6c757d;

    color:white;

    text-decoration:none;

    border-radius:5px;

    font-weight:bold;

    font-size:14px;
}


/* ==========================================
   TABLE
========================================== */

.table-card{

    background:white;

    border-radius:8px;

    padding:20px;

    box-shadow:
    0 2px 8px rgba(0,0,0,.07);
}

.table-wrapper{

    overflow-x:auto;
}

table{

    width:100%;

    border-collapse:collapse;

    min-width:1100px;
}

thead th{

    background:#123b7a;

    color:white;

    padding:13px 10px;

    text-align:center;

    white-space:nowrap;

    font-size:14px;
}

tbody td{

    padding:11px 10px;

    border:1px solid #e1e5eb;

    text-align:center;

    font-size:14px;
}

tbody tr:nth-child(even){

    background:#f8f9fb;
}

tbody tr:hover{

    background:#eef4ff;
}


/* ==========================================
   SPECIALIZATION
========================================== */

.spec-ai{

    color:#6f42c1;

    font-weight:bold;
}

.spec-ds{

    color:#198754;

    font-weight:bold;
}


/* ==========================================
   ACTION
========================================== */

.action{

    white-space:nowrap;
}

.view-btn{

    color:#123b7a;

    font-weight:bold;

    text-decoration:none;
}

.view-btn:hover{

    text-decoration:underline;
}


/* ==========================================
   EMPTY
========================================== */

.empty{

    text-align:center;

    padding:50px 20px;

    color:#666;
}

.empty-icon{

    font-size:45px;

    margin-bottom:10px;
}

.empty h2{

    color:#555;

    margin:5px 0 10px;
}

.empty p{

    margin:0;
}


/* ==========================================
   BACK BUTTON
========================================== */

.back-section{

    margin-top:20px;

    display:flex;

    gap:10px;

    flex-wrap:wrap;
}

.back-btn{

    display:inline-block;

    text-decoration:none;

    background:#123b7a;

    color:white;

    padding:10px 20px;

    border-radius:5px;

    font-weight:bold;

    font-size:14px;
}

.back-btn:hover{

    background:#0d2d60;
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

@media(max-width:700px){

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

    .container{

        width:94%;
    }

    .page-header h1{

        font-size:21px;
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


<!-- ==========================================
     MAIN
========================================== -->

<div class="container">


<!-- PAGE HEADER -->

<div class="page-header">

<h1>
👨‍🎓 Student Management
</h1>

<p>
View and manage students assigned to your academic specialization.
</p>

</div>


<!-- TEACHER INFO -->

<div class="info-bar">

<div class="teacher-info">

Teacher:
<strong>
<?php echo htmlspecialchars($teacherName); ?>
</strong>

&nbsp; | &nbsp;

Specialization:
<strong>
<?php echo htmlspecialchars($teacherSpecialization ?: 'Common'); ?>
</strong>

</div>


<div class="total">

Total Students:
<?php echo $total; ?>

</div>

</div>


<!-- SEARCH -->

<div class="search-box">

<form
method="GET"
class="search-form"
>

<input
type="text"
name="search"
class="search-input"
placeholder="Search by Name, Roll No, Email, ABC ID..."
value="<?php echo htmlspecialchars($search); ?>"
>

<button
type="submit"
class="search-btn"
>

🔍 Search

</button>


<?php

if($search != ''){

?>

<a
href="students.php"
class="clear-btn"
>

✖ Clear

</a>

<?php

}

?>

</form>

</div>


<!-- STUDENT TABLE -->

<div class="table-card">

<div class="table-wrapper">


<?php

if($total > 0){

?>

<table>

<thead>

<tr>

<th>ABC ID</th>

<th>Roll No</th>

<th>Name</th>

<th>Email</th>

<th>Specialization</th>

<th>Semester</th>

<th>Division</th>

<th>Mobile</th>

<th>Action</th>

</tr>

</thead>


<tbody>


<?php

while($row = mysqli_fetch_assoc($result)){

?>


<tr>


<!-- ABC ID -->

<td>

<?php

echo htmlspecialchars(
    $row['student_id'] ?? '-'
);

?>

</td>


<!-- ROLL NO -->

<td>

<?php

echo htmlspecialchars(
    $row['roll_no'] ?? '-'
);

?>

</td>


<!-- NAME -->

<td>

<?php

echo htmlspecialchars(
    $row['student_name'] ?? '-'
);

?>

</td>


<!-- EMAIL -->

<td>

<?php

echo htmlspecialchars(
    $row['email'] ?? '-'
);

?>

</td>


<!-- SPECIALIZATION -->

<td>

<?php

$spec =
    trim($row['specialization'] ?? '-');


if(
    strtolower($spec) == 'ai & ml'
){

?>

<span class="spec-ai">

AI & ML

</span>

<?php

}elseif(
    strtolower($spec) == 'data science'
){

?>

<span class="spec-ds">

Data Science

</span>

<?php

}else{

echo htmlspecialchars($spec);

}

?>

</td>


<!-- SEMESTER -->

<td>

<?php

echo htmlspecialchars(
    $row['semester'] ?? '-'
);

?>

</td>


<!-- DIVISION -->

<td>

<?php

echo htmlspecialchars(
    $row['division'] ?? '-'
);

?>

</td>


<!-- MOBILE -->

<td>

<?php

echo htmlspecialchars(
    $row['mobile'] ?? '-'
);

?>

</td>


<!-- ACTION -->

<td class="action">

<a
href="student_profile.php?id=<?php echo intval($row['id']); ?>"
class="view-btn"
>

👁 View

</a>

</td>


</tr>


<?php

}

?>


</tbody>

</table>


<?php

}else{

?>

<div class="empty">

<div class="empty-icon">
📭
</div>

<h2>
No Students Found
</h2>

<p>

No students are currently available for your specialization.

</p>

</div>

<?php

}

?>


</div>

</div>


<!-- BACK BUTTON -->

<div class="back-section">

<a
href="dashboard.php"
class="back-btn"
>

🏠 Back to Dashboard

</a>

</div>


</div>


<!-- FOOTER -->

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
