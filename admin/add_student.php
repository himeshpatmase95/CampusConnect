<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$message="";

if(isset($_POST['save'])){

    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $roll_no = strtoupper(mysqli_real_escape_string($conn, trim($_POST['roll_no'])));
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $division = mysqli_real_escape_string($conn, $_POST['division']);
    $mobile = mysqli_real_escape_string($conn, trim($_POST['mobile']));

    // Auto Email
    $email = strtolower($roll_no)."@test.com";

    // Default Password
    $password = password_hash("123456", PASSWORD_DEFAULT);

    // Check Roll Number
    $checkRoll = mysqli_query($conn,"
    SELECT *
    FROM students
    WHERE roll_no='$roll_no'
    ");

    if(mysqli_num_rows($checkRoll)>0){

        $message="<script>alert('Roll Number already exists');</script>";

    }else{

        // Check Email
        $checkEmail = mysqli_query($conn,"
        SELECT *
        FROM users
        WHERE email='$email'
        ");

        if(mysqli_num_rows($checkEmail)>0){

            $message="<script>alert('Student Login already exists');</script>";

        }else{

            $studentInsert = mysqli_query($conn,"
            INSERT INTO students
            (student_name,roll_no,email,specialization,semester,division,mobile)
            VALUES
            ('$full_name','$roll_no','$email','$specialization','$semester','$division','$mobile')
            ");

            if(!$studentInsert){
                die("Student Error : ".mysqli_error($conn));
            }

            $userInsert = mysqli_query($conn,"
            INSERT INTO users
            (full_name,email,password,role)
            VALUES
            ('$full_name','$email','$password','student')
            ");

            if(!$userInsert){
                die("User Error : ".mysqli_error($conn));
            }

            echo "<script>
            alert('Student Added Successfully!');

            alert('Login Details\\n\\nEmail : ".$email."\\nPassword : 123456');

            window.location='student_list.php';
            </script>";

            exit();

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Student</title>

<style>

body{

background:#f4f6f9;
font-family:Arial, sans-serif;

}

.container{

width:700px;
margin:40px auto;
background:#fff;
padding:25px;
border-radius:10px;
box-shadow:0 0 10px #bbb;

}

h2{

text-align:center;
color:#0d6efd;

}

label{

font-weight:bold;
display:block;
margin-top:12px;

}

input,
select{

width:100%;
padding:11px;
margin-top:6px;
border:1px solid #ccc;
border-radius:5px;
box-sizing:border-box;

}

button{

width:100%;
padding:12px;
margin-top:20px;
background:#0d6efd;
color:#fff;
border:none;
border-radius:5px;
font-size:16px;
cursor:pointer;

}

button:hover{

background:#0b5ed7;

}

.info{

background:#e8f4ff;
border-left:5px solid #0d6efd;
padding:12px;
margin:15px 0;
border-radius:5px;

}

table{

width:100%;
border-collapse:collapse;
margin-top:20px;

}

table th{

background:#198754;
color:white;
padding:10px;

}

table td{

padding:10px;
border:1px solid #ddd;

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

<h2>🎓 Add Student</h2>

<div class="info">

<b>Default Login Password :</b> 123456<br>
<b>Email Format :</b> RollNumber@test.com

</div>

<form method="POST">

<label>Full Name</label>

<input
type="text"
name="full_name"
required>

<label>Roll Number</label>

<input
type="text"
name="roll_no"
placeholder="Example : BC240001CA"
required>

<label>Specialization</label>

<select name="specialization" required>

<option value="">Select Specialization</option>

<option value="AI & ML">AI & ML</option>

<option value="Data Science">Data Science</option>

</select>

<label>Semester</label>

<select name="semester" required>

<option value="">Select Semester</option>

<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5" selected>5</option>
<option value="6">6</option>
<option value="7">7</option>
<option value="8">8</option>

</select>

<label>Division</label>

<select name="division" required>

<option value="">Select Division</option>

<option value="A">A</option>
<option value="B">B</option>

</select>

<label>Mobile Number</label>

<input
type="text"
name="mobile"
maxlength="10"
placeholder="Enter Mobile Number"
required>

<br><br>

<button type="submit" name="save">

💾 Add Student

</button>

</form>

<hr>

<h3>📌 Student Login Details</h3>

<table>

<tr>

<th>Email Format</th>

<th>Password</th>

</tr>

<tr>

<td>

RollNumber@test.com

<br><br>

Example:

<br>

<b>BC240001CA@test.com</b>

</td>

<td style="text-align:center;">

<b>123456</b>

</td>

</tr>

</table>

<br>

<center>

<a href="student_list.php">

⬅ Back to Student List

</a>

</center>

</div>

</body>

</html>