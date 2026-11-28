<?php
session_start();

if(!isset($_POST['login'])){
    $_SESSION = array();
    if(isset($_COOKIE[session_name()])){
        setcookie(session_name(), '', time() - 3600, '/');
    }
    session_destroy();
    session_start(); 
}

$error = "";
if(isset($_POST['login'])){

    $conn = mysqli_connect("localhost", "root", "", "sams_auth");
    if(!$conn){ die("DB Connection Failed"); }

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password, $user['password'])){
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'user'){
            header("Location: user-dashboard.php");
        } else if($user['role'] == 'admin'){
            header("Location: admin-dashboard.php");
        } else if($user['role'] == 'super admin'){
            header("Location: super-dashboard.php");
        }
        exit();

    } else {
        $error = "Username or Password Incorrect!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login | SAMS</title>
<link href="bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(135deg,#4e73df,#224abe);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    background:white;
    width:380px;
    padding:35px;
    border-radius:15px;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
}

.card h2{
    text-align:center;
    color:#4e73df;
    margin-bottom:5px;
}

.card p{
    text-align:center;
    color:#888;
    font-size:13px;
    margin-bottom:20px;
}

label{
    font-size:13px;
    font-weight:600;
    color:#555;
}

.pass-box{
    position:relative;
}

.pass-box span{
    position:absolute;
    right:12px;
    top:18px;
    cursor:pointer;
    font-size:13px;
    color:#4e73df;
}

button:hover{
    background:#2e59d9;
}

.error-box{
    background:#fdecea;
    color:#c0392b;
    padding:12px;
    border-radius:8px;
    border-left:4px solid #e74a3b;
    font-size:14px;
    font-weight:600;
    margin-bottom:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    animation:shake 0.4s;
}

.error-box b{
    cursor:pointer;
}

@keyframes shake {

    0%,100%{
        transform:translateX(0)
    }
    25%{
        transform:translateX(-5px)
    }
    75%{
        transform:translateX(5px)
    }
}

</style>

</head>
<body>

<div class="card">

    <h2>Welcome Back</h2>
    <p>Login to SAMS Dashboard</p>   

    <form method="POST">

        <label>Username</label>
        <input type="text" class="form-control" name="username" placeholder="Enter username" required><br>

        <label>Password</label>
        <div class="pass-box">
            <input type="password" class="form-control" name="password" id="password" placeholder="Enter password" required>
            <!-- <span onclick="togglePass()">Show</span> -->
        </div><br>

        <button class="btn btn-success" type="submit" name="login" style="width: 100%;">Login</button>

    </form><br>

    <center><p><a href="home.html">Go back</a></p></center>
    
     <?php if($error != ""){ ?>
        <div class="error-box" id="errorBox">
            <span>⚠️ <?php echo $error; ?></span>
            <b onclick="closeError()">✕</b>
        </div>
    <?php } ?>

</div>

<script>

function closeError(){
    document.getElementById("errorBox").style.display = "none";
} 

setTimeout(function(){
    let e = document.getElementById("errorBox");
    if(e){ e.style.display = "none"; }
}, 4000);

</script>

</body>
</html>