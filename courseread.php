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
    // Get the page via GET request (URL param: page), if non exists default the page to 1
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    // Number of records to show on each page
    $records_per_page = 10;
?>
<!-- course_list.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin -Create Course</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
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
        <h2>Admin - read course</h2>
    </div>


    <div class="content read">
	<h2>Read course</h2>
	<a href="coursecreate.php" class="create-user">Create Course</a>


    <?php
    // Assuming you have a valid database connection
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "psm2";

    $conn = mysqli_connect($host, $username, $password, $database);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Fetch course list from the database
    $courseQuery = "SELECT cs.*, c.course_name FROM courseslot cs
                    JOIN course c ON cs.course_id = c.course_id";
    $courseResult = mysqli_query($conn, $courseQuery);
    ?>

    <!-- Display course list in a table -->
    <table border="1">
        <thead>
            <tr>
                <th>Course Name</th>
                <th>Course Section</th>
                <th>Course Type</th>
                <th>Course Day</th>
                <th>Course Timeslot</th>
                <th>Course Duration</th>
                <th>Course Lecturer</th>
                <th>Course Room</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($courseResult)) {
                echo "<tr>";
                echo "<td>{$row['course_name']}</td>";
                echo "<td>{$row['course_section']}</td>";
                echo "<td>{$row['course_type']}</td>";
                echo "<td>{$row['course_day']}</td>";
                echo "<td>{$row['course_timeslot']}</td>";
                echo "<td>{$row['course_duration']}</td>";
                echo "<td>{$row['course_lecturer']}</td>";
                echo "<td>{$row['course_room']}</td>";
                echo "<td><a href='courseslotedit.php?id={$row['course_slot_id']}'>Edit</a> | <a href='courseslotdelete.php?id={$row['course_slot_id']}'>Delete</a></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <?php
    mysqli_close($conn);
    ?>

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
