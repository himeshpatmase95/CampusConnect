<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}


/* ==============================
   SUBJECT FILTER
============================== */

$subject_filter = "";

if(isset($_GET['subject_code'])){
    $subject_filter = trim($_GET['subject_code']);
}


/* ==============================
   ESCAPE FILTER
============================== */

$subject_filter_safe = mysqli_real_escape_string(
    $conn,
    $subject_filter
);


/* ==============================
   ATTENDANCE QUERY
============================== */

$sql = "
    SELECT
        attendance.roll_no,
        students.student_name,
        attendance.subject_code,
        attendance.attendance_date,
        attendance.status
    FROM attendance

    LEFT JOIN students
        ON TRIM(attendance.roll_no) = TRIM(students.roll_no)
";


/*
   FILTER SUBJECT
   TRIM + LOWER used so that:
   BC5T004
   BC5T004 
   bc5t004

   all work correctly.
*/

if($subject_filter != ""){

    $sql .= "
        WHERE LOWER(TRIM(attendance.subject_code))
        =
        LOWER(TRIM('$subject_filter'))
    ";

}


/*
   SORTING

   Student roll number will be arranged
   according to the numeric portion.

   Example:

   BC240002CA
   BC240003CA
   BC240004CA
   BC240005CA
   ...
*/

$sql .= "

    ORDER BY

    attendance.subject_code ASC,

    CAST(
        SUBSTRING(
            attendance.roll_no,
            3,
            LENGTH(attendance.roll_no) - 5
        )
        AS UNSIGNED
    ) ASC,

    attendance.roll_no ASC,

    attendance.attendance_date DESC

";


$result = mysqli_query($conn, $sql);


if(!$result){

    die(
        "Attendance Database Error: "
        . mysqli_error($conn)
    );

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Attendance Report | CampusConnect</title>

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

    background:#f4f6f9;

    color:#222;

}


/* ==============================
   HEADER
============================== */

.header{

    background:#123b7a;

    color:white;

    padding:18px 5%;

    display:flex;

    justify-content:space-between;

    align-items:center;

}

.header h2{

    margin:0;

    font-size:22px;

}

.dashboard{

    background:white;

    color:#123b7a;

    text-decoration:none;

    padding:10px 18px;

    border-radius:6px;

    font-weight:bold;

}

.dashboard:hover{

    background:#eef4ff;

}


/* ==============================
   CONTAINER
============================== */

.container{

    width:92%;

    max-width:1200px;

    margin:32px auto;

}


/* ==============================
   CARD
============================== */

.card{

    background:white;

    padding:28px;

    border-radius:12px;

    box-shadow:0 3px 12px rgba(0,0,0,.08);

}


/* ==============================
   TITLE
============================== */

.title-section{

    margin-bottom:25px;

}

.title-section h1{

    margin:0;

    color:#123b7a;

    font-size:32px;

}

.title-section p{

    margin:7px 0 0;

    color:#666;

}


/* ==============================
   FILTER
============================== */

.filter-box{

    background:#f8faff;

    border:1px solid #e1e7f0;

    padding:20px;

    border-radius:8px;

    margin-bottom:25px;

}

.filter-box label{

    display:block;

    font-weight:bold;

    margin-bottom:8px;

}

.filter-row{

    display:flex;

    gap:10px;

    align-items:center;

}

select{

    flex:1;

    padding:12px;

    border:1px solid #ccc;

    border-radius:6px;

    font-size:14px;

    background:white;

}

select:focus{

    outline:none;

    border-color:#123b7a;

}

button{

    padding:12px 20px;

    border:none;

    border-radius:6px;

    background:#123b7a;

    color:white;

    font-weight:bold;

    cursor:pointer;

}

button:hover{

    background:#0d2d60;

}

.reset{

    display:inline-block;

    padding:12px 18px;

    background:#6c757d;

    color:white;

    text-decoration:none;

    border-radius:6px;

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

    min-width:750px;

}

th{

    background:#123b7a;

    color:white;

    padding:14px 12px;

    text-align:center;

}

td{

    padding:12px;

    border-bottom:1px solid #e5e5e5;

    text-align:center;

}

tbody tr:hover{

    background:#f5f8ff;

}


/* ==============================
   STATUS
============================== */

.present{

    color:#198754;

    font-weight:bold;

}

.absent{

    color:#dc3545;

    font-weight:bold;

}


/* ==============================
   ROLL NUMBER
============================== */

.roll{

    font-weight:bold;

    color:#123b7a;

}


/* ==============================
   EMPTY
============================== */

.empty{

    text-align:center;

    padding:35px;

    color:#777;

    background:#fafafa;

    border-radius:8px;

}

.empty-icon{

    font-size:40px;

    margin-bottom:10px;

}


/* ==============================
   RESPONSIVE
============================== */

@media(max-width:700px){

    .header{

        display:block;

        text-align:center;

    }

    .dashboard{

        display:inline-block;

        margin-top:12px;

    }

    .container{

        width:95%;

        margin:20px auto;

    }

    .card{

        padding:18px;

    }

    .title-section h1{

        font-size:25px;

    }

    .filter-row{

        flex-direction:column;

        align-items:stretch;

    }

    select,
    button,
    .reset{

        width:100%;

        text-align:center;

    }

}

</style>

</head>


<body>


<!-- ==============================
     HEADER
============================== -->

<div class="header">

<h2>
📊 CampusConnect Attendance Report
</h2>

<a
href="dashboard.php"
class="dashboard"
>

⬅ Dashboard

</a>

</div>



<div class="container">


<div class="card">


<!-- ==============================
     TITLE
============================== -->

<div class="title-section">

<h1>
Attendance Report
</h1>

<p>
Student attendance arranged in roll-number order.
</p>

</div>



<!-- ==============================
     FILTER
============================== -->

<div class="filter-box">

<form method="GET">

<label>
Filter by Subject
</label>


<div class="filter-row">


<select name="subject_code">

<option value="">
All Subjects
</option>


<?php

$subjects = mysqli_query(
    $conn,
    "
    SELECT
        subject_code,
        subject_name
    FROM subjects
    ORDER BY subject_code ASC
    "
);


if($subjects){

    while(
        $sub = mysqli_fetch_assoc($subjects)
    ){

        $code =
            trim(
                $sub['subject_code']
            );

        $name =
            $sub['subject_name']
            ?? '';

?>

<option
value="<?php echo htmlspecialchars($code); ?>"

<?php

if(
    strtolower($code)
    ===
    strtolower($subject_filter)
){

    echo "selected";

}

?>
>

<?php

echo htmlspecialchars($code);

if($name != ""){

    echo " - "
        .htmlspecialchars($name);

}

?>

</option>

<?php

    }

}

?>

</select>



<button type="submit">

🔍 Filter

</button>



<a
href="attendance_report.php"
class="reset"
>

Reset

</a>


</div>

</form>

</div>



<!-- ==============================
     ATTENDANCE TABLE
============================== -->

<div class="table-wrapper">

<table>

<thead>

<tr>

<th>
Roll No
</th>

<th>
Student Name
</th>

<th>
Subject Code
</th>

<th>
Attendance Date
</th>

<th>
Status
</th>

</tr>

</thead>


<tbody>


<?php

if(
    mysqli_num_rows($result) > 0
){

    while(
        $row =
        mysqli_fetch_assoc($result)
    ){

?>


<tr>


<td class="roll">

<?php

echo htmlspecialchars(
    trim(
        $row['roll_no']
    )
);

?>

</td>


<td>

<?php

echo htmlspecialchars(
    $row['student_name']
    ?? 'Student Not Found'
);

?>

</td>


<td>

<?php

echo htmlspecialchars(
    trim(
        $row['subject_code']
    )
);

?>

</td>


<td>

<?php

echo htmlspecialchars(
    $row['attendance_date']
);

?>

</td>


<td>

<?php

if(
    strtolower(
        trim(
            $row['status']
        )
    )
    === 'present'
){

?>

<span class="present">

✅ Present

</span>

<?php

}else{

?>

<span class="absent">

❌ Absent

</span>

<?php

}

?>

</td>


</tr>


<?php

    }

}else{

?>


<tr>

<td
colspan="5"
class="empty"
>

<div class="empty-icon">
📭
</div>

<strong>
No attendance records found.
</strong>

<br><br>

<?php

if($subject_filter != ""){

?>

No attendance data was found for:

<strong>
<?php echo htmlspecialchars($subject_filter); ?>
</strong>

<?php

}else{

?>

No attendance records are available yet.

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



<br>


<a
href="dashboard.php"
style="
color:#123b7a;
text-decoration:none;
font-weight:bold;
"
>

⬅ Back to Dashboard

</a>


</div>

</div>


</body>

</html>