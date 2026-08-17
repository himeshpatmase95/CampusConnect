<?php

session_start();
include("../config/config.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

/* ==============================
   GET TEACHERS
   ============================== */

$result = mysqli_query($conn,"
    SELECT
        MIN(id) AS id,
        teacher_name,
        email,
        subject_name,
        subject_code,
        specialization
    FROM teachers
    GROUP BY
        teacher_name,
        email,
        subject_name,
        subject_code,
        specialization
    ORDER BY
        CASE
            WHEN specialization = 'Data Science' THEN 1
            WHEN specialization = 'AI & ML' THEN 2
            WHEN specialization = 'Common' THEN 3
            ELSE 4
        END,
        teacher_name ASC,
        subject_code ASC
");

if(!$result){
    die("Database Error: " . mysqli_error($conn));
}

$total_teachers = mysqli_num_rows($result);

?>

<!DOCTYPE html>

<html>

<head>

<title>Teachers - CampusConnect</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* ==============================
   GLOBAL
   ============================== */

*{
    box-sizing:border-box;
}

body{

    margin:0;

    font-family:Arial, Helvetica, sans-serif;

    background:#f4f7fb;

    color:#212529;

}


/* ==============================
   HEADER
   ============================== */

.header{

    background:linear-gradient(
        135deg,
        #003b73,
        #0066b3
    );

    color:white;

    padding:18px 5%;

    display:flex;

    justify-content:space-between;

    align-items:center;

    box-shadow:0 4px 12px rgba(0,0,0,0.15);

}


.header-left{

    display:flex;

    align-items:center;

    gap:15px;

}


.logo{

    width:58px;

    height:58px;

    background:white;

    border-radius:50%;

    object-fit:contain;

    padding:4px;

    box-shadow:0 2px 8px rgba(0,0,0,0.2);

}


.header-title h2{

    margin:0;

    font-size:23px;

}


.header-title p{

    margin:5px 0 0;

    font-size:13px;

    opacity:.9;

}


/* ==============================
   DASHBOARD BUTTON
   ============================== */

.dashboard{

    background:white;

    color:#0056a6;

    text-decoration:none;

    padding:11px 18px;

    border-radius:8px;

    font-weight:bold;

    transition:.2s;

}


.dashboard:hover{

    background:#eaf4ff;

    transform:translateY(-1px);

}


/* ==============================
   MAIN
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

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:20px;

}


.page-title h1{

    margin:0;

    color:#003b73;

    font-size:28px;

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

    border-radius:12px;

    padding:18px 22px;

    box-shadow:0 3px 12px rgba(0,0,0,.08);

    border-left:5px solid #0066b3;

    min-width:220px;

}


.stat-card .number{

    font-size:28px;

    font-weight:bold;

    color:#003b73;

}


.stat-card .label{

    color:#6c757d;

    margin-top:4px;

}


/* ==============================
   MAIN CARD
   ============================== */

.card{

    background:white;

    padding:25px;

    border-radius:14px;

    box-shadow:0 4px 15px rgba(0,0,0,.08);

}


/* ==============================
   CARD HEADER
   ============================== */

.card-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:20px;

}


.card-header h2{

    margin:0;

    color:#003b73;

    font-size:21px;

}


/* ==============================
   SEARCH
   ============================== */

.search-box{

    display:flex;

    gap:10px;

}


.search-box input{

    width:280px;

    padding:11px 14px;

    border:1px solid #ced4da;

    border-radius:7px;

    outline:none;

    font-size:14px;

}


.search-box input:focus{

    border-color:#0066b3;

    box-shadow:0 0 0 3px rgba(0,102,179,.1);

}


.search-box button{

    padding:11px 17px;

    border:none;

    border-radius:7px;

    background:#0066b3;

    color:white;

    font-weight:bold;

    cursor:pointer;

}


.search-box button:hover{

    background:#003b73;

}


/* ==============================
   TABLE
   ============================== */

.table-wrapper{

    overflow-x:auto;

}


table{

    width:100%;

    border-collapse:separate;

    border-spacing:0;

    min-width:900px;

}


thead th{

    background:#003b73;

    color:white;

    padding:14px 12px;

    text-align:center;

    font-size:14px;

    border-bottom:3px solid #ffc107;

}


thead th:first-child{

    border-radius:8px 0 0 0;

}


thead th:last-child{

    border-radius:0 8px 0 0;

}


tbody td{

    padding:14px 12px;

    text-align:center;

    border-bottom:1px solid #e9ecef;

}


tbody tr:nth-child(even){

    background:#f8fbff;

}


tbody tr:hover{

    background:#eef6ff;

}


/* ==============================
   TEACHER NAME
   ============================== */

.teacher-name{

    font-weight:bold;

    color:#003b73;

}


/* ==============================
   EMAIL
   ============================== */

.email{

    color:#555;

}


/* ==============================
   SUBJECT CODE
   ============================== */

.subject-code{

    display:inline-block;

    background:#e8f3ff;

    color:#0056a6;

    padding:6px 10px;

    border-radius:6px;

    font-weight:bold;

    font-size:13px;

}


/* ==============================
   SPECIALIZATION
   ============================== */

.specialization{

    display:inline-block;

    padding:7px 13px;

    border-radius:20px;

    font-size:13px;

    font-weight:bold;

}


/* DATA SCIENCE */

.ds{

    background:#e8f7ee;

    color:#198754;

}


/* AI ML */

.ai{

    background:#f0e8ff;

    color:#6f42c1;

}


/* COMMON */

.common{

    background:#fff3cd;

    color:#856404;

}


/* OTHER */

.other{

    background:#e9ecef;

    color:#495057;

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

    font-size:50px;

    margin-bottom:10px;

}


.empty h2{

    color:#003b73;

    margin:10px 0;

}


/* ==============================
   BACK BUTTON
   ============================== */

.back{

    display:inline-block;

    margin-top:22px;

    background:#003b73;

    color:white;

    padding:11px 20px;

    text-decoration:none;

    border-radius:7px;

    font-weight:bold;

}


.back:hover{

    background:#0066b3;

}


/* ==============================
   FOOTER
   ============================== */

.footer{

    text-align:center;

    color:#777;

    font-size:13px;

    margin:25px 0;

}


/* ==============================
   MOBILE
   ============================== */

@media(max-width:800px){

    .header{

        flex-direction:column;

        gap:15px;

        align-items:flex-start;

        padding:15px 20px;

    }


    .header-title h2{

        font-size:19px;

    }


    .dashboard{

        align-self:stretch;

        text-align:center;

    }


    .container{

        width:95%;

        margin:20px auto;

    }


    .page-title{

        display:block;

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

        padding:16px;

    }


    .card-header{

        display:block;

    }


    .search-box{

        margin-top:15px;

        width:100%;

    }


    .search-box input{

        width:100%;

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
    src="../assets/jdcoem-logo.png"
    class="logo"
    alt="JD College Logo"
    onerror="this.style.display='none';"
>

<div class="header-title">

<h2>
🎓 CampusConnect
</h2>

<p>
J D College of Engineering and Management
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
     MAIN CONTAINER
     ============================== -->

<div class="container">


<!-- PAGE TITLE -->

<div class="page-title">

<div>

<h1>
👨‍🏫 Teacher Management
</h1>

<p>
Manage and view all faculty members
</p>

</div>

</div>



<!-- ==============================
     STATISTICS
     ============================== -->

<div class="stats">

<div class="stat-card">

<div class="number">

<?php echo $total_teachers; ?>

</div>

<div class="label">

Total Teacher Records

</div>

</div>

</div>



<!-- ==============================
     TEACHER CARD
     ============================== -->

<div class="card">


<div class="card-header">

<h2>
📋 Teachers List
</h2>


<form
method="GET"
class="search-box"
>

<input
type="text"
name="search"
placeholder="Search teacher..."
>

<button type="submit">
🔍 Search
</button>

</form>

</div>



<div class="table-wrapper">


<?php

if($total_teachers > 0){

?>


<table>


<thead>

<tr>

<th>ID</th>

<th>Teacher Name</th>

<th>Email</th>

<th>Subject</th>

<th>Subject Code</th>

<th>Specialization</th>

</tr>

</thead>


<tbody>


<?php

while($row = mysqli_fetch_assoc($result)){

    $spec = trim($row['specialization'] ?? '');

    $spec_class = 'other';

    if(strtolower($spec) == 'data science'){
        $spec_class = 'ds';
    }
    elseif(
        strtolower($spec) == 'ai & ml' ||
        strtolower($spec) == 'ai and ml'
    ){
        $spec_class = 'ai';
    }
    elseif(strtolower($spec) == 'common'){
        $spec_class = 'common';
    }

?>


<tr>


<td>

<?php

echo htmlspecialchars(
    $row['id']
);

?>

</td>


<td>

<span class="teacher-name">

👨‍🏫

<?php

echo htmlspecialchars(
    $row['teacher_name']
);

?>

</span>

</td>


<td>

<span class="email">

<?php

echo htmlspecialchars(
    $row['email']
);

?>

</span>

</td>


<td>

<?php

echo htmlspecialchars(
    $row['subject_name']
);

?>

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

<span class="specialization <?php echo $spec_class; ?>">

<?php

echo htmlspecialchars(
    $spec ?: 'N/A'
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

}else{

?>


<div class="empty">

<div class="empty-icon">
📭
</div>

<h2>
No Teachers Found
</h2>

<p>
No teacher records are available in the system.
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

⬅ Back to Dashboard

</a>


</div>


<div class="footer">

CampusConnect • J D College of Engineering and Management

</div>


</div>


</body>

</html>