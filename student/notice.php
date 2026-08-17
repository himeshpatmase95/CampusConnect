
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


/* ==============================
   GET LOGGED-IN USER
============================== */

$user_id = intval($_SESSION['id']);

$userQuery = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE id='$user_id'
    LIMIT 1
");

$user = mysqli_fetch_assoc($userQuery);

if(!$user){

    die("User record not found.");

}


/* ==============================
   GET NOTICES + UPLOADER NAME
============================== */

$noticeQuery = mysqli_query($conn,"

    SELECT
        notices.*,
        users.full_name AS posted_by_name

    FROM notices

    LEFT JOIN users
        ON notices.posted_by = users.id

    ORDER BY notices.id DESC

");


if(!$noticeQuery){

    die(
        "Notice Database Error: "
        . mysqli_error($conn)
    );

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Notices - CampusConnect</title>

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

    font-family:Arial,Helvetica,sans-serif;

    background:#f5f7fb;

    color:#222;

}


/* ==============================
   COLLEGE HEADER
============================== */

.college-header{

    background:white;

    border-bottom:1px solid #ddd;

    padding:12px 5%;

    display:flex;

    align-items:center;

    gap:15px;

}

.college-logo{

    width:62px;

    height:62px;

    object-fit:contain;

}

.college-info h2{

    margin:0;

    color:#123b7a;

    font-size:20px;

}

.college-info p{

    margin:4px 0 0;

    color:#777;

    font-size:13px;

}


/* ==============================
   NAVBAR
============================== */

.navbar{

    background:#123b7a;

    color:white;

    padding:14px 5%;

    display:flex;

    justify-content:space-between;

    align-items:center;

}

.brand{

    font-size:19px;

    font-weight:bold;

}

.dashboard{

    text-decoration:none;

    color:white;

    background:#ffffff22;

    border:1px solid #ffffff55;

    padding:8px 14px;

    border-radius:6px;

    font-weight:bold;

}


/* ==============================
   CONTAINER
============================== */

.container{

    width:92%;

    max-width:1000px;

    margin:35px auto;

}


/* ==============================
   PAGE HEADER
============================== */

.notice-header{

    background:white;

    padding:25px;

    border-radius:10px;

    box-shadow:0 2px 10px rgba(0,0,0,.08);

    border-top:5px solid #123b7a;

    margin-bottom:25px;

}

.notice-header h1{

    margin:0;

    color:#123b7a;

    font-size:27px;

}

.notice-header p{

    margin:8px 0 0;

    color:#666;

}


/* ==============================
   NOTICE CARD
============================== */

.notice-card{

    background:white;

    padding:25px;

    margin-bottom:20px;

    border-radius:10px;

    box-shadow:0 2px 10px rgba(0,0,0,.08);

    border-left:5px solid #fd7e14;

    transition:.2s;

}

.notice-card:hover{

    transform:translateY(-2px);

    box-shadow:0 5px 16px rgba(0,0,0,.12);

}


/* ==============================
   NOTICE TITLE
============================== */

.notice-title{

    margin:0 0 12px;

    color:#123b7a;

    font-size:21px;

    line-height:1.4;

}


/* ==============================
   DESCRIPTION
============================== */

.notice-description{

    color:#555;

    line-height:1.7;

    font-size:15px;

}


/* ==============================
   NOTICE FOOTER
============================== */

.notice-footer{

    margin-top:20px;

    padding-top:15px;

    border-top:1px solid #eee;

    display:flex;

    justify-content:space-between;

    align-items:center;

    gap:15px;

    flex-wrap:wrap;

    color:#666;

    font-size:13px;

}


/* ==============================
   UPLOADER
============================== */

.posted-by{

    display:inline-flex;

    align-items:center;

    gap:7px;

    background:#eef4ff;

    color:#123b7a;

    padding:7px 11px;

    border-radius:20px;

    font-weight:bold;

}


/* ==============================
   DATE
============================== */

.notice-date{

    color:#666;

}


/* ==============================
   EMPTY
============================== */

.empty{

    background:white;

    padding:50px 25px;

    text-align:center;

    border-radius:10px;

    box-shadow:0 2px 10px rgba(0,0,0,.08);

}

.empty-icon{

    font-size:55px;

}

.empty h2{

    color:#123b7a;

    margin:10px 0;

}

.empty p{

    color:#777;

}


/* ==============================
   MOBILE
============================== */

@media(max-width:650px){

    .college-header{

        padding:10px 15px;

    }

    .college-logo{

        width:50px;

        height:50px;

    }

    .college-info h2{

        font-size:15px;

    }

    .college-info p{

        font-size:11px;

    }

    .navbar{

        padding:12px 15px;

    }

    .brand{

        font-size:16px;

    }

    .dashboard{

        padding:7px 10px;

        font-size:12px;

    }

    .container{

        width:94%;

        margin:20px auto;

    }

    .notice-header{

        padding:20px;

    }

    .notice-header h1{

        font-size:22px;

    }

    .notice-card{

        padding:20px;

    }

    .notice-title{

        font-size:18px;

    }

    .notice-footer{

        align-items:flex-start;

        flex-direction:column;

    }

}

</style>

</head>


<body>


<!-- ==============================
     COLLEGE HEADER
============================== -->

<div class="college-header">

<img
src="../jdcoem logo.jpeg"
alt="JDCOEM Logo"
class="college-logo"
>

<div class="college-info">

<h2>
J D College of Engineering & Management
</h2>

<p>
An Autonomous Institute • Nagpur
</p>

</div>

</div>


<!-- ==============================
     NAVBAR
============================== -->

<div class="navbar">

<div class="brand">

🎓 CampusConnect ERP

</div>


<a
href="dashboard.php"
class="dashboard"
>

⬅ Dashboard

</a>

</div>


<!-- ==============================
     MAIN
============================== -->

<div class="container">


<!-- PAGE HEADER -->

<div class="notice-header">

<h1>
📢 College Notices
</h1>

<p>
Important announcements and notices published by the college, teachers and administrators.
</p>

</div>


<!-- ==============================
     NOTICE LIST
============================== -->

<?php

if(mysqli_num_rows($noticeQuery) > 0){

    while($notice = mysqli_fetch_assoc($noticeQuery)){

        $title =
            $notice['title']
            ?? 'Notice';

        $description =
            $notice['description']
            ?? $notice['notice']
            ?? '';

        $postedBy =
            trim(
                $notice['posted_by_name']
                ?? ''
            );

        if($postedBy == ''){

            $postedBy = "CampusConnect Admin";

        }

?>

<div class="notice-card">


<!-- TITLE -->

<h2 class="notice-title">

📢

<?php

echo htmlspecialchars(
    $title
);

?>

</h2>


<!-- DESCRIPTION -->

<div class="notice-description">

<?php

echo nl2br(
    htmlspecialchars(
        $description
    )
);

?>

</div>


<!-- FOOTER -->

<div class="notice-footer">


<!-- UPLOADED BY -->

<div class="posted-by">

👤

<span>

Uploaded By:

<?php

echo htmlspecialchars(
    $postedBy
);

?>

</span>

</div>


<!-- DATE -->

<?php

if(!empty($notice['created_at'])){

?>

<div class="notice-date">

📅

Published:

<?php

echo htmlspecialchars(
    $notice['created_at']
);

?>

</div>

<?php

}

?>


</div>


</div>

<?php

    }

}else{

?>

<!-- EMPTY -->

<div class="empty">

<div class="empty-icon">

📭

</div>

<h2>

No Notices Available

</h2>

<p>

There are currently no notices published.

</p>

</div>

<?php

}

?>


</div>


</body>

</html>
