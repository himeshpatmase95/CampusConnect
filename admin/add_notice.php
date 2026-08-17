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
   ADD NOTICE
   ============================== */

if(isset($_POST['submit'])){

    $title = trim($_POST['title'] ?? '');

    $description = trim($_POST['description'] ?? '');

    $posted_by = intval($_SESSION['id']);


    /* Validate */

    if($title == '' || $description == ''){

        $error = "Please fill all fields.";

    }
    else{

        $title = mysqli_real_escape_string(
            $conn,
            $title
        );

        $description = mysqli_real_escape_string(
            $conn,
            $description
        );


        $query = mysqli_query($conn,"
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
                '$posted_by'
            )
        ");


        if($query){

            header("Location: notice.php");

            exit();

        }
        else{

            $error =
                "Failed to save notice: " .
                mysqli_error($conn);

        }

    }

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Add Notice - CampusConnect</title>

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


.container{

    width:94%;

    max-width:600px;

    margin:50px auto;

}


.card{

    background:white;

    padding:30px;

    border-radius:10px;

    box-shadow:0 2px 8px #ddd;

}


h2{

    margin-top:0;

    color:#0d6efd;

}


label{

    display:block;

    font-weight:bold;

    margin-top:15px;

    margin-bottom:7px;

}


input,
textarea{

    width:100%;

    padding:12px;

    border:1px solid #ccc;

    border-radius:5px;

    font-family:Arial;

    font-size:14px;

}


textarea{

    resize:vertical;

}


button{

    margin-top:15px;

    background:#0d6efd;

    color:white;

    padding:11px 20px;

    border:none;

    border-radius:5px;

    cursor:pointer;

    font-weight:bold;

}


button:hover{

    background:#0b5ed7;

}


.back{

    display:inline-block;

    margin-top:20px;

    color:#0d6efd;

    text-decoration:none;

    font-weight:bold;

}


.error{

    background:#f8d7da;

    color:#842029;

    padding:12px;

    border-radius:5px;

    margin-bottom:15px;

}


.info{

    background:#e7f1ff;

    color:#084298;

    padding:12px;

    border-radius:5px;

    margin-bottom:20px;

    font-size:14px;

}

</style>

</head>


<body>


<div class="container">


<div class="card">


<h2>

📢 Add Notice

</h2>


<?php

if(isset($error)){

?>

<div class="error">

<?php

echo htmlspecialchars($error);

?>

</div>

<?php

}

?>


<div class="info">

The notice will automatically be posted using your logged-in account.

</div>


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

Description

</label>


<textarea
name="description"
rows="7"
placeholder="Enter notice description"
required
></textarea>


<button
type="submit"
name="submit"
>

📢 Publish Notice

</button>


</form>


<a
href="notice.php"
class="back"
>

⬅ Back to Notice Board

</a>


</div>


</div>


</body>

</html>