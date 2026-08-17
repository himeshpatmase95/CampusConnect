
<?php
session_start();
include "config/config.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0){

        $row = mysqli_fetch_assoc($result);

        if(password_verify($password,$row['password'])){

            $_SESSION['id'] = $row['id'];
            $_SESSION['name'] = $row['full_name'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role'];

            if($row['role']=="admin"){
                header("Location: admin/dashboard.php");
            }
            elseif($row['role']=="teacher"){
                header("Location: teacher/dashboard.php");
            }
            else{
                header("Location: student/dashboard.php");
            }

            exit();

        }else{
            echo "<script>alert('Wrong Password');</script>";
        }

    }else{
        echo "<script>alert('Email Not Found');</script>";
    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CampusConnect ERP | JDCOEM</title>

<style>

*{
    box-sizing:border-box;
}

body{

    margin:0;

    font-family:
    "Segoe UI",
    Arial,
    Helvetica,
    sans-serif;

    min-height:100vh;

    background:
    linear-gradient(
        135deg,
        #eef3f9 0%,
        #f8fafc 50%,
        #e9eff7 100%
    );

    display:flex;

    align-items:center;

    justify-content:center;

    color:#1b1f24;

}


/* =========================
   MAIN WRAPPER
========================= */

.login-wrapper{

    width:100%;

    max-width:1050px;

    min-height:620px;

    margin:30px;

    background:#ffffff;

    border-radius:18px;

    overflow:hidden;

    box-shadow:
        0 18px 45px rgba(18,59,122,.14);

    display:grid;

    grid-template-columns:45% 55%;

}


/* =========================
   LEFT SIDE
========================= */

.left-panel{

    background:
    linear-gradient(
        145deg,
        #0d2f63,
        #123b7a 55%,
        #174b91
    );

    color:white;

    padding:45px;

    display:flex;

    flex-direction:column;

    justify-content:center;

    position:relative;

    overflow:hidden;

}


/* Decorative circles */

.left-panel::before{

    content:"";

    position:absolute;

    width:260px;

    height:260px;

    border-radius:50%;

    border:1px solid rgba(255,255,255,.12);

    top:-100px;

    right:-100px;

}

.left-panel::after{

    content:"";

    position:absolute;

    width:320px;

    height:320px;

    border-radius:50%;

    border:1px solid rgba(255,255,255,.08);

    bottom:-170px;

    left:-160px;

}


/* LOGO */

.logo-area{

    text-align:center;

    position:relative;

    z-index:2;

}

.college-logo{

    width:125px;

    height:125px;

    object-fit:contain;

    background:white;

    padding:8px;

    border-radius:50%;

    box-shadow:
        0 8px 25px rgba(0,0,0,.18);

}


.college-name{

    margin-top:25px;

    font-size:26px;

    line-height:1.25;

    font-weight:700;

}


.college-subtitle{

    margin-top:12px;

    font-size:14px;

    color:#dce8f8;

    line-height:1.6;

}


.gold-line{

    width:70px;

    height:3px;

    background:#d4af37;

    margin:22px auto;

    border-radius:5px;

}


.erp-title{

    font-size:20px;

    font-weight:600;

    letter-spacing:.5px;

}


.erp-description{

    margin-top:10px;

    font-size:13px;

    color:#d7e4f5;

    line-height:1.6;

}


/* =========================
   RIGHT SIDE
========================= */

.right-panel{

    padding:55px;

    display:flex;

    align-items:center;

    justify-content:center;

    background:#ffffff;

}


.login-content{

    width:100%;

    max-width:410px;

}


.login-heading{

    color:#123b7a;

    font-size:30px;

    font-weight:700;

    margin:0;

}


.login-subheading{

    color:#707780;

    font-size:14px;

    margin-top:8px;

    margin-bottom:35px;

}


/* =========================
   FORM
========================= */

.form-group{

    margin-bottom:20px;

}


.form-group label{

    display:block;

    margin-bottom:8px;

    color:#29313a;

    font-size:13px;

    font-weight:600;

}


.input-wrapper{

    position:relative;

}


.input-icon{

    position:absolute;

    left:15px;

    top:50%;

    transform:translateY(-50%);

    font-size:17px;

    color:#123b7a;

}


input[type="email"],
input[type="password"]{

    width:100%;

    height:52px;

    border:1px solid #d8dee8;

    border-radius:8px;

    padding:0 15px 0 45px;

    font-size:14px;

    outline:none;

    background:#fbfcfe;

    transition:.2s;

}


input[type="email"]:focus,
input[type="password"]:focus{

    border-color:#123b7a;

    background:#ffffff;

    box-shadow:
        0 0 0 3px rgba(18,59,122,.08);

}


/* =========================
   LOGIN BUTTON
========================= */

.login-button{

    width:100%;

    height:52px;

    margin-top:8px;

    border:none;

    border-radius:8px;

    background:#123b7a;

    color:white;

    font-size:15px;

    font-weight:700;

    cursor:pointer;

    transition:.2s;

    box-shadow:
        0 5px 14px rgba(18,59,122,.18);

}


.login-button:hover{

    background:#0d2f63;

    transform:translateY(-1px);

    box-shadow:
        0 7px 18px rgba(18,59,122,.25);

}


/* =========================
   SECURITY TEXT
========================= */

.security{

    margin-top:22px;

    padding:12px 14px;

    background:#f5f8fc;

    border-left:3px solid #d4af37;

    border-radius:5px;

    color:#68717c;

    font-size:12px;

    line-height:1.5;

}


/* =========================
   FOOTER
========================= */

.login-footer{

    text-align:center;

    margin-top:30px;

    padding-top:20px;

    border-top:1px solid #edf0f4;

    color:#7a828c;

    font-size:12px;

}


.login-footer strong{

    color:#123b7a;

}


/* =========================
   MOBILE
========================= */

@media(max-width:850px){

    .login-wrapper{

        grid-template-columns:1fr;

        max-width:500px;

        min-height:auto;

    }

    .left-panel{

        padding:35px 25px;

    }

    .college-logo{

        width:100px;

        height:100px;

    }

    .college-name{

        font-size:22px;

    }

    .right-panel{

        padding:40px 30px;

    }

}


@media(max-width:500px){

    body{

        align-items:flex-start;

    }

    .login-wrapper{

        margin:15px;

        border-radius:14px;

    }

    .left-panel{

        padding:30px 20px;

    }

    .right-panel{

        padding:35px 22px;

    }

    .login-heading{

        font-size:26px;

    }

}

</style>

</head>


<body>


<div class="login-wrapper">


<!-- =========================
     LEFT PANEL
========================= -->

<div class="left-panel">

<div class="logo-area">


<img
src="images/logo.jpeg"
alt="JD College of Engineering & Management Logo"
class="college-logo"
>


<div class="college-name">

J D College of<br>
Engineering & Management

</div>


<div class="gold-line"></div>


<div class="college-subtitle">

An Autonomous Institute<br>
Nagpur, Maharashtra

</div>


<div class="erp-title">

CampusConnect ERP

</div>


<div class="erp-description">

A centralized academic management
platform for students, faculty and
administration.

</div>


</div>

</div>


<!-- =========================
     RIGHT PANEL
========================= -->

<div class="right-panel">


<div class="login-content">


<h1 class="login-heading">

Welcome Back

</h1>


<p class="login-subheading">

Sign in to access your CampusConnect ERP account.

</p>


<form method="POST">


<!-- EMAIL -->

<div class="form-group">

<label for="email">

Email Address

</label>


<div class="input-wrapper">

<span class="input-icon">
✉
</span>

<input
type="email"
id="email"
name="email"
placeholder="Enter your email address"
required
autocomplete="email"
>

</div>

</div>


<!-- PASSWORD -->

<div class="form-group">

<label for="password">

Password

</label>


<div class="input-wrapper">

<span class="input-icon">
🔒
</span>

<input
type="password"
id="password"
name="password"
placeholder="Enter your password"
required
autocomplete="current-password"
>

</div>

</div>


<!-- LOGIN -->

<button
type="submit"
name="login"
class="login-button"
>

Login to CampusConnect

</button>


</form>


<div class="security">

🔐 Your account credentials are securely
processed through the CampusConnect
authentication system.

</div>


<div class="login-footer">

<strong>
J D College of Engineering & Management
</strong>

<br>

CampusConnect ERP • Education to Eternity

</div>


</div>

</div>


</div>


</body>

</html>

