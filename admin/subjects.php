
<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM subjects ORDER BY subject_code ASC"
);

if(!$result){
    die("Database Error: " . mysqli_error($conn));
}

$totalSubjects = mysqli_num_rows($result);

?>

<!DOCTYPE html>
<html>

<head>

<title>Subject Management - CampusConnect</title>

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
    padding:16px 5%;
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
    width:48px;
    height:48px;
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
    text-decoration:none;
    background:white;
    color:#123b7a;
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
    max-width:1400px;
    margin:30px auto;
}

/* ==============================
   PAGE TITLE
============================== */

.page-title{
    margin-bottom:20px;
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
   STAT CARD
============================== */

.stats{
    display:flex;
    gap:18px;
    margin-bottom:22px;
}

.stat-card{
    background:white;
    border-radius:10px;
    padding:18px 22px;
    box-shadow:0 2px 10px rgba(0,0,0,.07);
    border-left:5px solid #123b7a;
    min-width:220px;
}

.stat-icon{
    font-size:25px;
}

.stat-card h3{
    margin:7px 0 2px;
    font-size:25px;
    color:#123b7a;
}

.stat-card p{
    margin:0;
    color:#6c757d;
    font-size:13px;
}

/* ==============================
   MAIN CARD
============================== */

.card{
    background:white;
    border-radius:10px;
    padding:25px;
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
    min-width:950px;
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
   SUBJECT CODE
============================== */

.subject-code{
    font-weight:bold;
    color:#198754;
}

/* ==============================
   SPECIALIZATION
============================== */

.spec{
    display:inline-block;
    padding:6px 11px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.ai{
    background:#eee5ff;
    color:#6f42c1;
}

.ds{
    background:#dff5e8;
    color:#198754;
}

.common{
    background:#fff0d9;
    color:#fd7e14;
}

/* ==============================
   TYPE
============================== */

.type{
    display:inline-block;
    padding:5px 10px;
    border-radius:15px;
    background:#eef4ff;
    color:#123b7a;
    font-size:12px;
    font-weight:bold;
}

/* ==============================
   EMPTY
============================== */

.empty{
    text-align:center;
    padding:50px 20px;
    color:#6c757d;
}

.empty-icon{
    font-size:45px;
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
    text-decoration:none;
    background:#123b7a;
    color:white;
    padding:10px 18px;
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

    .stats{
        display:block;
    }

    .stat-card{
        margin-bottom:12px;
        width:100%;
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
            📚 Subject Management
        </h1>

        <p>
            View and manage subjects assigned to faculty and specializations.
        </p>

    </div>


    <!-- STAT -->

    <div class="stats">

        <div class="stat-card">

            <div class="stat-icon">
                📚
            </div>

            <h3>
                <?php echo $totalSubjects; ?>
            </h3>

            <p>
                Total Subjects
            </p>

        </div>

    </div>


    <!-- SUBJECT TABLE -->

    <div class="card">

        <div class="card-header">

            <h2>
                📖 Subject List
            </h2>

        </div>


        <div class="table-wrapper">

        <?php

        if($totalSubjects > 0){

        ?>

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Subject Code</th>

                        <th>Subject Name</th>

                        <th>Faculty</th>

                        <th>Specialization</th>

                        <th>Type</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                while(
                    $row = mysqli_fetch_assoc($result)
                ){

                    $spec =
                        trim(
                            $row['specialization'] ?? '-'
                        );

                    $specLower =
                        strtolower($spec);

                    if(
                        $specLower == 'ai & ml'
                    ){

                        $specClass = "ai";
                        $specText = "AI & ML";

                    }
                    elseif(
                        $specLower == 'data science'
                    ){

                        $specClass = "ds";
                        $specText = "Data Science";

                    }
                    elseif(
                        $specLower == 'common'
                    ){

                        $specClass = "common";
                        $specText = "Common";

                    }
                    else{

                        $specClass = "common";
                        $specText = $spec;

                    }

                ?>

                    <tr>

                        <td>

                            <span class="id-badge">

                                <?php
                                echo htmlspecialchars(
                                    $row['id']
                                );
                                ?>

                            </span>

                        </td>


                        <td>

                            <span class="subject-code">

                                <?php
                                echo htmlspecialchars(
                                    $row['subject_code']
                                );
                                ?>

                            </span>

                        </td>


                        <td>

                            <strong>

                                <?php
                                echo htmlspecialchars(
                                    $row['subject_name']
                                );
                                ?>

                            </strong>

                        </td>


                        <td>

                            <?php
                            echo htmlspecialchars(
                                $row['faculty_name']
                                ?? '-'
                            );
                            ?>

                        </td>


                        <td>

                            <span
                                class="spec <?php echo $specClass; ?>"
                            >

                                <?php
                                echo htmlspecialchars(
                                    $specText
                                );
                                ?>

                            </span>

                        </td>


                        <td>

                            <span class="type">

                                <?php
                                echo htmlspecialchars(
                                    $row['type']
                                    ?? '-'
                                );
                                ?>

                            </span>

                        </td>

                    </tr>

                <?php

                }

                ?>

                </tbody>

            </table>

        <?php

        }
        else{

        ?>

            <div class="empty">

                <div class="empty-icon">
                    📭
                </div>

                <h3>
                    No Subjects Found
                </h3>

                <p>
                    No subject records are available in the system.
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

