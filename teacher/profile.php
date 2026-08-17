<?php

session_start();

include("../config/config.php");


/* ==============================
   CHECK LOGIN
   ============================== */

if(!isset($_SESSION['id'])){

    header("Location: ../login.php");

    exit();

}


$user_id = intval($_SESSION['id']);


/* ==============================
   GET TEACHER
   ============================== */

$query = mysqli_query(
    $conn,
    "SELECT *
     FROM users
     WHERE id='$user_id'
     LIMIT 1"
);


if(!$query){

    die("Database error: " . mysqli_error($conn));

}


$teacher = mysqli_fetch_assoc($query);


if(!$teacher){

    die("Teacher record not found.");

}


/* ==============================
   TEACHER INFORMATION
   ============================== */

$name = $teacher['full_name'] ?? 'Teacher';

$email = $teacher['email'] ?? '-';

$role = $teacher['role'] ?? 'teacher';

?>

<!DOCTYPE html>

<html>

<head>

<title>Teacher Profile - CampusConnect</title>

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>


<style>

*{
    box-sizing:border-box;
}


body{

    margin:0;

    font-family:Arial,sans-serif;

    background:#f4f6f9;

}


/* HEADER */

.header{

    background:#198754;

    color:white;

    padding:18px 30px;

    display:flex;

    justify-content:space-between;

    align-items:center;

}


.header h2{

    margin:0;

}


.dashboard{

    background:white;

    color:#198754;

    text-decoration:none;

    padding:9px 15px;

    border-radius:5px;

    font-weight:bold;

}


/* CONTAINER */

.container{

    width:94%;

    max-width:850px;

    margin:35px auto;

}


/* PROFILE CARD */

.profile-card{

    background:white;

    padding:35px;

    border-radius:12px;

    box-shadow:0 2px 10px #ddd;

}


/* PROFILE HEADER */

.profile-header{

    text-align:center;

    padding-bottom:25px;

    border-bottom:1px solid #eee;

}


.profile-icon{

    width:90px;

    height:90px;

    background:#198754;

    color:white;

    border-radius:50%;

    display:flex;

    align-items:center;

    justify-content:center;

    margin:auto;

    font-size:45px;

}


.profile-header h1{

    color:#198754;

    margin:15px 0 5px;

}


.profile-header p{

    color:#777;

    margin:0;

}


/* INFORMATION */

.info{

    margin-top:25px;

}


.row{

    display:flex;

    padding:15px 5px;

    border-bottom:1px solid #eee;

}


.label{

    width:35%;

    font-weight:bold;

    color:#444;

}


.value{

    width:65%;

    color:#555;

}


/* ROLE */

.role{

    display:inline-block;

    background:#d1e7dd;

    color:#198754;

    padding:6px 13px;

    border-radius:20px;

    font-weight:bold;

}


/* ACTIONS */

.actions{

    margin-top:30px;

    display:flex;

    gap:12px;

    flex-wrap:wrap;

}


.btn{

    color:white;

    text-decoration:none;

    padding:11px 18px;

    border-radius:6px;

    font-weight:bold;

}


.subject{

    background:#198754;

}


.attendance{

    background:#0d6efd;

}


.assignment{

    background:#6f42c1;

}


.notice{

    background:#fd7e14;

}


/* MOBILE */

@media(max-width:600px){

    .header{

        padding:15px;

    }


    .container{

        width:95%;

        margin:20px auto;

    }


    .profile-card{

        padding:22px;

    }


    .row{

        display:block;

    }


    .label{

        width:100%;

        margin-bottom:6px;

    }


    .value{

        width:100%;

    }

}

</style>

</head>


<body>


<!-- HEADER -->

<div class="header">


<h2>

🎓 CampusConnect

</h2>


<a
href="dashboard.php"
class="dashboard"
>

⬅ Dashboard

</a>


</div>



<div class="container">


<div class="profile-card">


<!-- PROFILE HEADER -->

<div class="profile-header">


<div class="profile-icon">

👨‍🏫

</div>


<h1>

<?php

echo htmlspecialchars($name);

?>

</h1>


<p>

Faculty / Teacher

</p>


</div>



<!-- INFORMATION -->

<div class="info">


<div class="row">


<div class="label">

Full Name

</div>


<div class="value">

<?php

echo htmlspecialchars($name);

?>

</div>


</div>



<div class="row">


<div class="label">

Email Address

</div>


<div class="value">

<?php

echo htmlspecialchars($email);

?>

</div>


</div>



<div class="row">


<div class="label">

Role

</div>


<div class="value">


<span class="role">

<?php

echo htmlspecialchars(
    ucfirst($role)
);

?>

</span>


</div>


</div>



<div class="row">


<div class="label">

Account ID

</div>


<div class="value">

<?php

echo htmlspecialchars(
    $user_id
);

?>

</div>


</div>


</div>



<!-- ACTION BUTTONS -->

<div class="actions">


<a
href="subjects.php"
class="btn subject"
>

📚 My Subjects

</a>


<a
href="attendance.php"
class="btn attendance"
>

📅 Attendance

</a>


<a
href="assignment.php"
class="btn assignment"
>

📝 Assignments

</a>


<a
href="notice.php"
class="btn notice"
>

📢 Notices

</a>


</div>


</div>


</div>


</body>

</html>