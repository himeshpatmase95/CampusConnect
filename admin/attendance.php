
<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$subjects = mysqli_query(
    $conn,
    "SELECT * FROM subjects ORDER BY subject_name ASC"
);

if(!$subjects){
    die("Database Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Take Attendance - CampusConnect</title>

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
    max-width:850px;
    margin:35px auto;
}

/* ==============================
   PAGE TITLE
============================== */

.page-title{
    text-align:center;
    margin-bottom:22px;
}

.page-title .icon{
    font-size:45px;
}

.page-title h1{
    margin:8px 0 5px;
    color:#123b7a;
    font-size:28px;
}

.page-title p{
    margin:0;
    color:#6c757d;
}

/* ==============================
   CARD
============================== */

.card{
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 3px 12px rgba(0,0,0,.08);
    border-top:5px solid #123b7a;
}

/* ==============================
   INFO BOX
============================== */

.info-box{
    background:#eef4ff;
    border-left:4px solid #123b7a;
    padding:14px 16px;
    border-radius:6px;
    margin-bottom:22px;
    color:#40516b;
    font-size:14px;
    line-height:1.5;
}

/* ==============================
   FORM
============================== */

.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
    color:#333;
}

.required{
    color:#dc3545;
}

select,
input[type="date"]{
    width:100%;
    padding:13px;
    border:1px solid #ccd3dd;
    border-radius:6px;
    font-size:14px;
    background:white;
    color:#333;
    outline:none;
    transition:.2s;
}

select:focus,
input[type="date"]:focus{
    border-color:#123b7a;
    box-shadow:0 0 0 3px rgba(18,59,122,.10);
}

/* ==============================
   SPECIALIZATION
============================== */

.spec-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:10px;
}

.spec-option{
    position:relative;
}

.spec-option input{
    display:none;
}

.spec-option label{
    margin:0;
    padding:12px 8px;
    border:1px solid #d5dbe5;
    border-radius:6px;
    text-align:center;
    cursor:pointer;
    background:#fafbfc;
    font-size:13px;
    transition:.2s;
}

.spec-option label:hover{
    border-color:#123b7a;
    background:#eef4ff;
}

.spec-option input:checked + label{
    background:#123b7a;
    color:white;
    border-color:#123b7a;
}

/* ==============================
   BUTTON
============================== */

button{
    width:100%;
    margin-top:8px;
    padding:13px;
    border:none;
    border-radius:6px;
    background:#123b7a;
    color:white;
    font-size:15px;
    font-weight:bold;
    cursor:pointer;
    transition:.2s;
}

button:hover{
    background:#0d2d60;
    transform:translateY(-1px);
}

/* ==============================
   BACK
============================== */

.back{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    color:#123b7a;
    font-weight:bold;
}

.back:hover{
    text-decoration:underline;
}

/* ==============================
   MOBILE
============================== */

@media(max-width:650px){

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
        margin:25px auto;
    }

    .card{
        padding:20px;
    }

    .page-title h1{
        font-size:23px;
    }

    .spec-grid{
        grid-template-columns:1fr;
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

        <div class="icon">
            📅
        </div>

        <h1>
            Take Attendance
        </h1>

        <p>
            Select the required details to continue with student attendance.
        </p>

    </div>


    <div class="card">


        <div class="info-box">

            <strong>How it works:</strong><br>

            Select the attendance date, subject and specialization.
            You will then be taken to the student attendance page.

        </div>


        <form
            action="attendance_students.php"
            method="GET"
        >


            <!-- DATE -->

            <div class="form-group">

                <label>
                    📅 Select Date
                    <span class="required">*</span>
                </label>

                <input
                    type="date"
                    name="date"
                    value="<?php echo date('Y-m-d'); ?>"
                    required
                >

            </div>


            <!-- SUBJECT -->

            <div class="form-group">

                <label>
                    📚 Select Subject
                    <span class="required">*</span>
                </label>

                <select
                    name="subject_id"
                    required
                >

                    <option value="">
                        -- Select Subject --
                    </option>

                    <?php

                    while(
                        $row =
                        mysqli_fetch_assoc($subjects)
                    ){

                    ?>

                    <option
                        value="<?php echo intval($row['id']); ?>"
                    >

                        <?php

                        echo htmlspecialchars(
                            $row['subject_code']
                            . " - "
                            . $row['subject_name']
                        );

                        ?>

                    </option>

                    <?php

                    }

                    ?>

                </select>

            </div>


            <!-- SPECIALIZATION -->

            <div class="form-group">

                <label>
                    🎓 Select Specialization
                    <span class="required">*</span>
                </label>


                <div class="spec-grid">


                    <div class="spec-option">

                        <input
                            type="radio"
                            name="specialization"
                            value="AI & ML"
                            id="ai_ml"
                            required
                        >

                        <label for="ai_ml">
                            🤖 AI & ML
                        </label>

                    </div>


                    <div class="spec-option">

                        <input
                            type="radio"
                            name="specialization"
                            value="Data Science"
                            id="data_science"
                        >

                        <label for="data_science">
                            📊 Data Science
                        </label>

                    </div>


                    <div class="spec-option">

                        <input
                            type="radio"
                            name="specialization"
                            value="Common"
                            id="common"
                        >

                        <label for="common">
                            📚 Common
                        </label>

                    </div>


                </div>

            </div>


            <button
                type="submit"
            >

                Continue to Student Attendance →

            </button>


        </form>


        <a
            href="dashboard.php"
            class="back"
        >

            ⬅ Back to Dashboard

        </a>


    </div>


</div>


</body>

</html>

