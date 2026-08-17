<?php

session_start();
include("../config/config.php");

/* =====================================================
   CHECK LOGIN
===================================================== */

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$userId = intval($_SESSION['id']);


/* =====================================================
   CHECK POST DATA
===================================================== */

if(
    !isset($_POST['date']) ||
    !isset($_POST['subject_id']) ||
    !isset($_POST['attendance'])
){
    die("Required attendance data is missing.");
}

$date = trim($_POST['date']);
$subjectId = intval($_POST['subject_id']);
$attendance = $_POST['attendance'];


/* =====================================================
   VALIDATE DATE
===================================================== */

$dateObj = DateTime::createFromFormat('Y-m-d', $date);

if(!$dateObj || $dateObj->format('Y-m-d') !== $date){
    die("Invalid attendance date.");
}


/* =====================================================
   GET SUBJECT
===================================================== */

$subjectQuery = mysqli_query(
    $conn,
    "SELECT *
     FROM subjects
     WHERE id='$subjectId'
     LIMIT 1"
);

if(!$subjectQuery){
    die("Database error: " . mysqli_error($conn));
}

$subject = mysqli_fetch_assoc($subjectQuery);

if(!$subject){
    die("Invalid subject selected.");
}


/* =====================================================
   SUBJECT CODE
===================================================== */

$subjectCode = $subject['subject_code'];

$subjectCodeSafe = mysqli_real_escape_string(
    $conn,
    $subjectCode
);


/* =====================================================
   START TRANSACTION
===================================================== */

mysqli_begin_transaction($conn);

$newRecords = 0;
$updatedRecords = 0;

try{

    foreach($attendance as $studentId => $status){

        $studentId = intval($studentId);

        /* Only allow Present / Absent */

        if($status !== 'Present' && $status !== 'Absent'){
            continue;
        }


        /* =================================================
           GET STUDENT
        ================================================= */

        $studentQuery = mysqli_query(
            $conn,
            "SELECT roll_no
             FROM students
             WHERE id='$studentId'
             LIMIT 1"
        );

        if(!$studentQuery){
            throw new Exception(
                "Student query failed: " . mysqli_error($conn)
            );
        }

        $student = mysqli_fetch_assoc($studentQuery);

        if(!$student){
            continue;
        }

        $rollNo = $student['roll_no'];

        $rollNoSafe = mysqli_real_escape_string(
            $conn,
            $rollNo
        );


        /* =================================================
           CHECK EXISTING ATTENDANCE

           Existing table structure:

           id
           roll_no
           subject_code
           attendance_date
           status
           marked_by
           created_at
        ================================================= */

        $checkQuery = mysqli_query(
            $conn,
            "SELECT id
             FROM attendance
             WHERE roll_no='$rollNoSafe'
             AND subject_code='$subjectCodeSafe'
             AND attendance_date='$date'
             LIMIT 1"
        );

        if(!$checkQuery){
            throw new Exception(
                "Attendance check failed: " . mysqli_error($conn)
            );
        }


        /* =================================================
           UPDATE EXISTING RECORD
        ================================================= */

        if(mysqli_num_rows($checkQuery) > 0){

            $existing = mysqli_fetch_assoc($checkQuery);

            $attendanceId = intval($existing['id']);

            $updateQuery = mysqli_query(
                $conn,
                "UPDATE attendance
                 SET status='$status',
                     marked_by='$userId'
                 WHERE id='$attendanceId'
                 LIMIT 1"
            );

            if(!$updateQuery){
                throw new Exception(
                    "Attendance update failed: " . mysqli_error($conn)
                );
            }

            $updatedRecords++;

        }


        /* =================================================
           INSERT NEW RECORD
        ================================================= */

        else{

            $insertQuery = mysqli_query(
                $conn,
                "INSERT INTO attendance
                (
                    roll_no,
                    subject_code,
                    attendance_date,
                    status,
                    marked_by
                )
                VALUES
                (
                    '$rollNoSafe',
                    '$subjectCodeSafe',
                    '$date',
                    '$status',
                    '$userId'
                )"
            );

            if(!$insertQuery){
                throw new Exception(
                    "Attendance insert failed: " . mysqli_error($conn)
                );
            }

            $newRecords++;

        }

    }


    /* =====================================================
       COMMIT
    ===================================================== */

    mysqli_commit($conn);

}
catch(Exception $e){

    mysqli_rollback($conn);

    die(
        "Attendance could not be saved.<br><br>" .
        htmlspecialchars($e->getMessage())
    );

}


/* =====================================================
   SUBJECT NAME
===================================================== */

$subjectName = $subject['subject_name'] ?? 'Subject';

?>

<!DOCTYPE html>

<html>

<head>

<title>Attendance Saved | CampusConnect</title>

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

    font-family:
    Arial,
    Helvetica,
    sans-serif;

    background:#f4f6f9;

    color:#222;

}


/* =====================================================
   MAIN WRAPPER
===================================================== */

.wrapper{

    min-height:100vh;

    display:flex;

    align-items:center;

    justify-content:center;

    padding:25px;

}


/* =====================================================
   SUCCESS CARD
===================================================== */

.card{

    width:100%;

    max-width:650px;

    background:white;

    border-radius:12px;

    padding:45px 40px;

    text-align:center;

    box-shadow:
    0 5px 25px rgba(0,0,0,.10);

}


/* =====================================================
   SUCCESS ICON
===================================================== */

.success-icon{

    width:65px;

    height:65px;

    margin:0 auto 20px;

    background:#20c997;

    color:white;

    border-radius:10px;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:40px;

    font-weight:bold;

}


/* =====================================================
   TITLE
===================================================== */

h1{

    margin:0;

    color:#123b7a;

    font-size:34px;

    line-height:1.2;

}

.subtitle{

    margin-top:15px;

    color:#666;

    font-size:16px;

}


/* =====================================================
   DETAILS BOX
===================================================== */

.details{

    margin-top:30px;

    background:#f5f7fb;

    border-radius:10px;

    padding:25px;

    text-align:left;

}

.detail-row{

    display:flex;

    justify-content:space-between;

    align-items:center;

    gap:20px;

    padding:10px 0;

    border-bottom:1px solid #e1e5eb;

}

.detail-row:last-child{

    border-bottom:none;

}

.detail-label{

    color:#666;

}

.detail-value{

    color:#123b7a;

    font-weight:bold;

    text-align:right;

}


/* =====================================================
   BUTTONS
===================================================== */

.buttons{

    margin-top:30px;

    display:flex;

    justify-content:center;

    gap:15px;

    flex-wrap:wrap;

}

.btn{

    display:inline-block;

    padding:12px 20px;

    border-radius:5px;

    text-decoration:none;

    font-weight:bold;

    font-size:14px;

    transition:.2s;

}


/* TAKE ATTENDANCE */

.take-btn{

    background:#123b7a;

    color:white;

}

.take-btn:hover{

    background:#0d2d60;

}


/* DASHBOARD */

.dashboard-btn{

    background:#198754;

    color:white;

}

.dashboard-btn:hover{

    background:#157347;

}


/* =====================================================
   MOBILE
===================================================== */

@media(max-width:600px){

    .wrapper{

        padding:15px;

    }

    .card{

        padding:30px 20px;

    }

    h1{

        font-size:27px;

    }

    .detail-row{

        display:block;

    }

    .detail-value{

        text-align:left;

        margin-top:4px;

    }

    .buttons{

        flex-direction:column;

    }

    .btn{

        width:100%;

    }

}

</style>

</head>


<body>


<div class="wrapper">


<div class="card">


<!-- SUCCESS ICON -->

<div class="success-icon">

✓

</div>


<!-- TITLE -->

<h1>

Attendance Saved Successfully

</h1>


<div class="subtitle">

Attendance for

<strong>
<?php echo htmlspecialchars($subjectName); ?>
</strong>

has been saved successfully.

</div>


<!-- DETAILS -->

<div class="details">


<div class="detail-row">

<span class="detail-label">

📅 Date

</span>

<span class="detail-value">

<?php echo htmlspecialchars($date); ?>

</span>

</div>


<div class="detail-row">

<span class="detail-label">

📚 Subject

</span>

<span class="detail-value">

<?php echo htmlspecialchars($subjectCode); ?>

</span>

</div>


<div class="detail-row">

<span class="detail-label">

💾 New Records Saved

</span>

<span class="detail-value">

<?php echo $newRecords; ?>

</span>

</div>


<div class="detail-row">

<span class="detail-label">

🔄 Records Updated

</span>

<span class="detail-value">

<?php echo $updatedRecords; ?>

</span>

</div>


</div>


<!-- BUTTONS -->

<div class="buttons">


<a
href="/CampusConnect/teacher/attendance.php"
class="btn take-btn"
>

📅 Take Another Attendance

</a>


<a
href="/CampusConnect/teacher/dashboard.php"
class="btn dashboard-btn"
>

🏠 Dashboard

</a>


</div>


</div>


</div>


</body>

</html>