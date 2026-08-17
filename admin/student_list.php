<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$search="";

if(isset($_GET['search'])){
    $search=mysqli_real_escape_string($conn,$_GET['search']);
}

$sql = "SELECT * FROM students";

if($search != ""){
    $sql .= " WHERE student_name LIKE '%$search%'
              OR roll_no LIKE '%$search%'
              OR email LIKE '%$search%'
              OR division LIKE '%$search%'";
}

$sql .= " ORDER BY roll_no ASC";

$result=mysqli_query($conn,$sql);

$total=mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>

<head>

<title>Student List</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
    margin:0;
}

.container{
    width:95%;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0px 0px 10px #ccc;
}

h2{
    text-align:center;
    color:#0d6efd;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

input[type=text]{
    width:300px;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    padding:10px 18px;
    background:#0d6efd;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#0b5ed7;
}

.add-btn{
    text-decoration:none;
    background:#198754;
    color:white;
    padding:10px 18px;
    border-radius:5px;
}

.add-btn:hover{
    background:#157347;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#0d6efd;
    color:white;
    padding:12px;
}

table td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

tr:nth-child(even){
    background:#f8f9fa;
}

</style>

</head>

<body>

<div class="container">

<h2>🎓 Student Management</h2>

<div class="top-bar">

<form method="GET">

<input
type="text"
name="search"
placeholder="Search by Name or Roll No"
value="<?php echo $search; ?>">

<button type="submit">

🔍 Search

</button>

</form>

<a
href="add_student.php"
class="add-btn">

➕ Add Student

</a>

</div>

<h3>

Total Students :
<?php echo $total; ?>

</h3>

<table>

<tr>
<th>ABC ID</th>
<th>Roll No</th>
<th>Name</th>
<th>Email</th>
<th>Specialization</th>
<th>Semester</th>
<th>Mobile</th>
<th>Action</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>
    <td><?php echo $row['student_id']; ?></td>

<td><?php echo $row['roll_no']; ?></td>

<td><?php echo $row['student_name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['specialization']; ?></td>

<td><?php echo $row['semester']; ?></td>

<td><?php echo $row['mobile']; ?></td>


<td>

<a
href="edit_student.php?id=<?php echo $row['id']; ?>"
style="color:green;font-weight:bold;text-decoration:none;">

✏️ Edit

</a>

&nbsp; | &nbsp;

<a
href="delete_student.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this student?')"
style="color:red;font-weight:bold;text-decoration:none;">

🗑 Delete

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="7">

No Students Found

</td>

</tr>

<?php

}

?>

</table>

<br>

<center>

<a href="dashboard.php" style="text-decoration:none;background:#0d6efd;color:white;padding:10px 20px;border-radius:5px;">

🏠 Back to Dashboard

</a>

</center>

</div>

</body>

</html>