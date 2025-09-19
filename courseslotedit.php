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

    // Check if course ID is provided in the URL
    if (isset($_GET['id'])) {
        $course_slot_Id = $_GET['id'];

        // Assuming you have a valid database connection
        $host = "localhost";
        $username = "root";
        $password = "";
        $database = "psm2";

        $conn = mysqli_connect($host, $username, $password, $database);

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Fetch course information based on the provided ID
        $courseQuery = "SELECT * FROM courseslot WHERE course_slot_id = $course_slot_Id";

        // Check if the query is successful
        $courseResult = mysqli_query($conn, $courseQuery);

        if ($courseResult) {
            // Check if data is available
            if (mysqli_num_rows($courseResult) > 0) {
                $courseRow = mysqli_fetch_assoc($courseResult);
    ?>
    <!DOCTYPE html>
<html>
<head>
    <title>Admin -Edit course Slot</title>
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


    <div class="header">
        <h2>Admin - Edit Course Slot</h2>
    </div>
<!-- Form for editing course slot -->
<div class="content update">
    <h2>Edit Course Slot #<?php echo $course_slot_Id; ?></h2>
    <a href="courseread.php" class="create-users">Back to course list</a>

    <form action="process_edit_course_slot.php" method="post">
    <input type="hidden" name="course_slot_id" value="<?php echo $course_slot_Id; ?>">
    
    <table>
    <tr>
        <td><label for="courseDay">Course Day:</label></td>
        <td> <select id="courseDay" name="courseDay" required>
            <option value="Monday" <?php if ($courseRow['course_day'] == 'Monday') echo 'selected'; ?>>Monday</option>
            <option value="Tuesday" <?php if ($courseRow['course_day'] == 'Tuesday') echo 'selected'; ?>>Tuesday</option>
            <option value="Wednesday" <?php if ($courseRow['course_day'] == 'Wednesday') echo 'selected'; ?>>Wednesday</option>
            <option value="Thursday" <?php if ($courseRow['course_day'] == 'Thursday') echo 'selected'; ?>>Thursday</option>
            <option value="Friday" <?php if ($courseRow['course_day'] == 'Friday') echo 'selected'; ?>>Friday</option>
        </select></td>
    </tr>
    <tr>
        <td><label for="courseTimeslot">Course Timeslot:</label></td>
        <td><input type="time" id="courseTimeslot" name="courseTimeslot" min="08:00" max="22:00" value="<?php echo $courseRow['course_timeslot']; ?>" required></td>
    </tr>
    <tr>
        <td><label for="courseDuration">Course Duration (hours):</label></td>
        <td><select id="courseDuration" name="courseDuration" required>
            <option value="1" <?php if ($courseRow['course_duration'] == '1') echo 'selected'; ?>>1 hour</option>
            <option value="2" <?php if ($courseRow['course_duration'] == '2') echo 'selected'; ?>>2 hours</option>
            <option value="3" <?php if ($courseRow['course_duration'] == '3') echo 'selected'; ?>>3 hours</option>
            <option value="4" <?php if ($courseRow['course_duration'] == '4') echo 'selected'; ?>>4 hours</option>
            <option value="5" <?php if ($courseRow['course_duration'] == '5') echo 'selected'; ?>>5 hours</option>
            <option value="6" <?php if ($courseRow['course_duration'] == '6') echo 'selected'; ?>>6 hours</option>
        </select></td>
    </tr>
    <tr>
        <td><label for="courseLecturer">Course Lecturer:</label></td>
        <!-- Assuming you have a list of available lecturers -->
        <td><select id="courseLecturer" name="courseLecturer" required>
            <option value="Prof. Dr. Hairulnizam" <?php if ($courseRow['course_lecturer'] == 'Prof. Dr. Hairulnizam') echo 'selected'; ?>>Prof Dr. HAIRULNIZAM BIN MAHDIN</option>
            <option value="Dr. Rosmamalmi" <?php if ($courseRow['course_lecturer'] == 'Dr. Rosmamalmi') echo 'selected'; ?>>Dr. ROSMAMALMI BINTI MAT NAWI</option>
            <option value="Dr. Nayef" <?php if ($courseRow['course_lecturer'] == 'Dr. Nayef') echo 'selected'; ?>>Dr. NAYEF ABDULWAHAB MOHAMMED </option>
            <option value="Pn. Rozanawati" <?php if ($courseRow['course_lecturer'] == 'Pn. Rozanawati') echo 'selected'; ?>>Pn. ROZANAWATI BINTI DARMAN</option>
            <option value="Dr. Suhaimi" <?php if ($courseRow['course_lecturer'] == 'Dr. Suhaimi') echo 'selected'; ?>>Dr. SUHAIMI BIN ABD ISHAK</option>
            <option value="Dr. Nurul Aswa" <?php if ($courseRow['course_lecturer'] == 'Dr. Nurul Aswa') echo 'selected'; ?>>Dr. NURUL ASWA BINTI OMAR</option>
            <option value="Dr. Firkhan" <?php if ($courseRow['course_lecturer'] == 'Dr. Firkhan') echo 'selected'; ?>>Dr. FIRKHAN ALI BIN HAMID ALI</option>
            <option value="Pn. Hanayanti" <?php if ($courseRow['course_lecturer'] == 'Pn. Hanayanti') echo 'selected'; ?>>Pn. HANAYANTI BINTI HAFIT</option>
            <option value="Dr. Noryusliza" <?php if ($courseRow['course_lecturer'] == 'Dr. Noryusliza') echo 'selected'; ?>>Dr. NORYUSLIZA BINTI ABDULLAH</option>
            <option value="Dr. Mubarak" <?php if ($courseRow['course_lecturer'] == 'Dr. Mubarak') echo 'selected'; ?>>Dr. MUBARAK SAIF MOHSEN AL-ABSI</option>
            <option value="Dr. Hazalila" <?php if ($courseRow['course_lecturer'] == 'Dr. Hazalila') echo 'selected'; ?>>Dr. HAZALILA BINTI KAMALUDIN</option>
            <option value="Dr. Norfaradilla" <?php if ($courseRow['course_lecturer'] == 'Dr. Norfaradilla') echo 'selected'; ?>>Dr. NORFARADILLA BINTI WAHID</option>
            <option value="PM Dr. Shahreen" <?php if ($courseRow['course_lecturer'] == 'PM Dr. Shahreen') echo 'selected'; ?>>PM Dr. SHAHREEN BINTI KASIM</option>
            <option value="Dr. Zuraidin" <?php if ($courseRow['course_lecturer'] == 'Dr. Zuraidin') echo 'selected'; ?>>Dr. NOOR ZURAIDIN BIN MOHD SAFAR</option>
            <!-- Add more lecturer options as needed -->
        </select></td>
    </tr>
    <tr>
        <td><label for="courseRoom">Course Room:</label></td>
        <!-- Assuming you have a list of available rooms -->
        <td><select id="courseRoom" name="courseRoom" required>
            <option value="Aruba" <?php if ($courseRow['course_room'] == 'Aruba') echo 'selected'; ?>>ARUBA ARAS 2</option>
            <option value="Auditorium" <?php if ($courseRow['course_room'] == 'Auditorium') echo 'selected'; ?>>AUDITORIUM DEWAN KULIAH</option>
            <option value="Bt1" <?php if ($courseRow['course_room'] == 'Bt1') echo 'selected'; ?>>BT1 </option>
            <option value="Bt2" <?php if ($courseRow['course_room'] == 'Bt2') echo 'selected'; ?>>BT2 </option>
            <option value="Bt3" <?php if ($courseRow['course_room'] == 'Bt3') echo 'selected'; ?>>BT3 </option>
            <option value="Bt4" <?php if ($courseRow['course_room'] == 'Bt4') echo 'selected'; ?>>BT4 </option>
            <option value="Cisco" <?php if ($courseRow['course_room'] == 'Cisco') echo 'selected'; ?>>CISCO ARAS 2</option>
            <option value="Bs1" <?php if ($courseRow['course_room'] == 'Bs1') echo 'selected'; ?>>BS1 DEWAN KULIAH</option>
            <option value="Isys" <?php if ($courseRow['course_room'] == 'Isys') echo 'selected'; ?>>ISYS ARAS 1</option>
            <option value="Mfd" <?php if ($courseRow['course_room'] == 'Mfd') echo 'selected'; ?>>MFD ARAS 2</option>
            <option value="Mga" <?php if ($courseRow['course_room'] == 'Mga') echo 'selected'; ?>>MGA ARAS 0</option>
            <option value="Mkk" <?php if ($courseRow['course_room'] == 'Mkk') echo 'selected'; ?>>MKK ARAS 2</option>
            <option value="Mkp" <?php if ($courseRow['course_room'] == 'Mkp') echo 'selected'; ?>>MKP ARAS 1</option>
            <option value="Mm" <?php if ($courseRow['course_room'] == 'Mm') echo 'selected'; ?>>MM ARAS 0</option>
            <option value="Mp" <?php if ($courseRow['course_room'] == 'Mp') echo 'selected'; ?>>MP ARAS 1</option>
            <option value="Mpi" <?php if ($courseRow['course_room'] == 'Mpi') echo 'selected'; ?>>MPI ARAS 3</option>
            <option value="Mpper" <?php if ($courseRow['course_room'] == 'Mpper') echo 'selected'; ?>>MPPER ARAS 1</option>
            <option value="Mppin" <?php if ($courseRow['course_room'] == 'Mppin') echo 'selected'; ?>>MPPIN ARAS 0</option>
            <option value="Mresearch" <?php if ($courseRow['course_room'] == 'Mresearch') echo 'selected'; ?>>MRESEARCH ARAS 3</option>
            <option value="Mrm" <?php if ($courseRow['course_room'] == 'Mrm') echo 'selected'; ?>>MRM ARAS 0</option>
            <option value="Ms" <?php if ($courseRow['course_room'] == 'Ms') echo 'selected'; ?>>MS ARAS 0</option>
            <option value="Msd" <?php if ($courseRow['course_room'] == 'Msd') echo 'selected'; ?>>MSD ARAS 0</option>
            <option value="Msk0" <?php if ($courseRow['course_room'] == 'Msk0') echo 'selected'; ?>>MSK ARAS 0</option>
            <option value="Msk3" <?php if ($courseRow['course_room'] == 'Msk3') echo 'selected'; ?>>MSK ARAS 3</option>
            <option value="Mtw0" <?php if ($courseRow['course_room'] == 'Mtw0') echo 'selected'; ?>>MTW ARAS 0</option>
            <option value="Mtw3" <?php if ($courseRow['course_room'] == 'Mtw3') echo 'selected'; ?>>MTW ARAS 3</option>
            <option value="Sava" <?php if ($courseRow['course_room'] == 'Sava') echo 'selected'; ?>>SAVA ARAS 0</option>
            <!-- Add more room options as needed -->
        </select></td>
    </tr>
    <tr>
        <td></td>
        <td><button type="submit">Save Changes</button></td>
    </tr>
    </table>
    </form>
</div>
    <?php
            } else {
                echo "Error: No data found for the provided course ID.";
            }
        } else {
            echo "Error: Query failed - " . mysqli_error($conn);
        }

        // Close the database connection
        mysqli_close($conn);
    } else {
        echo "Error: Course ID not provided.";
    }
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