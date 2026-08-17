<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['submit'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $subject_code = mysqli_real_escape_string($conn,$_POST['subject']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $due_date = $_POST['due_date'];

    $teacher_id = $_SESSION['id'];

    mysqli_query($conn,"INSERT INTO assignments(subject_code,title,description,due_date,teacher_id)
    VALUES('$subject_code','$title','$description','$due_date','$teacher_id')");

    header("Location: assignment.php");
    exit();
}

$subjects = mysqli_query($conn,"SELECT * FROM subjects ORDER BY subject_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Assignment</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
}

.container{
    width:500px;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0px 0px 8px gray;
}

input,select,textarea{
    width:100%;
    padding:10px;
    margin-top:10px;
    margin-bottom:15px;
    box-sizing:border-box;
}

button{
    background:#0d6efd;
    color:white;
    padding:10px 20px;
    border:none;
    cursor:pointer;
    border-radius:5px;
}

button:hover{
    background:#0b5ed7;
}

a{
    text-decoration:none;
    color:#0d6efd;
}

</style>

</head>

<body>

<div class="container">

<h2>📝 Add Assignment</h2>

<form method="POST">

<label>Assignment Title</label>
<input type="text" name="title" required>

<label>Subject</label>
<select name="subject" required>

<option value="">Select Subject</option>

<?php while($row=mysqli_fetch_assoc($subjects)){ ?>

<option value="<?php echo $row['subject_code']; ?>">
    <?php echo $row['subject_code']." - ".$row['subject_name']; ?>
</option>

<?php } ?>

</select>

<label>Description</label>
<textarea name="description" rows="5" required></textarea>

<label>Due Date</label>
<input type="date" name="due_date" required>

<button type="submit" name="submit">Save Assignment</button>

</form>

<br>

<a href="assignment.php">⬅ Back</a>

</div>

</body>
</html>