<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$message="";


if(isset($_POST['save'])){

    $teacher_name = mysqli_real_escape_string($conn, trim($_POST['teacher_name']));
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $subject_code = mysqli_real_escape_string($conn, $_POST['subject_code']);

    // Auto Generate Email
    $nameParts = explode(" ", $teacher_name);

    if(count($nameParts) >= 2){
        $email = strtolower($nameParts[1])."@jd.com";
    }else{
        $email = strtolower($nameParts[0])."@jd.com";
    }

    // Default Password = 123456
    $password = password_hash("123456", PASSWORD_DEFAULT);

    // Get Subject Details
    $subject = mysqli_query($conn,"
    SELECT *
    FROM subjects
    WHERE subject_code='$subject_code'
    ");

    $subjectRow = mysqli_fetch_assoc($subject);

    if(!$subjectRow){

        $message="<script>alert('Invalid Subject Selected');</script>";

    }else{

        $subject_name = $subjectRow['subject_name'];

        // Check Duplicate Email
        $check = mysqli_query($conn,"
        SELECT *
        FROM users
        WHERE email='$email'
        ");

        if(mysqli_num_rows($check)>0){

            $message="<script>alert('Teacher already exists');</script>";

    }else{
                    // Insert into teachers table
            $teacherInsert = mysqli_query($conn,"
            INSERT INTO teachers
            (teacher_name,email,subject_name,subject_code,specialization)
            VALUES
            ('$teacher_name','$email','$subject_name','$subject_code','$specialization')
            ");

            if(!$teacherInsert){
                die("Teacher Error : ".mysqli_error($conn));
            }

            // Insert into users table
            $userInsert = mysqli_query($conn,"
            INSERT INTO users
            (full_name,email,password,role)
            VALUES
            ('$teacher_name','$email','$password','teacher')
            ");

            if(!$userInsert){
                die("User Error : ".mysqli_error($conn));
            }

            echo "<script>
            alert('Teacher Added Successfully!');

            alert('Login Details\n\nEmail : ".$email."\nPassword : 123456');

            window.location='teachers.php';
            </script>";

            exit();

        }

    }

}

        $subject_name=$subjectRow['subject_name'];

        $check=mysqli_query($conn,"
        SELECT *
        FROM users
        WHERE email='$email'
        ");

        if(mysqli_num_rows($check)>0){

            $message="<script>alert('Email already exists');</script>";

        }else{

            mysqli_query($conn,"
            INSERT INTO teachers
            (teacher_name,email,subject_name,subject_code,specialization)
            VALUES
            ('$teacher_name','$email','$subject_name','$subject_code','$specialization')
            ");

            mysqli_query($conn,"
            INSERT INTO users
            (full_name,email,password,role)
            VALUES
            ('$teacher_name','$email','$password','teacher')
            ");

            echo "<script>
            alert('Teacher Added Successfully');
            window.location='teachers.php';
            </script>";

            exit();

        }

    



$subjects=mysqli_query($conn,"
SELECT *
FROM subjects
ORDER BY subject_code
ASC
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Teacher</title>

<style>

body{

background:#f4f6f9;
font-family:Arial;

}

.container{

width:650px;
margin:40px auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0px 0px 10px #bbb;

}

h2{

text-align:center;
color:#0d6efd;

}

label{

font-weight:bold;

}

input,
select{

width:100%;
padding:11px;
margin-top:8px;
margin-bottom:15px;
box-sizing:border-box;
border:1px solid #ccc;
border-radius:5px;

}

button{

width:100%;
padding:12px;
background:#0d6efd;
color:white;
border:none;
font-size:16px;
cursor:pointer;
border-radius:5px;

}

button:hover{

background:#0b5ed7;

}

a{

text-decoration:none;
color:#0d6efd;
font-weight:bold;

}

</style>

</head>

<body>

<?php echo $message; ?>

<div class="container">

<h2>👨‍🏫 Add Teacher</h2>

<form method="POST">

<label>Teacher Name</label>

<input
type="text"
name="teacher_name"
required>

<p style="color:green;font-weight:bold;">
Default Login Password : <b>123456</b><br>
Teacher Email automatically generate hoga (Example: vanish@jd.com)
</p>

<label>Select Subject</label>

<select
name="subject_code"
required>

<option value="">Select Subject</option>

<?php
while($row=mysqli_fetch_assoc($subjects)){
?>

<option value="<?php echo $row['subject_code']; ?>">

<?php
echo $row['subject_code']." - ".$row['subject_name'];
?>

</option>

<?php
}
?>

</select>

<label>Specialization</label>

<select
name="specialization"
required>

<option value="">Select Specialization</option>

<option value="AI & ML">AI & ML</option>

<option value="Data Science">Data Science</option>

<option value="Common">Common</option>

</select>

<br>

<button type="submit" name="save">
💾 Add Teacher
</button>

</form>
<hr>

<h3>📌 Teacher Login Details</h3>

<table style="width:100%; border-collapse:collapse; margin-top:10px;">

<tr style="background:#198754;color:white;">
    <th style="padding:10px;">Username Format</th>
    <th>Password</th>
</tr>

<tr>
    <td style="padding:10px;">
        firstname@jd.com
        <br><br>
        Example:
        <br>
        Prof. Vanish Barewar → <b>vanish@jd.com</b>
    </td>

    <td style="text-align:center;">
        <b>123456</b>
    </td>
</tr>

</table>

<br>

<center>

<a href="teachers.php">
⬅ Back to Teachers List
</a>

</center>

</div>

</body>
</html>

<br>

<center>

<a href="teachers.php">
⬅ Back to Teachers List
</a>

</center>

</div>

</body>
</html>