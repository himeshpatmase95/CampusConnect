<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$teacher_id = intval($_SESSION['id']);


/* ==============================
   GET TEACHER DETAILS
   ============================== */

$teacherQuery = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE id='$teacher_id'
    LIMIT 1
");

if(!$teacherQuery){
    die("Teacher query error: " . mysqli_error($conn));
}

$teacher = mysqli_fetch_assoc($teacherQuery);

if(!$teacher){
    die("Teacher account not found.");
}

$teacherName = $teacher['full_name'];


/* ==============================
   ADD ASSIGNMENT
   ============================== */

if(isset($_POST['submit'])){

    $title = mysqli_real_escape_string(
        $conn,
        $_POST['title']
    );

    $subject_code = mysqli_real_escape_string(
        $conn,
        $_POST['subject']
    );

    $description = mysqli_real_escape_string(
        $conn,
        $_POST['description']
    );

    $due_date = mysqli_real_escape_string(
        $conn,
        $_POST['due_date']
    );


    /* Check that subject belongs to teacher */

    $checkSubject = mysqli_query($conn,"
        SELECT *
        FROM subjects
        WHERE subject_code='$subject_code'
        AND faculty_name='" . mysqli_real_escape_string($conn,$teacherName) . "'
        LIMIT 1
    ");


    if(!$checkSubject || mysqli_num_rows($checkSubject)==0){

        $error = "You can only create assignments for your assigned subjects.";

    }else{

        $insert = mysqli_query($conn,"
            INSERT INTO assignments
            (
                subject_code,
                title,
                description,
                due_date,
                teacher_id
            )
            VALUES
            (
                '$subject_code',
                '$title',
                '$description',
                '$due_date',
                '$teacher_id'
            )
        ");


        if($insert){

            header("Location: assignment.php?success=1");

            exit();

        }else{

            $error = mysqli_error($conn);

        }

    }

}


/* ==============================
   GET TEACHER SUBJECTS
   ============================== */

$teacherNameSafe = mysqli_real_escape_string(
    $conn,
    $teacherName
);


$subjects = mysqli_query($conn,"
    SELECT *
    FROM subjects
    WHERE faculty_name='$teacherNameSafe'
    ORDER BY subject_name ASC
");


/* ==============================
   GET TEACHER ASSIGNMENTS
   ============================== */

$assignments = mysqli_query($conn,"
    SELECT
        a.*,
        s.subject_name
    FROM assignments a
    LEFT JOIN subjects s
        ON a.subject_code = s.subject_code
    WHERE a.teacher_id='$teacher_id'
    ORDER BY a.id DESC
");

?>

<!DOCTYPE html>

<html>

<head>

<title>Teacher Assignments - CampusConnect</title>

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

    font-family:Arial,sans-serif;

    background:#f4f6f9;

}


/* HEADER */

.header{

    background:#6f42c1;

    color:white;

    padding:18px 30px;

    display:flex;

    justify-content:space-between;

    align-items:center;

}

.header h2{

    margin:0;

}

.dashboard{

    background:white;

    color:#6f42c1;

    text-decoration:none;

    padding:9px 15px;

    border-radius:5px;

    font-weight:bold;

}


/* CONTAINER */

.container{

    width:94%;

    max-width:1200px;

    margin:30px auto;

}


/* CARD */

.card{

    background:white;

    padding:25px;

    border-radius:10px;

    box-shadow:0 2px 8px #ddd;

    margin-bottom:25px;

}

.card h2{

    margin-top:0;

    color:#6f42c1;

}


/* FORM */

label{

    font-weight:bold;

}

input,
select,
textarea{

    width:100%;

    padding:11px;

    margin-top:7px;

    margin-bottom:16px;

    border:1px solid #ccc;

    border-radius:5px;

}

textarea{

    resize:vertical;

}

button{

    background:#6f42c1;

    color:white;

    padding:11px 20px;

    border:none;

    border-radius:5px;

    cursor:pointer;

    font-size:15px;

}

button:hover{

    background:#59359c;

}


/* MESSAGE */

.success{

    background:#d1e7dd;

    color:#0f5132;

    padding:12px;

    border-radius:5px;

    margin-bottom:15px;

}

.error{

    background:#f8d7da;

    color:#842029;

    padding:12px;

    border-radius:5px;

    margin-bottom:15px;

}


/* TABLE */

.table-wrapper{

    overflow-x:auto;

}

table{

    width:100%;

    border-collapse:collapse;

    min-width:900px;

}

th{

    background:#6f42c1;

    color:white;

    padding:12px;

}

td{

    padding:12px;

    text-align:center;

    border-bottom:1px solid #eee;

}

tr:hover{

    background:#f8f8f8;

}


/* BUTTONS */

.edit{

    display:inline-block;

    background:#198754;

    color:white;

    padding:7px 12px;

    text-decoration:none;

    border-radius:5px;

    margin-bottom:5px;

}

.delete{

    display:inline-block;

    background:#dc3545;

    color:white;

    padding:7px 12px;

    text-decoration:none;

    border-radius:5px;

}


/* EMPTY */

.empty{

    text-align:center;

    padding:35px;

    color:#666;

}


/* BACK */

.back{

    display:inline-block;

    margin-top:20px;

    background:#6c757d;

    color:white;

    padding:10px 18px;

    text-decoration:none;

    border-radius:5px;

}


@media(max-width:700px){

    .header{

        padding:15px;

    }

    .container{

        width:95%;

    }

}

</style>

</head>


<body>


<!-- HEADER -->

<div class="header">

<h2>

🎓 CampusConnect - Teacher Assignments

</h2>


<a
href="dashboard.php"
class="dashboard"
>

⬅ Dashboard

</a>

</div>



<div class="container">


<!-- ADD ASSIGNMENT -->

<div class="card">

<h2>📝 Create Assignment</h2>


<?php

if(isset($_GET['success'])){

?>

<div class="success">

✅ Assignment created successfully!

</div>

<?php

}


if(isset($_GET['updated'])){

?>

<div class="success">

✅ Assignment updated successfully!

</div>

<?php

}


if(isset($_GET['deleted'])){

?>

<div class="success">

🗑️ Assignment deleted successfully!

</div>

<?php

}


if(isset($error)){

?>

<div class="error">

❌

<?php

echo htmlspecialchars($error);

?>

</div>

<?php

}

?>


<form method="POST">


<label>

Assignment Title

</label>


<input
type="text"
name="title"
placeholder="Enter assignment title"
required
>


<label>

Subject

</label>


<select
name="subject"
required
>


<option value="">

Select Your Subject

</option>


<?php

if($subjects && mysqli_num_rows($subjects)>0){

    while($subject=mysqli_fetch_assoc($subjects)){

?>

<option
value="<?php
echo htmlspecialchars(
    $subject['subject_code']
);
?>"
>

<?php

echo htmlspecialchars(
    $subject['subject_code']
    . " - "
    . $subject['subject_name']
);

?>

</option>

<?php

    }

}else{

?>

<option value="">

No subjects assigned

</option>

<?php

}

?>


</select>


<label>

Description

</label>


<textarea
name="description"
rows="5"
placeholder="Enter assignment description"
required
></textarea>


<label>

Due Date

</label>


<input
type="date"
name="due_date"
required
>


<button
type="submit"
name="submit"
>

💾 Create Assignment

</button>


</form>

</div>



<!-- ASSIGNMENT LIST -->

<div class="card">


<h2>

📋 My Assignments

</h2>


<div class="table-wrapper">


<?php

if(
    $assignments &&
    mysqli_num_rows($assignments)>0
){

?>


<table>


<tr>

<th>ID</th>

<th>Subject</th>

<th>Title</th>

<th>Description</th>

<th>Due Date</th>

<th>Actions</th>

</tr>


<?php

while(
    $assignment=mysqli_fetch_assoc(
        $assignments
    )
){

?>


<tr>


<td>

<?php

echo htmlspecialchars(
    $assignment['id']
);

?>

</td>


<td>

<strong>

<?php

echo htmlspecialchars(
    $assignment['subject_code']
);

?>

</strong>

<br>

<small>

<?php

echo htmlspecialchars(
    $assignment['subject_name'] ?? ''
);

?>

</small>

</td>


<td>

<?php

echo htmlspecialchars(
    $assignment['title']
);

?>

</td>


<td>

<?php

echo nl2br(
    htmlspecialchars(
        $assignment['description']
    )
);

?>

</td>


<td>

<?php

echo htmlspecialchars(
    $assignment['due_date']
);

?>

</td>


<td>


<a
href="edit_assignment.php?id=<?php
echo intval($assignment['id']);
?>"
class="edit"
>

✏️ Edit

</a>


<br>


<a
href="delete_assignment.php?id=<?php
echo intval($assignment['id']);
?>"
class="delete"
onclick="return confirm('Are you sure you want to delete this assignment?');"
>

🗑️ Delete

</a>


</td>


</tr>


<?php

}

?>


</table>


<?php

}else{

?>


<div class="empty">

<h3>📭 No Assignments Found</h3>

<p>

You have not created any assignments yet.

</p>

</div>


<?php

}

?>


</div>

</div>


<a
href="dashboard.php"
class="back"
>

⬅ Back to Dashboard

</a>


</div>


</body>

</html>