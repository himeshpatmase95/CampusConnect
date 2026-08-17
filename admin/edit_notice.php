<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM notices WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);

    mysqli_query($conn,"UPDATE notices
    SET title='$title',
    description='$description'
    WHERE id='$id'");

    header("Location: notice.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Notice</title>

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

input,textarea{
    width:100%;
    padding:10px;
    margin-top:10px;
    margin-bottom:15px;
}

button{
    background:#0d6efd;
    color:white;
    padding:10px 20px;
    border:none;
    cursor:pointer;
}
</style>

</head>

<body>

<div class="container">

<h2>✏ Edit Notice</h2>

<form method="POST">

<label>Title</label>
<input type="text" name="title"
value="<?php echo $row['title']; ?>" required>

<label>Description</label>
<textarea name="description" rows="5" required><?php echo $row['description']; ?></textarea>

<button type="submit" name="update">
Update Notice
</button>

</form>

</div>

</body>
</html>