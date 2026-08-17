<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id'])){
    echo "<script>
    alert('Invalid Request');
    window.location='student_list.php';
    </script>";
    exit();
}

$id = intval($_GET['id']);

// Check Student Exists
$check = mysqli_query($conn,"
SELECT *
FROM students
WHERE id='$id'
");

if(mysqli_num_rows($check)==0){

    echo "<script>
    alert('Student Not Found');
    window.location='student_list.php';
    </script>";
    exit();

}

// Delete Student
$delete = mysqli_query($conn,"
DELETE FROM students
WHERE id='$id'
");

if($delete){

    echo "<script>
    alert('Student Deleted Successfully');
    window.location='student_list.php';
    </script>";

}else{

    die("Delete Error : ".mysqli_error($conn));

}
?>