<?php
    include('functions.php');
    if (!isLoggedIn()) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    }
    
$pdo = pdo_connect_mysql();
$user_id = $_SESSION['user']['user_id'];
$user_type = $_SESSION['user']['user_type'];

$stmt = $pdo->prepare('SELECT sug_section FROM user WHERE user_id = :user_id');
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_STR);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
     <!-- Navigation Bar -->
     <div class="navbar">
        <a href="javascript:void(0)" class="openbtn" onclick="openNav()">&#9776; Menu</a>
        <a href="#" class="profile_info" style="float:right" onclick="toggleInfo()"><img src="picture/user.png"></a>
        <a href="#" class="reminder" style="float:right" onclick="toggleReminder()">Reminder</a>
        <a href="#" style="float:right">Notification</a>
        <a href="lecturer_account.php" style="float:right">Account</a>
    </div>
    <!-- Side Navigation -->
    <div id="mySidenav" class="sidenav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a> 
        <a href="lec_home.php">Dashboard</a>
        <a href="generate_timetable_lecturer.php">Timetable Checking</a>
        <a href="student_timetable_check.php">Student Timetable Checking</a>
    </div>
    
    <!-- notification message -->
    <?php if (isset($_SESSION['success'])) : ?>
    <div class="error success" >
        <h3>
            <?php 
            echo $_SESSION['success']; 
            unset($_SESSION['success']);
            ?>
        </h3>
    </div>
    <?php endif ?>
    
    <!-- login info -->
    <div id="login_info" class="login_info">
        <div>
            <?php if (isset($_SESSION['user'])) : ?>
            <strong><?php echo $_SESSION['user']['user_id']; ?></strong>
                <small>
                    <i style="color: #888;">(<?php echo ucfirst($_SESSION['user']['user_type']); ?>)</i> 
                    <br>
                    <a href="home.php?logout='1'" style="color: red;">logout</a>
                </small>
            <?php endif ?>
        </div>
    </div>
    <div id="reminder_info" class="reminder_info">
    <div>
        <?php if (isset($_SESSION['user'])) : ?>
            <strong><?php echo $_SESSION['user']['user_id']; ?></strong>
            <small>
                <i style="color: #888;">(<?php echo ucfirst($_SESSION['user']['user_type']); ?>)</i> 
            </small>
            <br><br>
            <li> Your PAK are suggested to register for faculty course in <?=htmlspecialchars($user['sug_section'])?> .</li>
        <?php endif ?>
    </div>
    </div>

    <div class="content">
        <h1>Lecturer Page</h1>
    </div>



    <script>
    function openNav() {
        document.getElementById("mySidenav").style.width = "250px";
        document.getElementById("main").style.marginLeft = "250px";
    }

    function closeNav() {
        document.getElementById("mySidenav").style.width = "0";
        document.getElementById("main").style.marginLeft= "0";
    }
    // JavaScript function to toggle the additional information
    function toggleInfo() {
        var infoDiv = document.getElementById('login_info');
        infoDiv.style.display = infoDiv.style.display === 'block' ? 'none' : 'block';
    }
    function toggleReminder() {
        var infoDiv = document.getElementById('reminder_info');
        infoDiv.style.display = infoDiv.style.display === 'block' ? 'none' : 'block';
    }
    </script>
</body>
</html>