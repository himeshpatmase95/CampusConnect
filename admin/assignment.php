
<?php
session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

/* =========================
   ADD ASSIGNMENT
   ========================= */

if(isset($_POST['submit'])){

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subject_code = mysqli_real_escape_string($conn, $_POST['subject']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);

    $teacher_id = intval($_SESSION['id']);

    $sql = "INSERT INTO assignments
            (subject_code, title, description, due_date, teacher_id)
            VALUES
            ('$subject_code', '$title', '$description', '$due_date', '$teacher_id')";

    if(mysqli_query($conn, $sql)){

        header("Location: assignment.php?success=1");
        exit();

    }else{

        $error = mysqli_error($conn);

    }
}


/* =========================
   GET SUBJECTS
   ========================= */

$subjects = mysqli_query(
    $conn,
    "SELECT * FROM subjects ORDER BY subject_name ASC"
);


/* =========================
   GET ASSIGNMENTS
   ========================= */

$assignments = mysqli_query(
    $conn,
    "SELECT
        a.*,
        s.subject_name
     FROM assignments a
     LEFT JOIN subjects s
        ON a.subject_code = s.subject_code
     ORDER BY a.id DESC"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Assignments | CampusConnect | JD College</title>

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<style>

/* =========================
   RESET
   ========================= */

*{
    box-sizing:border-box;
}

body{

    margin:0;

    font-family:Arial, Helvetica, sans-serif;

    background:#f3f7fc;

    color:#212529;

}


/* =========================
   TOP HEADER
   ========================= */

.header{

    background:linear-gradient(
        135deg,
        #003b7a,
        #0056b3,
        #0d6efd
    );

    color:white;

    padding:15px 35px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    box-shadow:0 4px 15px rgba(0,0,0,.18);

    min-height:82px;

}


.header-left{

    display:flex;

    align-items:center;

    gap:15px;

}


/* =========================
   JD LOGO
   ========================= */

.logo-box{

    width:58px;

    height:58px;

    background:white;

    border-radius:10px;

    display:flex;

    align-items:center;

    justify-content:center;

    padding:5px;

    box-shadow:0 3px 10px rgba(0,0,0,.2);

}


.logo-box img{

    width:100%;

    height:100%;

    object-fit:contain;

    border-radius:6px;

}


.brand h2{

    margin:0;

    font-size:21px;

    font-weight:700;

}


.brand p{

    margin:4px 0 0;

    font-size:12px;

    opacity:.9;

}


/* =========================
   DASHBOARD BUTTON
   ========================= */

.dashboard-btn{

    text-decoration:none;

    color:#003b7a;

    background:white;

    padding:11px 18px;

    border-radius:8px;

    font-weight:bold;

    font-size:14px;

    transition:.2s;

}


.dashboard-btn:hover{

    background:#eaf3ff;

    transform:translateY(-1px);

}


/* =========================
   MAIN
   ========================= */

.container{

    width:94%;

    max-width:1450px;

    margin:30px auto;

}


/* =========================
   PAGE TITLE
   ========================= */

.page-heading{

    background:white;

    border-left:5px solid #0d6efd;

    padding:20px 24px;

    border-radius:10px;

    box-shadow:0 3px 12px rgba(0,0,0,.06);

    margin-bottom:25px;

}


.page-heading h1{

    margin:0;

    color:#003b7a;

    font-size:27px;

}


.page-heading p{

    margin:7px 0 0;

    color:#6c757d;

    font-size:14px;

}


/* =========================
   ALERT
   ========================= */

.success{

    background:#e8f7ee;

    color:#146c43;

    border:1px solid #badbcc;

    padding:14px 18px;

    border-radius:9px;

    margin-bottom:20px;

    font-weight:bold;

}


.error{

    background:#fcebec;

    color:#b02a37;

    border:1px solid #f5c2c7;

    padding:14px 18px;

    border-radius:9px;

    margin-bottom:20px;

}


/* =========================
   CARD
   ========================= */

.card{

    background:white;

    border-radius:14px;

    padding:28px;

    margin-bottom:25px;

    box-shadow:0 4px 16px rgba(0,0,0,.07);

    border:1px solid #e8edf3;

}


.card-header{

    display:flex;

    align-items:center;

    gap:12px;

    margin-bottom:24px;

}


.card-icon{

    width:46px;

    height:46px;

    border-radius:10px;

    background:#e7f1ff;

    color:#0d6efd;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:22px;

}


.card-header h2{

    margin:0;

    color:#003b7a;

    font-size:21px;

}


.card-header p{

    margin:4px 0 0;

    color:#6c757d;

    font-size:13px;

}


/* =========================
   FORM
   ========================= */

.form-grid{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:20px;

}


.form-group{

    display:flex;

    flex-direction:column;

}


.form-group.full{

    grid-column:1 / -1;

}


label{

    font-weight:bold;

    color:#343a40;

    margin-bottom:8px;

    font-size:14px;

}


input,
select,
textarea{

    width:100%;

    padding:13px 14px;

    border:1px solid #ced4da;

    border-radius:8px;

    background:#fff;

    font-family:Arial, sans-serif;

    font-size:14px;

    outline:none;

    transition:.2s;

}


input:focus,
select:focus,
textarea:focus{

    border-color:#0d6efd;

    box-shadow:0 0 0 3px rgba(13,110,253,.1);

}


textarea{

    resize:vertical;

    min-height:120px;

}


.save-btn{

    margin-top:24px;

    background:linear-gradient(
        135deg,
        #0056b3,
        #0d6efd
    );

    color:white;

    border:none;

    padding:13px 23px;

    border-radius:8px;

    font-size:14px;

    font-weight:bold;

    cursor:pointer;

    transition:.2s;

}


.save-btn:hover{

    transform:translateY(-1px);

    box-shadow:0 5px 12px rgba(13,110,253,.25);

}


/* =========================
   ASSIGNMENT TABLE
   ========================= */

.table-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:20px;

}


.table-header h2{

    margin:0;

    color:#003b7a;

    font-size:21px;

}


.assignment-count{

    background:#e7f1ff;

    color:#0d6efd;

    padding:7px 13px;

    border-radius:20px;

    font-size:12px;

    font-weight:bold;

}


.table-wrapper{

    overflow-x:auto;

}


table{

    width:100%;

    border-collapse:separate;

    border-spacing:0;

    min-width:1050px;

}


thead th{

    background:#003b7a;

    color:white;

    padding:14px 12px;

    text-align:center;

    font-size:13px;

    white-space:nowrap;

}


thead th:first-child{

    border-radius:8px 0 0 0;

}


thead th:last-child{

    border-radius:0 8px 0 0;

}


tbody td{

    padding:14px 12px;

    border-bottom:1px solid #edf0f3;

    text-align:center;

    vertical-align:middle;

    font-size:13px;

}


tbody tr{

    background:white;

    transition:.15s;

}


tbody tr:hover{

    background:#f4f9ff;

}


.id-badge{

    color:#6c757d;

    font-weight:bold;

}


.subject-badge{

    display:inline-block;

    background:#e7f1ff;

    color:#0056b3;

    padding:6px 10px;

    border-radius:20px;

    font-weight:bold;

    font-size:12px;

}


.subject-name{

    display:block;

    margin-top:5px;

    color:#6c757d;

    font-size:11px;

}


.title-cell{

    font-weight:bold;

    color:#212529;

    max-width:180px;

}


.description-cell{

    text-align:left !important;

    max-width:320px;

    color:#6c757d;

    line-height:1.5;

}


.due-date{

    display:inline-block;

    background:#fff3cd;

    color:#856404;

    padding:7px 10px;

    border-radius:7px;

    font-weight:bold;

    white-space:nowrap;

}


.action-cell{

    white-space:nowrap;

}


.edit-btn{

    display:inline-block;

    background:#e8f7ee;

    color:#146c43;

    text-decoration:none;

    padding:8px 11px;

    border-radius:7px;

    font-weight:bold;

    font-size:12px;

    margin:2px;

    transition:.2s;

}


.edit-btn:hover{

    background:#198754;

    color:white;

}


.delete-btn{

    display:inline-block;

    background:#fcebec;

    color:#b02a37;

    text-decoration:none;

    padding:8px 11px;

    border-radius:7px;

    font-weight:bold;

    font-size:12px;

    margin:2px;

    transition:.2s;

}


.delete-btn:hover{

    background:#dc3545;

    color:white;

}


/* =========================
   EMPTY
   ========================= */

.empty{

    text-align:center;

    padding:45px 20px;

    color:#6c757d;

}


.empty-icon{

    font-size:42px;

    margin-bottom:8px;

}


.empty h3{

    margin:5px 0;

    color:#343a40;

}


/* =========================
   BACK BUTTON
   ========================= */

.back-btn{

    display:inline-block;

    margin-top:22px;

    background:#6c757d;

    color:white;

    padding:10px 18px;

    text-decoration:none;

    border-radius:8px;

    font-weight:bold;

    font-size:13px;

}


.back-btn:hover{

    background:#5c636a;

}


/* =========================
   FOOTER
   ========================= */

.footer{

    text-align:center;

    padding:20px;

    color:#6c757d;

    font-size:12px;

}


.footer strong{

    color:#003b7a;

}


/* =========================
   MOBILE
   ========================= */

@media(max-width:800px){

    .header{

        padding:14px 16px;

    }


    .brand h2{

        font-size:17px;

    }


    .brand p{

        display:none;

    }


    .logo-box{

        width:48px;

        height:48px;

    }


    .dashboard-btn{

        padding:8px 11px;

        font-size:12px;

    }


    .container{

        width:94%;

        margin:20px auto;

    }


    .page-heading h1{

        font-size:22px;

    }


    .form-grid{

        grid-template-columns:1fr;

    }


    .form-group.full{

        grid-column:auto;

    }


    .card{

        padding:20px;

    }


    .table-header{

        align-items:flex-start;

        gap:10px;

    }

}

</style>

</head>


<body>


<!-- =========================
     JD COLLEGE HEADER
     ========================= -->

<div class="header">

    <div class="header-left">

        <div class="logo-box">

            <img
                src="../jdcoem logo.jpeg"
                alt="JD College of Engineering and Management Logo"
            >

        </div>


        <div class="brand">

            <h2>
                JD College of Engineering & Management
            </h2>

            <p>
                CampusConnect • Academic Management System
            </p>

        </div>

    </div>


    <a
        href="dashboard.php"
        class="dashboard-btn"
    >
        ⬅ Dashboard
    </a>

</div>


<!-- =========================
     MAIN CONTAINER
     ========================= -->

<div class="container">


    <!-- PAGE HEADING -->

    <div class="page-heading">

        <h1>
            📝 Assignment Management
        </h1>

        <p>
            Create, manage and track academic assignments.
        </p>

    </div>


    <!-- SUCCESS -->

    <?php if(isset($_GET['success'])){ ?>

    <div class="success">

        ✅ Assignment added successfully!

    </div>

    <?php } ?>


    <!-- ERROR -->

    <?php if(isset($error)){ ?>

    <div class="error">

        ❌ Error:
        <?php echo htmlspecialchars($error); ?>

    </div>

    <?php } ?>


    <!-- =========================
         ADD ASSIGNMENT CARD
         ========================= -->

    <div class="card">


        <div class="card-header">

            <div class="card-icon">
                ➕
            </div>

            <div>

                <h2>
                    Add New Assignment
                </h2>

                <p>
                    Enter assignment details for students.
                </p>

            </div>

        </div>


        <form method="POST">


            <div class="form-grid">


                <!-- TITLE -->

                <div class="form-group">

                    <label>
                        Assignment Title
                    </label>

                    <input
                        type="text"
                        name="title"
                        placeholder="Enter assignment title"
                        required
                    >

                </div>


                <!-- SUBJECT -->

                <div class="form-group">

                    <label>
                        Subject
                    </label>

                    <select
                        name="subject"
                        required
                    >

                        <option value="">
                            Select Subject
                        </option>


                        <?php while($row=mysqli_fetch_assoc($subjects)){ ?>

                        <option
                            value="<?php echo htmlspecialchars($row['subject_code']); ?>"
                        >

                            <?php

                            echo htmlspecialchars(
                                $row['subject_code']
                                . " - "
                                . $row['subject_name']
                            );

                            ?>

                        </option>

                        <?php } ?>

                    </select>

                </div>


                <!-- DESCRIPTION -->

                <div class="form-group full">

                    <label>
                        Assignment Description
                    </label>

                    <textarea
                        name="description"
                        rows="5"
                        placeholder="Enter assignment description"
                        required
                    ></textarea>

                </div>


                <!-- DUE DATE -->

                <div class="form-group">

                    <label>
                        Due Date
                    </label>

                    <input
                        type="date"
                        name="due_date"
                        required
                    >

                </div>


            </div>


            <button
                type="submit"
                name="submit"
                class="save-btn"
            >

                💾 Save Assignment

            </button>


        </form>

    </div>


    <!-- =========================
         ALL ASSIGNMENTS CARD
         ========================= -->

    <div class="card">


        <div class="table-header">

            <h2>
                📋 All Assignments
            </h2>


            <?php

            $assignment_count = 0;

            if($assignments){

                $assignment_count =
                    mysqli_num_rows($assignments);

            }

            ?>

            <span class="assignment-count">

                <?php
                echo $assignment_count;
                ?>
                Assignments

            </span>

        </div>


        <div class="table-wrapper">


            <table>


                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Subject</th>

                        <th>Title</th>

                        <th>Description</th>

                        <th>Due Date</th>

                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>


                <?php

                if(
                    $assignments &&
                    mysqli_num_rows($assignments) > 0
                ){

                    while(
                        $row =
                        mysqli_fetch_assoc($assignments)
                    ){

                ?>


                    <tr>


                        <!-- ID -->

                        <td>

                            <span class="id-badge">

                                #
                                <?php
                                echo htmlspecialchars(
                                    $row['id']
                                );
                                ?>

                            </span>

                        </td>


                        <!-- SUBJECT -->

                        <td>

                            <span class="subject-badge">

                                <?php
                                echo htmlspecialchars(
                                    $row['subject_code']
                                );
                                ?>

                            </span>


                            <span class="subject-name">

                                <?php
                                echo htmlspecialchars(
                                    $row['subject_name'] ?? ''
                                );
                                ?>

                            </span>

                        </td>


                        <!-- TITLE -->

                        <td>

                            <div class="title-cell">

                                <?php
                                echo htmlspecialchars(
                                    $row['title']
                                );
                                ?>

                            </div>

                        </td>


                        <!-- DESCRIPTION -->

                        <td>

                            <div class="description-cell">

                                <?php
                                echo nl2br(
                                    htmlspecialchars(
                                        $row['description']
                                    )
                                );
                                ?>

                            </div>

                        </td>


                        <!-- DUE DATE -->

                        <td>

                            <span class="due-date">

                                📅
                                <?php
                                echo htmlspecialchars(
                                    $row['due_date']
                                );
                                ?>

                            </span>

                        </td>


                        <!-- ACTIONS -->

                        <td class="action-cell">


                            <a
                                href="edit_assignment.php?id=<?php echo intval($row['id']); ?>"
                                class="edit-btn"
                            >

                                ✏️ Edit

                            </a>


                            <a
                                href="delete_assignment.php?id=<?php echo intval($row['id']); ?>"
                                class="delete-btn"
                                onclick="return confirm('Are you sure you want to delete this assignment?');"
                            >

                                🗑️ Delete

                            </a>


                        </td>


                    </tr>


                <?php

                    }

                }else{

                ?>


                    <tr>

                        <td colspan="6">

                            <div class="empty">

                                <div class="empty-icon">
                                    📭
                                </div>

                                <h3>
                                    No Assignments Found
                                </h3>

                                <p>
                                    There are currently no assignments available.
                                </p>

                            </div>

                        </td>

                    </tr>


                <?php

                }

                ?>


                </tbody>


            </table>


        </div>


        <a
            href="dashboard.php"
            class="back-btn"
        >

            ⬅ Back to Dashboard

        </a>


    </div>


</div>


<!-- =========================
     FOOTER
     ========================= -->

<div class="footer">

    <strong>
        JD College of Engineering & Management
    </strong>

    <br>

    CampusConnect Academic Management System

</div>


</body>

</html>
