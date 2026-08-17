
<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}


/* ==============================
   SEARCH
   ============================== */

$search = "";

if(isset($_GET['search'])){

    $search = mysqli_real_escape_string(
        $conn,
        trim($_GET['search'])
    );

}


/* ==============================
   GET STUDENTS
   ============================== */

$sql = "SELECT * FROM students";

if($search != ""){

    $sql .= "
        WHERE student_name LIKE '%$search%'
        OR roll_no LIKE '%$search%'
        OR email LIKE '%$search%'
        OR division LIKE '%$search%'
        OR specialization LIKE '%$search%'
    ";

}

$sql .= " ORDER BY roll_no ASC";

$result = mysqli_query($conn,$sql);

if(!$result){

    die(
        "Database Error: " .
        mysqli_error($conn)
    );

}

$total = mysqli_num_rows($result);

?>

<!DOCTYPE html>

<html>

<head>

<title>Students | CampusConnect</title>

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

    background:#f4f7fb;

    color:#1f2937;

}


/* ==============================
   HEADER
============================== */

.header{

    background:#123b7a;

    color:white;

    padding:16px 5%;

    display:flex;

    justify-content:space-between;

    align-items:center;

    box-shadow:
    0 2px 8px rgba(0,0,0,.12);

}

.brand{

    display:flex;

    align-items:center;

    gap:12px;

}

.brand-icon{

    width:42px;

    height:42px;

    background:white;

    color:#123b7a;

    border-radius:10px;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:22px;

}

.brand-text h2{

    margin:0;

    font-size:19px;

}

.brand-text p{

    margin:3px 0 0;

    font-size:12px;

    opacity:.8;

}

.dashboard-btn{

    text-decoration:none;

    background:white;

    color:#123b7a;

    padding:10px 16px;

    border-radius:7px;

    font-weight:bold;

    font-size:14px;

}

.dashboard-btn:hover{

    background:#eef4ff;

}


/* ==============================
   PAGE
============================== */

.container{

    width:92%;

    max-width:1450px;

    margin:30px auto;

}


/* ==============================
   PAGE TITLE
============================== */

.page-title{

    margin-bottom:22px;

}

.page-title h1{

    margin:0;

    color:#123b7a;

    font-size:28px;

}

.page-title p{

    margin:6px 0 0;

    color:#6b7280;

    font-size:14px;

}


/* ==============================
   STAT CARD
============================== */

.stat-card{

    background:white;

    border-radius:12px;

    padding:18px 22px;

    display:flex;

    align-items:center;

    gap:15px;

    box-shadow:
    0 3px 12px rgba(0,0,0,.07);

    margin-bottom:20px;

    border-left:5px solid #123b7a;

    width:max-content;

    min-width:210px;

}

.stat-icon{

    width:45px;

    height:45px;

    border-radius:10px;

    background:#eef4ff;

    color:#123b7a;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:22px;

}

.stat-text span{

    display:block;

    color:#6b7280;

    font-size:13px;

}

.stat-text strong{

    display:block;

    margin-top:3px;

    font-size:22px;

    color:#123b7a;

}


/* ==============================
   MAIN CARD
============================== */

.main-card{

    background:white;

    border-radius:14px;

    padding:24px;

    box-shadow:
    0 3px 15px rgba(0,0,0,.07);

}


/* ==============================
   TOOLBAR
============================== */

.toolbar{

    display:flex;

    justify-content:space-between;

    align-items:center;

    gap:15px;

    margin-bottom:22px;

}

.search-form{

    display:flex;

    gap:8px;

    flex:1;

    max-width:550px;

}

.search-input{

    width:100%;

    padding:12px 14px;

    border:1px solid #d1d5db;

    border-radius:8px;

    font-size:14px;

    outline:none;

}

.search-input:focus{

    border-color:#123b7a;

    box-shadow:
    0 0 0 3px rgba(18,59,122,.08);

}

.search-btn{

    border:none;

    background:#123b7a;

    color:white;

    padding:0 18px;

    border-radius:8px;

    font-weight:bold;

    cursor:pointer;

}

.search-btn:hover{

    background:#0d2d60;

}

.add-btn{

    text-decoration:none;

    background:#198754;

    color:white;

    padding:12px 18px;

    border-radius:8px;

    font-weight:bold;

    font-size:14px;

    white-space:nowrap;

}

.add-btn:hover{

    background:#157347;

}


/* ==============================
   TABLE
============================== */

.table-wrapper{

    width:100%;

    overflow-x:auto;

    border:1px solid #e5e7eb;

    border-radius:10px;

}

table{

    width:100%;

    min-width:1100px;

    border-collapse:collapse;

}

thead{

    background:#123b7a;

}

th{

    color:white;

    padding:14px 12px;

    text-align:center;

    font-size:13px;

    white-space:nowrap;

}

td{

    padding:13px 12px;

    text-align:center;

    border-bottom:1px solid #edf0f4;

    font-size:13px;

}

tbody tr{

    background:white;

    transition:.15s;

}

tbody tr:nth-child(even){

    background:#fafbfc;

}

tbody tr:hover{

    background:#eef4ff;

}


/* ==============================
   NAME
============================== */

.student-name{

    font-weight:bold;

    color:#1f2937;

}


/* ==============================
   ROLL
============================== */

.roll{

    font-weight:bold;

    color:#123b7a;

}


/* ==============================
   SPECIALIZATION BADGES
============================== */

.badge{

    display:inline-block;

    padding:5px 10px;

    border-radius:20px;

    font-size:11px;

    font-weight:bold;

}

.badge-ai{

    background:#eee7ff;

    color:#6f42c1;

}

.badge-ds{

    background:#e4f7ec;

    color:#198754;

}

.badge-common{

    background:#fff1df;

    color:#d97706;

}


/* ==============================
   SEMESTER
============================== */

.semester{

    background:#eef4ff;

    color:#123b7a;

    padding:5px 9px;

    border-radius:6px;

    font-size:12px;

    font-weight:bold;

}


/* ==============================
   ACTIONS
============================== */

.actions{

    display:flex;

    justify-content:center;

    gap:7px;

    white-space:nowrap;

}

.action-btn{

    text-decoration:none;

    padding:7px 10px;

    border-radius:6px;

    font-size:12px;

    font-weight:bold;

}

.view-btn{

    background:#eef4ff;

    color:#123b7a;

}

.edit-btn{

    background:#e8f7ee;

    color:#198754;

}

.delete-btn{

    background:#fdecec;

    color:#dc3545;

}

.action-btn:hover{

    opacity:.8;

}


/* ==============================
   EMPTY
============================== */

.empty{

    text-align:center;

    padding:55px 20px;

}

.empty-icon{

    font-size:50px;

    margin-bottom:10px;

}

.empty h2{

    margin:0;

    color:#123b7a;

}

.empty p{

    color:#6b7280;

}


/* ==============================
   FOOTER BUTTON
============================== */

.back-btn{

    display:inline-block;

    margin-top:20px;

    text-decoration:none;

    background:#123b7a;

    color:white;

    padding:10px 17px;

    border-radius:7px;

    font-size:13px;

    font-weight:bold;

}

.back-btn:hover{

    background:#0d2d60;

}


/* ==============================
   MOBILE
============================== */

@media(max-width:700px){

    .header{

        padding:14px 4%;

    }

    .brand-text h2{

        font-size:16px;

    }

    .brand-text p{

        display:none;

    }

    .dashboard-btn{

        padding:8px 11px;

        font-size:12px;

    }

    .container{

        width:94%;

        margin:20px auto;

    }

    .page-title h1{

        font-size:23px;

    }

    .toolbar{

        display:block;

    }

    .search-form{

        max-width:none;

        margin-bottom:12px;

    }

    .add-btn{

        display:inline-block;

    }

    .main-card{

        padding:15px;

    }

}

</style>

</head>


<body>


<!-- ==============================
     HEADER
============================== -->

<div class="header">

<div class="brand">

<div class="brand-icon">

🎓

</div>

<div class="brand-text">

<h2>
CampusConnect
</h2>

<p>
J D College of Engineering & Management
</p>

</div>

</div>


<a
href="dashboard.php"
class="dashboard-btn"
>

⬅ Dashboard

</a>

</div>


<!-- ==============================
     MAIN
============================== -->

<div class="container">


<div class="page-title">

<h1>
👨‍🎓 Student Management
</h1>

<p>
Manage, search and maintain all registered students.
</p>

</div>


<!-- STAT -->

<div class="stat-card">

<div class="stat-icon">

👨‍🎓

</div>

<div class="stat-text">

<span>
Total Students
</span>

<strong>
<?php echo $total; ?>
</strong>

</div>

</div>


<!-- MAIN CARD -->

<div class="main-card">


<div class="toolbar">


<form
method="GET"
class="search-form"
>

<input
type="text"
name="search"
class="search-input"
placeholder="Search by name, roll number, email, division..."
value="<?php echo htmlspecialchars($search); ?>"
>

<button
type="submit"
class="search-btn"
>

🔍 Search

</button>

</form>


<a
href="add_student.php"
class="add-btn"
>

➕ Add Student

</a>


</div>


<!-- TABLE -->

<div class="table-wrapper">


<?php

if($total > 0){

?>


<table>

<thead>

<tr>

<th>ABC ID</th>

<th>Roll No</th>

<th>Student Name</th>

<th>Email</th>

<th>Specialization</th>

<th>Semester</th>

<th>Mobile</th>

<th>Actions</th>

</tr>

</thead>


<tbody>


<?php

while(
    $row = mysqli_fetch_assoc($result)
){

?>


<tr>


<td>

<?php

echo htmlspecialchars(
    $row['student_id'] ?? '-'
);

?>

</td>


<td class="roll">

<?php

echo htmlspecialchars(
    $row['roll_no'] ?? '-'
);

?>

</td>


<td class="student-name">

<?php

echo htmlspecialchars(
    $row['student_name'] ?? '-'
);

?>

</td>


<td>

<?php

echo htmlspecialchars(
    $row['email'] ?? '-'
);

?>

</td>


<td>

<?php

$spec =
    trim(
        $row['specialization']
        ?? '-'
    );

if(
    strtolower($spec)
    == 'ai & ml'
){

?>

<span class="badge badge-ai">

AI & ML

</span>

<?php

}elseif(
    strtolower($spec)
    == 'data science'
){

?>

<span class="badge badge-ds">

Data Science

</span>

<?php

}elseif(
    strtolower($spec)
    == 'common'
){

?>

<span class="badge badge-common">

Common

</span>

<?php

}else{

?>

<span class="badge badge-common">

<?php echo htmlspecialchars($spec); ?>

</span>

<?php

}

?>

</td>


<td>

<span class="semester">

<?php

echo htmlspecialchars(
    $row['semester'] ?? '-'
);

?>

</span>

</td>


<td>

<?php

echo htmlspecialchars(
    $row['mobile'] ?? '-'
);

?>

</td>


<td>

<div class="actions">


<a
href="student_profile.php?id=<?php echo intval($row['id']); ?>"
class="action-btn view-btn"
>

👁 View

</a>


<a
href="edit_student.php?id=<?php echo intval($row['id']); ?>"
class="action-btn edit-btn"
>

✏️ Edit

</a>


<a
href="delete_student.php?id=<?php echo intval($row['id']); ?>"
class="action-btn delete-btn"
onclick="return confirm('Are you sure you want to delete this student?')"
>

🗑 Delete

</a>


</div>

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
Try another search or add a new student.
</p>

</div>


<?php

}

?>


</div>


<a
href="dashboard.php"
class="back-btn"
>

🏠 Back to Dashboard

</a>


</div>


</div>


</body>

</html>

