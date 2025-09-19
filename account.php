<?php
include('functions.php');

// Redirect if user is not logged in
if (!isLoggedIn()) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}

// Fetch user data from session
$user_id = $_SESSION['user']['user_id'];
$user_type = $_SESSION['user']['user_type'];

// Fetch user details from the database
$db = new mysqli('localhost', 'root', '', 'psm2');

if ($db->connect_errno) {
    echo "Failed to connect to MySQL: " . $db->connect_error;
    exit();
}

$query = "SELECT * FROM user WHERE user_id = '$user_id'";
$result = $db->query($query);
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize form data
    $phone_no = $_POST['phone_no'];
    $personal_email = $_POST['personal_email'];

    // Handle the image upload
    if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
        $imgData = file_get_contents($_FILES['picture']['tmp_name']);
        $imgData = $db->real_escape_string($imgData);

        // Update user details in the database with picture
        $update_query = "UPDATE user SET phone_no='$phone_no', personal_email='$personal_email', picture='$imgData' WHERE user_id='$user_id'";
    } else {
        // Update user details in the database without picture
        $update_query = "UPDATE user SET phone_no='$phone_no', personal_email='$personal_email' WHERE user_id='$user_id'";
    }

    if ($db->query($update_query) === TRUE) {
        $_SESSION['success'] = "Personal information updated successfully";
    } else {
        $_SESSION['error'] = "Error updating personal information: " . $db->error;
    }
    header('location: account.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="javascript:void(0)" class="openbtn" onclick="openNav()">&#9776; Menu</a>
        <a href="#" class="profile_info" style="float:right" onclick="toggleInfo()"><img src="picture/user.png"></a>
        <a href="#" class="reminder" style="float:right" onclick="toggleReminder()">Reminder</a>
        <a href="#" style="float:right">Notification</a>
        <a href="account.php" style="float:right">Account</a>
    </div>
    <!-- Side Navigation -->
    <div id="mySidenav" class="sidenav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a> 
        <a href="index.php">Dashboard</a>
        <a href="generate_timetable.php">Timetable Checking</a>
        <a href="student_timetable.php">Timetable Generating</a>
        <a href="history_timetable.php">History Timetable</a>
    </div>
    <!-- Login Info -->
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
    <div class="content">
        <h2>Edit Account</h2>
    </div>
    <?php include('message.php'); ?>

    <div class="container">
        <div class="content update">
            <!-- Personal Detail Form -->
            <h3>Personal Detail</h3>
            <form method="post" action="" enctype="multipart/form-data">
                <label for="picture">Picture:</label>
                <?php if (!empty($user['picture'])): ?>
                    <img src="data:image/jpeg;base64,<?php echo base64_encode($user['picture']); ?>" alt="User Picture" width="100" height="100">
                <?php else: ?>
                    <img src="picture/user.png" alt="Default Picture" width="100" height="100">
                <?php endif; ?>
                <input type="file" name="picture" id="picture" accept="image/*">
                <br>
                <label for="user_id">User ID:</label>
                <input type="text" name="user_id" id="user_id" value="<?php echo $user['user_id']; ?>" readonly disabled>
                <br>
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" value="<?php echo $user['name']; ?>" readonly disabled>
                <br>
                <label for="phone_no">Phone No:</label>
                <input type="text" name="phone_no" id="phone_no" value="<?php echo $user['phone_no']; ?>">
                <br>
                <label for="personal_email">Personal Email:</label>
                <input type="email" name="personal_email" id="personal_email" value="<?php echo $user['personal_email']; ?>">
                <br>
                <button type="submit">Update Personal Detail</button>
            </form>
        </div>
    </div>        
    <div class="content update">
    <!-- Academic Detail Form -->
    <h3>Academic Detail</h3>
    <form method="post" action="">
        <label for="faculty">Faculty:</label>
        <input type="text" name="faculty" id="faculty" value="<?php echo $user['faculty']; ?>" readonly disabled>
        <br>
        <label for="programme">Programme:</label>
        <input type="text" name="programme" id="programme" value="<?php echo $user['programme']; ?>" readonly disabled>
        <br>
        <label for="year_start">Year Start:</label>
        <input type="text" name="year_start" id="year_start" value="<?php echo $user['year']; ?>" readonly disabled>
        <br>
        <label for="pak">PAK:</label>
        <input type="text" name="pak" id="pak" value="<?php echo $user['pak']; ?>" readonly disabled>
        <br>
    </form>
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
