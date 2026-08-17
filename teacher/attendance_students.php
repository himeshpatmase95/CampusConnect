<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

/* ==============================
   GET FORM DATA
============================== */

$date = isset($_GET['date'])
    ? trim($_GET['date'])
    : '';

$subject_id = isset($_GET['subject_id'])
    ? intval($_GET['subject_id'])
    : 0;

$specialization = isset($_GET['specialization'])
    ? trim($_GET['specialization'])
    : '';


/* ==============================
   VALIDATION
============================== */

if($date === '' || $subject_id <= 0 || $specialization === ''){

    die("
        <div style='
            font-family:Arial;
            padding:40px;
            text-align:center;
        '>

        <h2 style='color:#c62828;'>
        ❌ Required data missing!
        </h2>

        <p>
        Date, Subject and Specialization are required.
        </p>

        <a href='attendance.php'
        style='
            display:inline-block;
            padding:10px 18px;
            background:#123b7a;
            color:white;
            text-decoration:none;
            border-radius:5px;
        '>
        ← Go Back
        </a>

        </div>
    ");

}


/* ==============================
   GET SUBJECT
============================== */

$subjectQuery = mysqli_query($conn,"
    SELECT *
    FROM subjects
    WHERE id='$subject_id'
    LIMIT 1
");

if(!$subjectQuery){

    die("Database Error: ".mysqli_error($conn));

}

$subjectRow = mysqli_fetch_assoc($subjectQuery);

if(!$subjectRow){

    die("Invalid Subject!");

}


/* ==============================
   GET STUDENTS
============================== */

$students = false;

if(strcasecmp($specialization,"Common") === 0){

    /*
       Common = BOTH specializations
    */

    $students = mysqli_query($conn,"
        SELECT *
        FROM students
        WHERE specialization IN ('AI & ML','Data Science')
        ORDER BY roll_no ASC
    ");

}else{

    $specializationSafe =
        mysqli_real_escape_string(
            $conn,
            $specialization
        );

    $students = mysqli_query($conn,"
        SELECT *
        FROM students
        WHERE specialization='$specializationSafe'
        ORDER BY roll_no ASC
    ");

}


if(!$students){

    die("Student Database Error: ".mysqli_error($conn));

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Attendance Sheet | CampusConnect</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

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
}

.back{

    color:white;

    text-decoration:none;

    background:#c62828;

    padding:8px 14px;

    border-radius:4px;

}

.container{

    width:94%;

    max-width:1200px;

    margin:30px auto;

}

.info{

    background:white;

    padding:20px;

    border-radius:8px;

    box-shadow:0 2px 8px #ddd;

    margin-bottom:20px;

}

.info h2{

    margin-top:0;

    color:#123b7a;

}

.info-row{

    margin:8px 0;

}

.counter{

    background:white;

    padding:18px;

    border-radius:8px;

    box-shadow:0 2px 8px #ddd;

    margin-bottom:20px;

    font-weight:bold;

}

.green{
    color:green;
}

.red{
    color:red;
}

.blue{
    color:#123b7a;
}

.buttons{

    margin-bottom:15px;

}

button{

    border:none;

    padding:11px 18px;

    border-radius:5px;

    color:white;

    font-weight:bold;

    cursor:pointer;

    margin-right:8px;

}

.present-btn{
    background:#198754;
}

.absent-btn{
    background:#dc3545;
}

.save-btn{
    background:#123b7a;
}

table{

    width:100%;

    border-collapse:collapse;

    background:white;

    box-shadow:0 2px 8px #ddd;

}

th{

    background:#123b7a;

    color:white;

    padding:13px;

}

td{

    padding:11px;

    text-align:center;

    border-bottom:1px solid #ddd;

}

tr:hover{

    background:#f3f6fb;

}

.empty{

    background:white;

    padding:40px;

    text-align:center;

    border-radius:8px;

    color:#666;

}

.save-container{

    margin-top:20px;

    text-align:right;

}

@media(max-width:700px){

    .header{

        display:block;

        text-align:center;

    }

    .back{

        display:inline-block;

        margin-top:10px;

    }

    table{

        min-width:700px;

    }

    .table-wrapper{

        overflow-x:auto;

    }

}

</style>

</head>

<body>


<div class="header">

<h2>
🎓 CampusConnect — Attendance
</h2>

<a href="attendance.php" class="back">
← Back
</a>

</div>


<div class="container">


<div class="info">

<h2>
📅 Attendance Sheet
</h2>

<div class="info-row">

<strong>Subject:</strong>

<?php
echo htmlspecialchars(
    $subjectRow['subject_code']
    ." - ".
    $subjectRow['subject_name']
);
?>

</div>


<div class="info-row">

<strong>Date:</strong>

<?php
echo htmlspecialchars($date);
?>

</div>


<div class="info-row">

<strong>Specialization:</strong>

<?php
echo htmlspecialchars($specialization);
?>

</div>

</div>


<?php

$studentCount = mysqli_num_rows($students);

if($studentCount > 0){

?>


<form
action="save_attendance.php"
method="POST"
>


<!-- IMPORTANT HIDDEN DATA -->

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


<div class="counter">

🟢 Present:
<span
id="presentCount"
class="green"
>0</span>

&nbsp;&nbsp;&nbsp;

🔴 Absent:
<span
id="absentCount"
class="red"
><?php echo $studentCount; ?></span>

&nbsp;&nbsp;&nbsp;

👨‍🎓 Total:
<span
id="totalCount"
class="blue"
><?php echo $studentCount; ?></span>

</div>


<div class="buttons">

<button
type="button"
class="present-btn"
onclick="selectAllPresent()"
>
✅ Select All Present
</button>


<button
type="button"
class="absent-btn"
onclick="selectAllAbsent()"
>
❌ Select All Absent
</button>

</div>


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

while($row = mysqli_fetch_assoc($students)){

$studentId = intval($row['id']);

?>

<tr>

<td>

<strong>

<?php
echo htmlspecialchars(
    $row['roll_no'] ?? '-'
);
?>

</strong>

</td>


<td>

<?php
echo htmlspecialchars(
    $row['student_name'] ?? '-'
);
?>

</td>


<td>

<?php
echo htmlspecialchars(
    $row['specialization'] ?? '-'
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


<div class="save-container">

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

<div class="empty">

<h2>
📭 No Students Found
</h2>

<p>

No students found for:

<strong>
<?php echo htmlspecialchars($specialization); ?>
</strong>

</p>

<a href="attendance.php">
← Select Again
</a>

</div>

<?php

}

?>


</div>


<script>

function updateCount(){

    let present =
        document.querySelectorAll(
            ".present:checked"
        ).length;

    let absent =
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
    ).innerText = present + absent;

}


function selectAllPresent(){

    document
    .querySelectorAll(".present")
    .forEach(function(item){

        item.checked = true;

    });

    updateCount();

}


function selectAllAbsent(){

    document
    .querySelectorAll(".absent")
    .forEach(function(item){

        item.checked = true;

    });

    updateCount();

}


document
.querySelectorAll(
    "input[type='radio']"
)
.forEach(function(item){

    item.addEventListener(
        "change",
        updateCount
    );

});


updateCount();

</script>


</body>

</html>