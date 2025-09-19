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
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin -Create Course</title>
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
        <h2>Admin - Create Course</h2>
    </div>
    <div class="container">
    <!--user-->
    <div class="content update">
        <h2>Create Course</h2>
        <a href="courseread.php" class="create-users">Back to course list</a>
        <form action="process_course.php" method="post">
        <label for="courseId">Course ID:</label>
        <input type="text" id="courseId" name="courseId" required>

        <label for="courseName">Course Name:</label>
        <input type="text" id="courseName" name="courseName" required>

        <label for="courseDepartment">Course Department:</label>
        <select id="courseDepartment" name="courseDepartment" required>
                <option value="fsktm">FSKTM</option>
                <option value="fkaab">FKAAB</option>
                <option value="fkee">FKEE</option>
                <option value="fkmp">FKMP</option>
                <option value="fptv">FPTV</option>
                <option value="fptp">FPTP</option>
                <option value="fast">FAST</option>
                <option value="ftk">FTK</option>
                <option value="ppb">PPB</option>
                <option value="ppuk">PPUK</option>
            </select>

        <button type="submit">Save Course</button>
    </form>

    <div class="content">
        <h2>Admin - Create Course Slot</h2>
    </div>
    <form action="process_course_slot.php" method="post">
        <!-- New form fields for course slot information -->
        <label for="courseSelect">Select Course:</label>
        <select id="courseSelect" name="courseId" required>
            <!-- PHP code to fetch and display course options -->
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

                // Example query to fetch course information
                $courseQuery = "SELECT * FROM course";
                $courseResult = mysqli_query($conn, $courseQuery);

                // Display course options in the dropdown list
                while ($courseRow = mysqli_fetch_assoc($courseResult)) {
                    echo "<option value='{$courseRow['course_id']}'>{$courseRow['course_name']}</option>";
                }

                mysqli_close($conn);
            ?>
        </select>

        <label for="courseSection">Course Section:</label>
        <select id="courseSection" name="courseSection" required>
            <option value="1">Sec 1</option>
            <option value="2">Sec 2</option>
            <option value="3">Sec 3</option>
            <option value="4">Sec 4</option>
            <option value="5">Sec 5</option>
            <option value="6">Sec 6</option>
            <option value="7">Sec 7</option>
            <option value="8">Sec 8</option>
            <option value="9">Sec 9</option>
            <option value="10">Sec 10</option>
            <option value="11">Sec 11</option>
            <option value="12">Sec 12</option>
            <option value="13">Sec 13</option>
        </select>

        <label for="courseType">Course Type:</label>
        <select id="courseType" name="courseType" required>
            <option value="lecture">Lecture / Kuliah</option>
            <option value="tutorial">Tutorial</option>
        </select>

        <label for="courseDay">Course Day:</label>
        <select id="courseDay" name="courseDay" required>
            <option value="Monday">Monday</option>
            <option value="Tuesday">Tuesday</option>
            <option value="Wednesday">Wednesday</option>
            <option value="Thursday">Thursday</option>
            <option value="Friday">Friday</option>
        </select>

        <label for="courseTimeslot">Course Timeslot:</label>
        <input type="time" id="courseTimeslot" name="courseTimeslot" min="08:00" max="22:00" required>

        <label for="courseDuration">Course Duration (hours):</label>
        <select id="courseDuration" name="courseDuration" required>
            <option value="1">1 hour</option>
            <option value="2">2 hours</option>
            <option value="3">3 hours</option>
            <option value="4">4 hours</option>
            <option value="5">5 hours</option>
            <option value="6">6 hours</option>
        </select>

        <label for="courseLecturer">Course Lecturer:</label>
        <select id="courseLecturer" name="courseLecturer" required>
            <option value="Prof. Dr. Hairulnizam">Prof Dr. HAIRULNIZAM BIN MAHDIN</option>
            <option value="Dr. Rosmamalmi">Dr. ROSMAMALMI BINTI MAT NAWI</option>
            <option value="Dr. Nayef">Dr. NAYEF ABDULWAHAB MOHAMMED </option>
            <option value="Pn. Rozanawati">Pn. ROZANAWATI BINTI DARMAN</option>
            <option value="Dr. Suhaimi">Dr. SUHAIMI BIN ABD ISHAK</option>
            <option value="Dr. Nurul Aswa">Dr. NURUL ASWA BINTI OMAR</option>
            <option value="Dr. Firkhan">Dr. FIRKHAN ALI BIN HAMID ALI</option>
            <option value="Pn. Hanayanti">Pn. HANAYANTI BINTI HAFIT</option>
            <option value="Dr. Noryusliza">Dr. NORYUSLIZA BINTI ABDULLAH</option>
            <option value="Dr. Mubarak">Dr. MUBARAK SAIF MOHSEN AL-ABSI</option>
            <option value="Dr. Hazalila">Dr. HAZALILA BINTI KAMALUDIN</option>
            <option value="Dr. Norfaradilla">Dr. NORFARADILLA BINTI WAHID</option>
            <option value="PM Dr. Shahreen">PM Dr. SHAHREEN BINTI KASIM</option>
            <option value="Dr. Zuraidin">Dr. NOOR ZURAIDIN BIN MOHD SAFAR</option>
        </select>

        <label for="courseRoom">Course Room:</label>
        <select id="courseRoom" name="courseRoom" required>
            <option value="Aruba">ARUBA ARAS 2</option>
            <option value="Auditorium">AUDITORIUM DEWAN KULIAH</option>
            <option value="Bt1">BT1 </option>
            <option value="Bt2">BT2 </option>
            <option value="Bt3">BT3 </option>
            <option value="Bt4">BT4 </option>
            <option value="Cisco">CISCO ARAS 2</option>
            <option value="Bs1">BS1 DEWAN KULIAH</option>
            <option value="Isys">ISYS ARAS 1</option>
            <option value="Mfd">MFD ARAS 2</option>
            <option value="Mga">MGA ARAS 0</option>
            <option value="Mkk">MKK ARAS 2</option>
            <option value="Mkp">MKP ARAS 1</option>
            <option value="Mm">MM ARAS 0</option>
            <option value="Mp">MP ARAS 1</option>
            <option value="Mpi">MPI ARAS 3</option>
            <option value="Mpper">MPPER ARAS 1</option>
            <option value="Mppin">MPPIN ARAS 0</option>
            <option value="Mresearch">MRESEARCH ARAS 3</option>
            <option value="Mrm">MRM ARAS 0</option>
            <option value="Ms">MS ARAS 0</option>
            <option value="Msd">MSD ARAS 0</option>
            <option value="Msk0">MSK ARAS 0</option>
            <option value="Msk3">MSK ARAS 3</option>
            <option value="Mtw0">MTW ARAS 0</option>
            <option value="Mtw3">MTW ARAS 3</option>
            <option value="Sava">SAVA ARAS 0</option>
            <!-- Add more room options as needed -->
        </select>

        <button type="submit">Save Course Slot</button>
    </form>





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
