<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location: assignment.php");
    exit();
}

$id = intval($_GET['id']);

/* UPDATE ASSIGNMENT */
if(isset($_POST['update'])){

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subject_code = mysqli_real_escape_string($conn, $_POST['subject']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);

    $sql = "UPDATE assignments SET
            subject_code='$subject_code',
            title='$title',
            description='$description',
            due_date='$due_date'
            WHERE id='$id'";

    if(mysqli_query($conn, $sql)){
        header("Location: assignment.php?updated=1");
        exit();
    }else{
        $error = mysqli_error($conn);
    }
}

/* GET ASSIGNMENT */
$result = mysqli_query(
    $conn,
    "SELECT * FROM assignments WHERE id='$id' LIMIT 1"
);

if(!$result || mysqli_num_rows($result)==0){
    die("Assignment not found.");
}

$assignment = mysqli_fetch_assoc($result);

/* GET SUBJECTS */
$subjects = mysqli_query(
    $conn,
    "SELECT * FROM subjects ORDER BY subject_name ASC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Assignment - CampusConnect</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:30px;
}

.container{
    max-width:600px;
    margin:auto;
}

.box{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px #ddd;
}

h2{
    color:#0d6efd;
}

label{
    font-weight:bold;
}

input,
select,
textarea{
    width:100%;
    padding:11px;
    margin-top:7px;
    margin-bottom:18px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

button{
    background:#198754;
    color:white;
    border:none;
    padding:11px 20px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#157347;
}

.back{
    display:inline-block;
    margin-top:15px;
    background:#6c757d;
    color:white;
    padding:10px 18px;
    text-decoration:none;
    border-radius:5px;
}

.error{
    background:#f8d7da;
    color:#842029;
    padding:10px;
    margin-bottom:15px;
    border-radius:5px;
}

</style>

</head>

<body>

<div class="container">

<div class="box">

<h2>✏️ Edit Assignment</h2>

<?php if(isset($error)){ ?>

<div class="error">
<?php echo htmlspecialchars($error); ?>
</div>

<?php } ?>

<form method="POST">

<label>Assignment Title</label>

<input
type="text"
name="title"
value="<?php echo htmlspecialchars($assignment['title']); ?>"
required
>

<label>Subject</label>

<select name="subject" required>

<?php while($row=mysqli_fetch_assoc($subjects)){ ?>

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
    $row['subject_code']." - ".$row['subject_name']
);
?>

</option>

<?php } ?>

</select>

<label>Description</label>

<textarea
name="description"
rows="6"
required
><?php echo htmlspecialchars($assignment['description']); ?></textarea>

<label>Due Date</label>

<input
type="date"
name="due_date"
value="<?php echo htmlspecialchars($assignment['due_date']); ?>"
required
>

<button type="submit" name="update">
💾 Update Assignment
</button>

</form>

<a href="assignment.php" class="back">
⬅ Back to Assignments
</a>

</div>

</div>

</body>
</html>