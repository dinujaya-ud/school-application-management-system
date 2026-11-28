<?php

session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'super admin'){
    header("Location: login.php");
    exit();
}

$super_host = "localhost";
$super_username = "root";
$super_password = "";
$super_dbname = "sams_auth";

$super_conn = new mysqli($super_host, $super_username, $super_password, $super_dbname);
if ($super_conn->connect_error){
    die("Database connection failed: " . $super_conn->connect_error);
}

$message = "";

if (isset($_POST['save_btn'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $super_conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashed_password, $role);

    if ($stmt->execute()) {
        $message = "✅ Saved! as : $username - $role ";
    } else {
        $message = "❌ Error: Username must be unique";
    }
}

if (isset($_POST['delete_btn'])) {
    $delete_id = $_POST['delete_id'];
    $stmt = $super_conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $message = "🗑️ User එක Delete වුනා.";
    }
}

$super_result = $super_conn->query("SELECT id, username, role, created_at FROM users ORDER BY id DESC");

$host = "localhost";
$username = "root";
$password = "";
$dbname = "school_db";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error){
    die("Database connection failed: " . $conn->connect_error);
}


if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['approve'])) {
    $id = $_POST['approve_id'];
    $stmt = $conn->prepare("UPDATE school_applications SET application_status = 'approved' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: super-dashboard.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['return'])) {
    $id = $_POST['return_id'];
    $stmt = $conn->prepare("UPDATE school_applications SET application_status = 'returned' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: super-dashboard.php");
    exit();
}


$total = 0;

$sql = "SELECT COUNT(*) AS total FROM school_applications";
$result = $conn->query($sql);

if($result) {
    $row = $result->fetch_assoc();
    $total = $row['total'];
}

$return = 0;

$res = $conn->query("SELECT COUNT(*) AS total FROM school_applications WHERE application_status = 'returned'");
if($res){
    $return = $res->fetch_assoc()['total'];
}

$approved = 0;

$app = $conn->query("SELECT COUNT(*) AS total FROM school_applications WHERE application_status = 'approved'");
if($app){
    $approved = $app->fetch_assoc()['total'];
}

$pending = 0;

$pen = $conn->query("SELECT COUNT(*) AS total FROM school_applications WHERE application_status = 'pending'");
if($pen){
    $pending = $pen->fetch_assoc()['total'];
}


$list = $conn->query("SELECT id, full_name, application_status, grade FROM school_applications ORDER BY id DESC");

$recent_sql = "SELECT * FROM school_applications ORDER BY id DESC LIMIT 3";
$recent_result = mysqli_query($conn, $recent_sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.2.0/css/all.min.css">
    <link href="bootstrap.min.css" rel="stylesheet">


<style>
/* 
html {
    scrollbar-gutter: stable !important;
} */

.click {
    font-size: 17px;
    font-weight: 500;
    cursor: pointer;
    position: relative;
    padding-bottom: 5px;
}

.click::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0%;
    height: 2px;
    background-color: white;
    transition: width 0.3s ease;
}

.click:hover::after {
    width: 100%;
}

.click:hover {
    color: white;
}

.logo {
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;
    display: inline-block;
    position: relative;
    color: white;
    padding: 5px 12px;
    border-radius: 12px;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    overflow: hidden;
}

.logo:hover {
    transform: scale(1.08);
    color: #ffd6d6;
    background: rgba(255, 80, 80, 0.15);
    box-shadow: 0 0 20px rgba(255, 60, 60, 0.4), inset 0 0 15px rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(2px);
    text-shadow: 0 0 12px rgba(255, 90, 90, 0.9);
}

.logo::before {
    content: "";
    position: absolute;
    top: -100%;
    left: -50%;
    width: 50%;
    height: 300%;
    background: linear-gradient(100deg, transparent, rgba(255,255,255,0.5), transparent);
    transform: rotate(20deg);
    transition: left 0.8s ease;
}

.logo:hover::before {
    left: 130%;
}

.logo::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: radial-gradient(circle, rgba(255,255,255,0.7) 1px, transparent 1.5px);
    background-size: 12px 12px;
    background-position: 0 0;
    opacity: 0;
    pointer-events: none;
}

.logo:hover::after {
    opacity: 1;
    animation: rain-drop 0.6s linear infinite;
}

@keyframes rain-drop {
    0% { background-position: 0 0; }
    100% { background-position: 0 12px; }
}


/* Dashboard Cards */

.card-row {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.stat-card {
    flex: 1;
    min-width: 200px;
    background: white;
    padding: 20px;
    border-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    /* Photo එකේ වගේ Box Shadow එක */
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border-left: 4px solid #ddd;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.card-label {
    font-size: 12px;
    font-weight: 700;
    color: #888;
    letter-spacing: 1px;
}

.card-value {
    font-size: 28px;
    font-weight: bold;
    color: #333;
    margin-top: 5px;
}

.card-icon {
    font-size: 28px;
    opacity: 0.25;
}

.stat-card.blue { 
    border-left-color: #4e73df; 
}
.stat-card.blue .card-icon { 
    color: #4e73df; 
}
.stat-card.green { 
    border-left-color: #1cc88a; 
}
.stat-card.green .card-icon { 
    color: #1cc88a; 
}
.stat-card.yellow { 
    border-left-color: #f6c23e; 
}
.stat-card.yellow .card-icon { 
    color: #f6c23e; 
}
.stat-card.red { 
    border-left-color: #e74a3b; 
}
.stat-card.red .card-icon { 
    color: #e74a3b; 
}

/* Bottom dashboard area */

.dash-bottom {
    display: flex;
    gap: 20px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.dash-box {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    flex: 1;
    min-width: 280px;
}

.bar {
    background: #eee;
    height: 10px;
    border-radius: 20px;
    overflow: hidden;
}

.fill { 
    height: 100%; 
    border-radius: 20px; 
}
.fill.green { 
    background: #1cc88a; 
}
.fill.yellow { 
    background: #f6c23e; 
}
.fill.red { 
    background: #e74a3b; 
}

</style>


</head>
<body>
 
<div class="container-flued" style="background-color: #a37cf0; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center;">

    <span class="logo" style="font-size: 22px; font-weight: bold;">SAMS | Schools <i class="fa-solid fa-house"></i></span>

    <div style="display: flex; gap: 30px;">
        <span class="click" onclick="showSection('dashboard')">Dashboard <i class="fa-solid fa-gauge-high"></i></span>        
        <span class="click" onclick="showSection('applications')">Applications <i class="fa-solid fa-file-lines"></i></span>
        <span class="click" onclick="showSection('control')">Users <i class="fa-solid fa-users"></i></span>
        <span class="click" onclick="showSection('reports')">Reports <i class="fa-solid fa-chart-line"></i></span>
        <span class="click">   
            <a style="color: white; text-decoration:none;" href="login.php" onclick="return confirm('Are you sure ?')" class="logout">
                Log Out <i class="fa-solid fa-right-from-bracket"></i> 
            </a>
        </span>
    </div>

</div>

<br><br>

<div class="container">

    <div id="dashboard">

        <h2 style="margin-bottom: 20px;"> Dashboard</h2>

        <div class="card-row">

            <div class="stat-card blue">
                <div>
                    <div class="card-label">TOTAL APPLICATIONS</div>
                    <div class="card-value"><?php echo $total; ?></div>
                </div>
                <div class="card-icon"><i class="fa-solid fa-file-lines"></i></div>
            </div>

            <div class="stat-card green">
                <div>
                    <div class="card-label">APPROVED</div>
                    <div class="card-value"><?php echo $approved; ?></div>
                </div>
                <div class="card-icon"><i class="fa-solid fa-circle-check"></i></div>
            </div>

            <div class="stat-card yellow">
                <div>
                    <div class="card-label">PENDING</div>
                    <div class="card-value"><?php echo $pending; ?></div>
                </div>
                <div class="card-icon"><i class="fa-solid fa-clock"></i></div>
            </div>

            <div class="stat-card red">
                <div>
                    <div class="card-label">RETURNED</div>
                    <div class="card-value"><?php echo $return; ?></div>
                </div>
                <div class="card-icon"><i class="fa-solid fa-rotate-left"></i></div>
            </div>

        </div>

        <br>

        <div class="dash-bottom">

            <div class="dash-box">
                <h4 style="margin-bottom: 15px;">Recent Applications</h4>
                <table class="table table-hover" style="margin:0;">
                    <thead>
                        <tr><th>Name</th><th>Reference No.</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php

                        while($row = mysqli_fetch_assoc($recent_result)) {
                            echo "<tr><td>".$row['full_name']."</td><td>".$row['ref_no']."</td><td>".$row['application_status']."</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="dash-box">
                <h4 style="margin-bottom: 15px;">Overview</h4>

                <p>Approved - <?php echo $approved; ?> / <?php echo $total; ?></p>
                <div class="bar"><div class="fill green" style="width: <?php echo ($approved/$total)*100; ?>%;"></div></div>

                <p style="margin-top:15px;">Pending - <?php echo $pending; ?> / <?php echo $total; ?></p>
                <div class="bar"><div class="fill yellow" style="width: <?php echo ($pending/$total)*100; ?>%;"></div></div>

                <p style="margin-top:15px;">Returned - <?php echo $return; ?> / <?php echo $total; ?></p>
                <div class="bar"><div class="fill red" style="width: <?php echo ($return/$total)*100; ?>%;"></div></div>

                <!-- <p style="margin-top: 20px; color:#888; font-size: 13px;">Total Applications: <b style="color:#333;"><?php echo $total; ?></b></p> -->
            </div>

        </div>

    </div>

    <!-- For Super admin only -->


    <div id="control" style="display: none;">

        <div class="row">
            <div class="col-sm-4">
                <p class="text-success fw-bold"><?php echo $message; ?></p>
             
                <div class="card p-4 mb-4">
                    <h4>Add New User</h4><br>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div><br>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="" selected disabled>-- Select Role --</option>
                                <option value="user">user</option>
                                <option value="admin">admin</option>
                                <option value="super admin">super admin</option>
                            </select>
                        </div>
                        <button type="submit" name="save_btn" class="btn btn-success" style="width: 100%;">Create</button>
                    </form>
                </div>
            </div>

            <div class="col-sm-8">

                <!-- USERS LIST TABLE -->
                <div class="card p-4">
                    <h4>All Users (<?php echo $super_result->num_rows; ?>)</h4>
                    <table class="table table-bordered table-striped mt-3">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th><center>Action</center></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $super_result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td><span class="badge bg-primary text-white"><?php echo $row['role']; ?></span></td>
                                <td><?php echo $row['created_at']; ?></td>
                                <td>
                                    <!-- Delete Button -->
                                    <form method="POST" onsubmit="return confirm('Are you sure to delete : <?php echo $row['username']; ?> ');">
                                        <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                        <center><button type="submit" name="delete_btn" class="btn btn-danger btn-sm">Delete</button></center>
                                    </form>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>


    <div id="applications" style="display: none;">

        <div style="max-height: 500px; overflow-y:auto; border: 1px solid #ddd; border-radius: 10px;">

             <table class="table table-hover" style="margin: 0;">

                <thead style="background-color: #bd2e95; color: white;">
                    <th width="20%">Name</th>
                    <th width="20%">Grade</th>
                    <th width="20%">Status</th>
                    <th width="20%" >More details</th>
                    <th width="20%">Return</th>
                </thead>

                <?php while($row = $list->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['full_name']; ?></td>
                    <td><?php echo $row['grade']; ?></td>
                    <td><?php echo $row['application_status']; ?></td>
                    <td style="padding-left: 40px;">
                        <a href="view.php?id=<?php echo $row['id']; ?>">View</a>                    
                    </td>

                    <td>
                        <?php if($row['application_status'] == 'pending'): ?>
                        
                            <form method="POST">
                                <input type="hidden" name="approve_id" value="<?php echo $row['id']; ?>">
                                <button class="btn btn-success btn-sm" type="submit" name="approve">Approve</button>
                                <input type="hidden" name="return_id" value="<?php echo $row['id']; ?>">
                                <button class="btn btn-danger btn-sm" type="submit" name="return">Return</button>
                            </form>

                            <?php elseif($row['application_status'] == 'approved'): ?>
                                ✅ Approved

                            <?php elseif($row['application_status'] == 'returned'): ?>
                                ❌ Returned

                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>

            </table>

        </div>   

    </div>

    <div id="reports" style="display: none;">
                                
        <div class="row">
            <div class="col-sm-12">
                <form>
                    <input type="text" class="form-control" placeholder="Submit a new report"><br>
                    <input type="file"><br><br>
                    <button type="submit" class="btn btn-primary">Submit</button>              
                </form>              
            </div>
        </div><br><hr><br>
            
       <p>
            Stay organized with all your school reports in one place. 
            Submit new reports, attach supporting documents, and keep track of school performance easily and efficiently.
       </p>

    </div>

</div>

<script>

function showSection(sectionName) {
    
    document.getElementById('dashboard').style.display = 'none';
    document.getElementById('applications').style.display = 'none';
    document.getElementById('reports').style.display = 'none';
    document.getElementById('control').style.display = 'none';

    document.getElementById(sectionName).style.display = 'block';
}

</script>

</body>
</html>
