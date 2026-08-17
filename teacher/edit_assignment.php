
<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

/* =========================
   TEACHER ROLE CHECK
========================= */

$teacher_id = intval($_SESSION['id']);

$userQuery = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE id='$teacher_id'
    LIMIT 1
");

$user = mysqli_fetch_assoc($userQuery);

if(!$user || strtolower($user['role'] ?? '') !== 'teacher'){
    die("Access denied.");
}


/* =========================
   GET ASSIGNMENT ID
========================= */

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("Invalid assignment ID.");
}

$assignment_id = intval($_GET['id']);


/* =========================
   GET ASSIGNMENT
   ONLY OWN ASSIGNMENT
========================= */

$assignmentQuery = mysqli_query($conn,"
    SELECT *
    FROM assignments
    WHERE id='$assignment_id'
    AND teacher_id='$teacher_id'
    LIMIT 1
");

if(!$assignmentQuery){
    die("Database Error: " . mysqli_error($conn));
}

$assignment = mysqli_fetch_assoc($assignmentQuery);

if(!$assignment){
    die("Assignment not found or access denied.");
}


/* =========================
   UPDATE ASSIGNMENT
========================= */

if(isset($_POST['update'])){

    $title = mysqli_real_escape_string(
        $conn,
        trim($_POST['title'])
    );

    $subject_code = mysqli_real_escape_string(
        $conn,
        trim($_POST['subject'])
    );

    $description = mysqli_real_escape_string(
        $conn,
        trim($_POST['description'])
    );

    $due_date = mysqli_real_escape_string(
        $conn,
        trim($_POST['due_date'])
    );


    if(
        $title === "" ||
        $subject_code === "" ||
        $description === "" ||
        $due_date === ""
    ){

        $error = "All fields are required.";

    }else{

        /* Check subject belongs to this teacher */

        $teacherName = $user['full_name'];

        $teacherNameSafe = mysqli_real_escape_string(
            $conn,
            $teacherName
        );

        $subjectCheck = mysqli_query($conn,"
            SELECT *
            FROM subjects
            WHERE subject_code='$subject_code'
            AND faculty_name='$teacherNameSafe'
            LIMIT 1
        ");

        if(!$subjectCheck || mysqli_num_rows($subjectCheck) == 0){

            $error = "You can only select your assigned subject.";

        }else{

            $update = mysqli_query($conn,"
                UPDATE assignments
                SET
                    subject_code='$subject_code',
                    title='$title',
                    description='$description',
                    due_date='$due_date'
                WHERE
                    id='$assignment_id'
                    AND teacher_id='$teacher_id'
            ");

            if($update){

                header("Location: assignment.php?updated=1");
                exit();

            }else{

                $error = mysqli_error($conn);

            }

        }

    }

}


/* =========================
   GET TEACHER SUBJECTS
========================= */

$teacherName = $user['full_name'];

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

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<title>Edit Assignment | CampusConnect</title>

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

    color:#222;

}


/* =========================
   HEADER
========================= */

.header{

    background:
    linear-gradient(
        135deg,
        #003b73,
        #0066b3
    );

    color:white;

    padding:18px 5%;

    display:flex;

    justify-content:space-between;

    align-items:center;

}


.header h2{

    margin:0;

}


.dashboard{

    background:white;

    color:#003b73;

    text-decoration:none;

    padding:10px 16px;

    border-radius:7px;

    font-weight:bold;

}


/* =========================
   CONTAINER
========================= */

.container{

    width:94%;

    max-width:800px;

    margin:35px auto;

}


/* =========================
   CARD
========================= */

.card{

    background:white;

    padding:28px;

    border-radius:14px;

    box-shadow:
    0 4px 15px rgba(0,0,0,.08);

    border-top:5px solid #6f42c1;

}


.card h1{

    margin:0 0 20px;

    color:#003b73;

}


/* =========================
   FORM
========================= */

label{

    display:block;

    font-weight:bold;

    color:#333;

    margin-bottom:6px;

}


input,
select,
textarea{

    width:100%;

    padding:12px;

    margin-bottom:18px;

    border:1px solid #ced4da;

    border-radius:7px;

    font-size:14px;

    outline:none;

}


input:focus,
select:focus,
textarea:focus{

    border-color:#0066b3;

    box-shadow:
    0 0 0 3px rgba(0,102,179,.1);

}


textarea{

    resize:vertical;

}


/* =========================
   BUTTON
========================= */

button{

    width:100%;

    padding:12px;

    background:#003b73;

    color:white;

    border:none;

    border-radius:7px;

    font-size:15px;

    font-weight:bold;

    cursor:pointer;

}


button:hover{

    background:#0066b3;

}


/* =========================
   ERROR
========================= */

.error{

    background:#f8d7da;

    color:#842029;

    padding:12px;

    border-radius:7px;

    margin-bottom:18px;

    font-size:14px;

}


/* =========================
   BACK
========================= */

.back{

    display:inline-block;

    margin-top:20px;

    background:#6c757d;

    color:white;

    text-decoration:none;

    padding:10px 18px;

    border-radius:7px;

    font-weight:bold;

}


/* =========================
   MOBILE
========================= */

@media(max-width:600px){

    .header{

        padding:15px;

        flex-direction:column;

        gap:12px;

        text-align:center;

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


<div class="header">

<h2>
🎓 CampusConnect Teacher Panel
</h2>

<a
href="assignment.php"
class="dashboard"
>

⬅ Assignments

</a>

</div>


<div class="container">


<div class="card">


<h1>
✏️ Edit Assignment
</h1>


<?php if(isset($error)){ ?>

<div class="error">

❌
<?php echo htmlspecialchars($error); ?>

</div>

<?php } ?>


<form method="POST">


<label>
Assignment Title
</label>

<input
type="text"
name="title"
value="<?php echo htmlspecialchars($assignment['title']); ?>"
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
Select Subject
</option>

<?php

if($subjects){

    while($row = mysqli_fetch_assoc($subjects)){

?>

<option
value="<?php echo htmlspecialchars($row['subject_code']); ?>"
<?php
if($row['subject_code'] == $assignment['subject_code']){
    echo "selected";
}
?>
>

<?php

echo htmlspecialchars(
    $row['subject_code']
    . " - "
    . $row['subject_name']
);

?>

</option>

<?php

    }

}

?>

</select>


<label>
Description
</label>

<textarea
name="description"
rows="6"
required
><?php echo htmlspecialchars($assignment['description']); ?></textarea>


<label>
Due Date
</label>

<input
type="date"
name="due_date"
value="<?php echo htmlspecialchars($assignment['due_date']); ?>"
required
>


<button
type="submit"
name="update"
>

💾 Update Assignment

</button>


</form>


<a
href="assignment.php"
class="back"
>

⬅ Back to Assignments

</a>


</div>

</div>


</body>

</html>

