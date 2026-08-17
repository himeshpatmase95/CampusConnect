<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: student_list.php");
    exit();
}

$id = intval($_GET['id']);

$result = mysqli_query($conn,"
SELECT * FROM students
WHERE id='$id'
");

$row = mysqli_fetch_assoc($result);

if(!$row){
    die("Student Not Found");
}

if(isset($_POST['update'])){

    $student_name=mysqli_real_escape_string($conn,$_POST['student_name']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);
    $mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
    $specialization=mysqli_real_escape_string($conn,$_POST['specialization']);
    $semester=mysqli_real_escape_string($conn,$_POST['semester']);
    $status=mysqli_real_escape_string($conn,$_POST['status']);

    mysqli_query($conn,"
    UPDATE students
    SET
    student_name='$student_name',
    email='$email',
    mobile='$mobile',
    specialization='$specialization',
    semester='$semester',
    status='$status'
    WHERE id='$id'
    ");

    echo "<script>
    alert('Student Updated Successfully');
    window.location='student_list.php';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Student</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
}

.container{
    width:650px;
    margin:30px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0px 0px 10px #ccc;
}

h2{
    text-align:center;
    color:#0d6efd;
}

label{
    font-weight:bold;
}

input,select{
    width:100%;
    padding:10px;
    margin-top:8px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    background:#198754;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#157347;
}

.readonly{
    background:#eee;
}

</style>

</head>

<body>

<div class="container">

<h2>✏ Edit Student</h2>

<form method="POST">

<label>ABC ID</label>
<input
type="text"
class="readonly"
value="<?php echo $row['student_id']; ?>"
readonly>

<label>Roll Number</label>
<input
type="text"
class="readonly"
value="<?php echo $row['roll_no']; ?>"
readonly>

<label>Student Name</label>
<input
type="text"
name="student_name"
value="<?php echo $row['student_name']; ?>"
required>

<label>Email</label>
<input
type="email"
name="email"
value="<?php echo $row['email']; ?>"
required>

<label>Mobile</label>
<input
type="text"
name="mobile"
value="<?php echo $row['mobile']; ?>"
required>

<label>Specialization</label>
<input
type="text"
name="specialization"
value="<?php echo $row['specialization']; ?>"
required>

<label>Semester</label>
<input
type="number"
name="semester"
value="<?php echo $row['semester']; ?>"
required>

<label>Status</label>

<select name="status">

<option value="Active" <?php if($row['status']=="Active") echo "selected"; ?>>Active</option>

<option value="Inactive" <?php if($row['status']=="Inactive") echo "selected"; ?>>Inactive</option>

</select>

<button type="submit" name="update">
💾 Update Student
</button>

</form>

<br><br>

<center>

<a href="student_list.php"
style="
text-decoration:none;
background:#0d6efd;
color:white;
padding:10px 20px;
border-radius:5px;">

⬅ Back to Student List

</a>

</center>

</div>

</body>

</html>