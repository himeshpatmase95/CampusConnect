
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
    SELECT role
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

if(
    !isset($_GET['id']) ||
    !is_numeric($_GET['id'])
){

    die("Invalid assignment ID.");

}

$assignment_id = intval($_GET['id']);


/* =========================
   DELETE ONLY OWN ASSIGNMENT
========================= */

$delete = mysqli_query($conn,"
    DELETE FROM assignments
    WHERE
        id='$assignment_id'
        AND teacher_id='$teacher_id'
");


if(!$delete){

    die(
        "Database Error: "
        . mysqli_error($conn)
    );

}


/* =========================
   REDIRECT
========================= */

header("Location: assignment.php?deleted=1");

exit();

?>

