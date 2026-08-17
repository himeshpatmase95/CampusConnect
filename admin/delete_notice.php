<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    mysqli_query($conn,"DELETE FROM notices WHERE id='$id'");

}

header("Location: notice.php");
exit();
?>