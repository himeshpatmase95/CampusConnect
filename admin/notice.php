
<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}


/* ==============================
   GET NOTICES
============================== */

$result = mysqli_query($conn,"
    SELECT
        notices.*,
        users.full_name AS poster_name,
        users.role AS poster_role
    FROM notices
    LEFT JOIN users
        ON notices.posted_by = users.id
    ORDER BY notices.created_at DESC
");


if(!$result){
    die("Database Error: " . mysqli_error($conn));
}


$totalNotices = mysqli_num_rows($result);

?>

<!DOCTYPE html>

<html>

<head>

<title>Notice Board - CampusConnect</title>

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
    background:#f4f7fb;
    color:#222;
}

/* ==============================
   HEADER
============================== */

.header{
    background:#123b7a;
    color:white;
    padding:15px 5%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
}

.header-left{
    display:flex;
    align-items:center;
    gap:12px;
}

.logo{
    width:50px;
    height:50px;
    object-fit:contain;
    background:white;
    border-radius:6px;
    padding:3px;
}

.header-title h2{
    margin:0;
    font-size:20px;
}

.header-title p{
    margin:4px 0 0;
    font-size:12px;
    opacity:.85;
}

.dashboard{
    background:white;
    color:#123b7a;
    text-decoration:none;
    padding:10px 16px;
    border-radius:6px;
    font-weight:bold;
    white-space:nowrap;
}

.dashboard:hover{
    background:#eef4ff;
}

/* ==============================
   CONTAINER
============================== */

.container{
    width:94%;
    max-width:1450px;
    margin:30px auto;
}

/* ==============================
   PAGE TITLE
============================== */

.page-title{
    margin-bottom:22px;
}

.page-title h1{
    margin:0;
    color:#123b7a;
    font-size:27px;
}

.page-title p{
    margin:7px 0 0;
    color:#6c757d;
}

/* ==============================
   STAT + ADD
============================== */

.top-section{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    margin-bottom:22px;
}

.stat-card{
    background:white;
    padding:16px 22px;
    border-radius:9px;
    box-shadow:0 2px 10px rgba(0,0,0,.07);
    border-left:5px solid #fd7e14;
    min-width:200px;
}

.stat-icon{
    font-size:24px;
}

.stat-card h3{
    margin:5px 0 2px;
    color:#123b7a;
    font-size:24px;
}

.stat-card p{
    margin:0;
    color:#6c757d;
    font-size:13px;
}

.add-btn{
    display:inline-block;
    background:#123b7a;
    color:white;
    text-decoration:none;
    padding:12px 18px;
    border-radius:6px;
    font-weight:bold;
}

.add-btn:hover{
    background:#0d2d60;
}

/* ==============================
   MAIN CARD
============================== */

.card{
    background:white;
    padding:25px;
    border-radius:11px;
    box-shadow:0 2px 10px rgba(0,0,0,.07);
}

.card-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.card-header h2{
    margin:0;
    color:#123b7a;
    font-size:21px;
}

/* ==============================
   TABLE
============================== */

.table-wrapper{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1050px;
}

thead th{
    background:#123b7a;
    color:white;
    padding:14px 12px;
    text-align:center;
    white-space:nowrap;
    font-size:13px;
}

tbody td{
    padding:13px 12px;
    text-align:center;
    border-bottom:1px solid #e9ecef;
    vertical-align:top;
    font-size:14px;
}

tbody tr:nth-child(even){
    background:#f8fafc;
}

tbody tr:hover{
    background:#eef4ff;
}

/* ==============================
   ID
============================== */

.id-badge{
    display:inline-block;
    background:#eef4ff;
    color:#123b7a;
    padding:5px 9px;
    border-radius:5px;
    font-weight:bold;
}

/* ==============================
   NOTICE TITLE
============================== */

.notice-title{
    font-weight:bold;
    color:#123b7a;
    text-align:left;
    min-width:180px;
}

/* ==============================
   DESCRIPTION
============================== */

.description{
    text-align:left;
    max-width:500px;
    line-height:1.55;
    color:#555;
}

/* ==============================
   POSTED BY
============================== */

.posted-user{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:9px;
}

.user-icon{
    width:34px;
    height:34px;
    border-radius:50%;
    background:#eef4ff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:16px;
}

.posted-name{
    font-weight:bold;
    color:#198754;
    white-space:nowrap;
}

.role{
    display:block;
    margin-top:4px;
    font-size:11px;
    color:#6c757d;
}

/* ==============================
   DATE
============================== */

.date-badge{
    display:inline-block;
    background:#f1f3f5;
    color:#495057;
    padding:7px 10px;
    border-radius:5px;
    white-space:nowrap;
    font-size:12px;
}

/* ==============================
   ACTIONS
============================== */

.actions{
    white-space:nowrap;
}

.edit{
    display:inline-block;
    background:#e8f1ff;
    color:#0d6efd;
    padding:6px 10px;
    border-radius:5px;
    text-decoration:none;
    font-weight:bold;
    font-size:12px;
}

.edit:hover{
    background:#d8e8ff;
}

.delete{
    display:inline-block;
    background:#fdeaea;
    color:#dc3545;
    padding:6px 10px;
    border-radius:5px;
    text-decoration:none;
    font-weight:bold;
    font-size:12px;
}

.delete:hover{
    background:#f8d7da;
}

/* ==============================
   EMPTY
============================== */

.empty{
    text-align:center;
    padding:55px 20px;
    color:#6c757d;
}

.empty-icon{
    font-size:48px;
}

.empty h3{
    color:#123b7a;
    margin:12px 0 5px;
}

/* ==============================
   BACK
============================== */

.back{
    display:inline-block;
    margin-top:20px;
    background:#123b7a;
    color:white;
    padding:10px 18px;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
}

.back:hover{
    background:#0d2d60;
}

/* ==============================
   MOBILE
============================== */

@media(max-width:700px){

    .header{
        padding:12px 15px;
    }

    .header-title h2{
        font-size:16px;
    }

    .header-title p{
        display:none;
    }

    .logo{
        width:42px;
        height:42px;
    }

    .dashboard{
        padding:8px 11px;
        font-size:13px;
    }

    .container{
        width:94%;
        margin:20px auto;
    }

    .page-title h1{
        font-size:23px;
    }

    .top-section{
        display:block;
    }

    .stat-card{
        margin-bottom:12px;
    }

    .add-btn{
        width:100%;
        text-align:center;
    }

    .card{
        padding:15px;
    }

    .card-header{
        display:block;
    }

}

</style>

</head>

<body>


<!-- ==============================
     HEADER
============================== -->

<div class="header">

    <div class="header-left">

        <img
            src="../jdcoem logo.jpeg"
            alt="JDCOEM Logo"
            class="logo"
        >

        <div class="header-title">

            <h2>
                🎓 CampusConnect
            </h2>

            <p>
                J D College of Engineering & Management • Admin Panel
            </p>

        </div>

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


    <div class="page-title">

        <h1>
            📢 Notice Board
        </h1>

        <p>
            Manage important college announcements and notices.
        </p>

    </div>


    <!-- TOP SECTION -->

    <div class="top-section">


        <div class="stat-card">

            <div class="stat-icon">
                📢
            </div>

            <h3>
                <?php echo $totalNotices; ?>
            </h3>

            <p>
                Total Notices
            </p>

        </div>


        <a
            href="add_notice.php"
            class="add-btn"
        >

            ➕ Add New Notice

        </a>


    </div>


    <!-- NOTICE CARD -->

    <div class="card">


        <div class="card-header">

            <h2>
                📋 All Notices
            </h2>

        </div>


        <div class="table-wrapper">


        <?php

        if($totalNotices > 0){

        ?>

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Title</th>

                        <th>Description</th>

                        <th>Posted By</th>

                        <th>Created At</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>


                <?php

                while(
                    $row =
                    mysqli_fetch_assoc($result)
                ){

                ?>


                    <tr>


                        <!-- ID -->

                        <td>

                            <span class="id-badge">

                                <?php

                                echo htmlspecialchars(
                                    $row['id']
                                );

                                ?>

                            </span>

                        </td>


                        <!-- TITLE -->

                        <td>

                            <div class="notice-title">

                                📢

                                <?php

                                echo htmlspecialchars(
                                    $row['title']
                                );

                                ?>

                            </div>

                        </td>


                        <!-- DESCRIPTION -->

                        <td>

                            <div class="description">

                                <?php

                                echo nl2br(
                                    htmlspecialchars(
                                        $row['description']
                                    )
                                );

                                ?>

                            </div>

                        </td>


                        <!-- POSTED BY -->

                        <td>

                        <?php

                        if(!empty($row['poster_name'])){

                        ?>

                            <div class="posted-user">

                                <div class="user-icon">
                                    👤
                                </div>

                                <div>

                                    <span class="posted-name">

                                        <?php

                                        echo htmlspecialchars(
                                            $row['poster_name']
                                        );

                                        ?>

                                    </span>

                                    <span class="role">

                                        <?php

                                        echo ucfirst(
                                            htmlspecialchars(
                                                $row['poster_role']
                                            )
                                        );

                                        ?>

                                    </span>

                                </div>

                            </div>

                        <?php

                        }else{

                        ?>

                            <span class="posted-name">
                                Unknown User
                            </span>

                        <?php

                        }

                        ?>

                        </td>


                        <!-- CREATED AT -->

                        <td>

                            <span class="date-badge">

                                📅

                                <?php

                                echo htmlspecialchars(
                                    $row['created_at']
                                );

                                ?>

                            </span>

                        </td>


                        <!-- ACTION -->

                        <td class="actions">


                            <a
                                href="edit_notice.php?id=<?php echo intval($row['id']); ?>"
                                class="edit"
                            >

                                ✏️ Edit

                            </a>


                            <br><br>


                            <a
                                href="delete_notice.php?id=<?php echo intval($row['id']); ?>"
                                class="delete"
                                onclick="return confirm('Delete this notice?')"
                            >

                                🗑 Delete

                            </a>


                        </td>


                    </tr>


                <?php

                }

                ?>


                </tbody>

            </table>


        <?php

        }else{

        ?>


            <div class="empty">

                <div class="empty-icon">
                    📭
                </div>

                <h3>
                    No Notices Found
                </h3>

                <p>
                    There are currently no notices available.
                </p>

            </div>


        <?php

        }

        ?>


        </div>


        <a
            href="dashboard.php"
            class="back"
        >

            🏠 Back to Dashboard

        </a>


    </div>


</div>


</body>

</html>

