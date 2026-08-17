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

$query = mysqli_query(
    $conn,
    "DELETE FROM assignments WHERE id='$id'"
);

if($query){
    header("Location: assignment.php?deleted=1");
    exit();
}else{
    die("Delete Error: " . mysqli_error($conn));
}

?>