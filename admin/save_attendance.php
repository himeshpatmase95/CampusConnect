<?php
session_start();
include("../config/config.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['attendance'])) {

    $date = $_POST['date'];
    $subject_id = $_POST['subject_id'];
    $teacher_id = $_SESSION['id'];

    foreach ($_POST['attendance'] as $student_id => $status) {

        // Student ka Roll No nikalo
        $student = mysqli_query($conn, "SELECT roll_no FROM students WHERE id='$student_id'");
        $studentData = mysqli_fetch_assoc($student);
        $roll_no = $studentData['roll_no'];

        // Subject Code nikalo
        $subject = mysqli_query($conn, "SELECT subject_code FROM subjects WHERE id='$subject_id'");
        $subjectData = mysqli_fetch_assoc($subject);
        $subject_code = $subjectData['subject_code'];

        // Attendance Save karo
        mysqli_query($conn, "INSERT INTO attendance
        (roll_no, subject_code, attendance_date, status, marked_by)
        VALUES
        ('$roll_no','$subject_code','$date','$status','$teacher_id')");
    }

    echo "<script>
    alert('Attendance Saved Successfully!');
    window.location='attendance.php';
    </script>";
}
?>