<?php 

    include('functions.php');
    if (!isAdmin()) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    }
    if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['user']);
    header("location: login.php");
    }
    $pdo = pdo_connect_mysql();
    $msg = '';
    // Check that the user ID exists
    if (isset($_GET['user_id'])) {
        // Select the record that is going to be deleted
        $stmt = $pdo->prepare('SELECT * FROM user WHERE user_id = ?');
        $stmt->execute([$_GET['user_id']]);
        $users = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$users) {
            exit('User doesn\'t exist with that ID!');
        }
        // Make sure the user confirms before deletion
        if (isset($_GET['confirm'])) {
            if ($_GET['confirm'] == 'yes') {
                // User clicked the "Yes" button, delete record
                $stmt = $pdo->prepare('DELETE FROM user WHERE user_id = ?');
                $stmt->execute([$_GET['user_id']]);
                $msg = 'You have deleted the user!';
            } else {
                // User clicked the "No" button, redirect them back to the read page
                header('Location: userread.php');
                exit;
            }
        }
    } else {
        exit('No ID specified!');
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin -Create User</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="javascript:void(0)" class="openbtn" onclick="openNav()">&#9776; Menu</a>
        <a href="#" class="profile_info" style="float:right" onclick="toggleInfo()"><img src="picture/admin.png"></a>
        <a href="#" style="float:right">Reminder</a>
        <a href="#" style="float:right">Notification</a>
        <a href="admin_account.php" style="float:right">Account</a>
    </div>
    <!-- Side Navigation -->
    <div id="mySidenav" class="sidenav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a> 
        <a href="home.php">Dashboard</a>
        <a href="userread.php">User management</a>
        <a href="courseread.php">Course management</a>
        <a href="section_manage.php">Section Management</a>
    </div>

    <!-- login info -->
    <div id="login_info" class="login_info">
        <div>
            <?php if (isset($_SESSION['user'])) : ?>
            <strong><?php echo $_SESSION['user']['username']; ?></strong>
                <small>
                    <i style="color: #888;">(<?php echo ucfirst($_SESSION['user']['user_type']); ?>)</i> 
                    <br>
                    <a href="home.php?logout='1'" style="color: red;">logout</a>
                </small>
            <?php endif ?>
        </div>
    </div>


    <div class="header">
        <h2>Admin - delete user</h2>
    </div>
    <div class="content delete">
	<h2>Delete Users #<?=$users['user_id']?></h2>
    <?php if ($msg): ?>
    <p><?=$msg?></p>
    <?php else: ?>
	<p>Are you sure you want to delete user #<?=$users['user_id']?>?</p>
    <div class="yesno">
        <a href="userdelete.php?user_id=<?=$users['user_id']?>&confirm=yes">Yes</a>
        <a href="userdelete.php?user_id=<?=$users['user_id']?>&confirm=no">No</a>
    </div>
    <?php endif; ?>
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
    </script>
</body>
</html>
