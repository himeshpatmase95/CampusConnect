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


$teacher_id = intval($_SESSION['id']);


/* ==============================
   ADD NOTICE
   ============================== */

if(isset($_POST['submit'])){

    $title = trim($_POST['title'] ?? '');

    $description = trim($_POST['description'] ?? '');


    if($title == '' || $description == ''){

        $error = "Please fill all fields.";

    }else{

        $title = mysqli_real_escape_string(
            $conn,
            $title
        );

        $description = mysqli_real_escape_string(
            $conn,
            $description
        );


        /*
           IMPORTANT:
           Logged-in teacher ki user ID
           posted_by me save hogi.
        */

        $sql = "
            INSERT INTO notices
            (
                title,
                description,
                posted_by
            )
            VALUES
            (
                '$title',
                '$description',
                '$teacher_id'
            )
        ";


        if(mysqli_query($conn,$sql)){

            header("Location: notice.php?success=1");

            exit();

        }else{

            $error = mysqli_error($conn);

        }

    }

}


/* ==============================
   GET NOTICES WITH POSTER NAME
   ============================== */

$noticeQuery = mysqli_query(
    $conn,
    "
    SELECT
        notices.*,
        users.full_name AS poster_name,
        users.role AS poster_role
    FROM notices

    LEFT JOIN users
        ON notices.posted_by = users.id

    ORDER BY notices.id DESC
    "
);


if(!$noticeQuery){

    die(
        "Database Error: " .
        mysqli_error($conn)
    );

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Teacher - Notices | CampusConnect</title>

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


.container{

    width:94%;

    max-width:1100px;

    margin:30px auto;

}


.card{

    background:white;

    padding:25px;

    border-radius:10px;

    box-shadow:0 2px 8px #ddd;

    margin-bottom:25px;

}


.card h2{

    margin-top:0;

    color:#198754;

}


label{

    font-weight:bold;

}


input,
textarea{

    width:100%;

    padding:11px;

    margin-top:7px;

    margin-bottom:16px;

    border:1px solid #ccc;

    border-radius:5px;

}


textarea{

    resize:vertical;

}


button{

    background:#198754;

    color:white;

    border:none;

    padding:11px 20px;

    border-radius:5px;

    cursor:pointer;

    font-size:15px;

}


button:hover{

    background:#157347;

}


.success{

    background:#d1e7dd;

    color:#0f5132;

    padding:12px;

    border-radius:5px;

    margin-bottom:15px;

}


.error{

    background:#f8d7da;

    color:#842029;

    padding:12px;

    border-radius:5px;

    margin-bottom:15px;

}


.notice{

    background:white;

    border-left:5px solid #fd7e14;

    padding:20px;

    margin-bottom:18px;

    border-radius:8px;

    box-shadow:0 2px 7px #ddd;

}


.notice h3{

    margin-top:0;

    color:#fd7e14;

}


.notice p{

    color:#555;

    line-height:1.6;

}


.notice-info{

    margin-top:15px;

    padding-top:12px;

    border-top:1px solid #eee;

    font-size:13px;

    color:#777;

}


.posted-by{

    color:#198754;

    font-weight:bold;

}


.role{

    color:#777;

    font-size:12px;

}


.empty{

    text-align:center;

    padding:35px;

    color:#666;

}


.empty h2{

    color:#fd7e14;

}


@media(max-width:700px){

    .header{

        padding:15px;

    }


    .container{

        width:95%;

    }

}

</style>

</head>


<body>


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


<!-- ==============================
     CREATE NOTICE
     ============================== -->

<div class="card">


<h2>

📢 Create New Notice

</h2>


<?php

if(isset($_GET['success'])){

?>

<div class="success">

✅ Notice published successfully!

</div>

<?php

}


if(isset($error)){

?>

<div class="error">

❌

<?php

echo htmlspecialchars($error);

?>

</div>

<?php

}

?>


<form method="POST">


<label>

Notice Title

</label>


<input
type="text"
name="title"
placeholder="Enter notice title"
required
>


<label>

Notice Description

</label>


<textarea
name="description"
rows="6"
placeholder="Enter notice details..."
required
></textarea>


<button
type="submit"
name="submit"
>

📢 Publish Notice

</button>


</form>


</div>



<!-- ==============================
     PUBLISHED NOTICES
     ============================== -->

<div class="card">


<h2>

📋 Published Notices

</h2>


<?php

if(mysqli_num_rows($noticeQuery) > 0){

    while(
        $notice = mysqli_fetch_assoc(
            $noticeQuery
        )
    ){

?>


<div class="notice">


<h3>

📢

<?php

echo htmlspecialchars(
    $notice['title']
);

?>

</h3>


<p>

<?php

echo nl2br(
    htmlspecialchars(
        $notice['description']
    )
);

?>

</p>


<div class="notice-info">


<?php

if(!empty($notice['poster_name'])){

?>

👤 Posted By:

<span class="posted-by">

<?php

echo htmlspecialchars(
    $notice['poster_name']
);

?>

</span>


<span class="role">

(

<?php

echo ucfirst(
    htmlspecialchars(
        $notice['poster_role']
    )
);

?>

)

</span>


<?php

}else{

?>

👤 Posted By:

<span class="posted-by">

Unknown User

</span>

<?php

}

?>


<?php

if(!empty($notice['created_at'])){

?>

<br><br>

📅 Published:

<?php

echo htmlspecialchars(
    $notice['created_at']
);

?>

<?php

}

?>


</div>


</div>


<?php

    }

}else{

?>


<div class="empty">

<h2>

📭 No Notices

</h2>

<p>

No notices have been published yet.

</p>

</div>


<?php

}

?>


</div>


</div>


</body>

</html>