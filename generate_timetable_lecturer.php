<?php
    include('functions.php');
    if (!isLoggedIn()) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    }
    // Assuming you have a valid database connection
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "psm2";

    $conn = mysqli_connect($host, $username, $password, $database);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Fetch course list from the database for the dropdown
    $courseQuery = "SELECT * FROM course";
    $courseResult = mysqli_query($conn, $courseQuery);
?>
<!-- generate_timetable.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student -Checking Timetable</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <!-- Navigation Bar -->
     <div class="navbar">
        <a href="javascript:void(0)" class="openbtn" onclick="openNav()">&#9776; Menu</a>
        <a href="#" class="profile_info" style="float:right" onclick="toggleInfo()"><img src="picture/user.png"></a>
        <a href="#" style="float:right">Reminder</a>
        <a href="#" style="float:right">Notification</a>
        <a href="#" style="float:right">Account</a>
    </div>
    <!-- Side Navigation -->
    <div id="mySidenav" class="sidenav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a> 
        <a href="lec_home.php">Dashboard</a>
        <a href="generate_timetable_lecturer.php">Timetable Checking</a>
        <a href="student_timetable_check.php">Student Timetable Checking</a>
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
        <h2>Checking Timetable</h2>
    </div>
    <div class="content read">
        <div class="content update">
            <h2>Checking Timetable</h2>
    <!-- Dropdown to select a course -->
    <form action="generate_timetable_lecturer.php" method="post">
        <label for="selectCourse">Select Course:</label>
        <select id="selectCourse" name="courseId" required>
            <?php
            while ($courseRow = mysqli_fetch_assoc($courseResult)) {
                echo "<option value='{$courseRow['course_id']}'>{$courseRow['course_name']}</option>";
            }
            ?>
        </select>
        <button type="submit">Check Timetable</button>
    </form>
    <?php
    // Close the database connection
    mysqli_close($conn);
    ?>
    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the courseId is set
    if (isset($_POST["courseId"])) {
        $selectedCourseId = $_POST["courseId"];

        // Assuming you have a valid database connection
        $host = "localhost";
        $username = "root";
        $password = "";
        $database = "psm2"; 

        $conn = mysqli_connect($host, $username, $password, $database);

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $courseSlotsQuery = "SELECT * FROM courseslot cs
                            JOIN course c ON cs.course_id = c.course_id
                            WHERE cs.course_id = '$selectedCourseId'";
        $courseSlotsResult = mysqli_query($conn, $courseSlotsQuery);

        // Create an associative array to store timetable data
        $timetable = array();

        // Define days of the week
        $daysOfWeek = array("Monday", "Tuesday", "Wednesday", "Thursday", "Friday");

        // Loop through days
        foreach ($daysOfWeek as $day) {
            // Initialize an array for each day
            $timetable[$day] = array();

                // Fetch and store course information for the current time slot and day
                $slotQuery = "SELECT * FROM courseslot cs
                              JOIN course c ON cs.course_id = c.course_id
                              WHERE cs.course_id = '$selectedCourseId'
                              AND cs.course_day = '$day'";
                $slotResult = mysqli_query($conn, $slotQuery);

                while ($slotRow = mysqli_fetch_assoc($slotResult)) {
                    // Store course_id and course_section in the timetable array
                    $courseName = $slotRow['course_name'];
                    $courseSection = $slotRow['course_section'];
                    $courseType = $slotRow['course_type'];
                    $courseDuration = $slotRow['course_duration'];
                    $courseTimeslot = $slotRow['course_timeslot'];

                    $timetable[$day][$courseTimeslot] = array(
                        'course_name' => $courseName,
                        'course_section' => $courseSection,
                        'course_type' => $courseType,
                        'course_duration' => $courseDuration
                    );
                }
            
        }

        // Close the database connection
        mysqli_close($conn);

        // Display the timetable table
        echo "<table border='1'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>Day/Time</th>";

        // Display time slots in the header row
        for ($hour = 8; $hour <= 22; $hour++) {
            echo "<th>{$hour}:00 - " . ($hour + 1) . ":00</th>";
        }

        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";

        // Loop through days to display the timetable
        foreach ($timetable as $day => $hours) {
            echo "<tr>";
            echo "<td>{$day}</td>";

            // Loop through time slots to display course information
            for ($hour = 8; $hour <= 22; $hour++) {
                if (isset($timetable[$day][$hour])) {
                    $colspan = $timetable[$day][$hour]['course_duration'];
                    echo "<td colspan='{$colspan}'>"; // Set colspan based on the course duration

                    // Display course information within the cell                        
                    echo "{$timetable[$day][$hour]['course_name']}<br>
                        Sec{$timetable[$day][$hour]['course_section']}<br>
                        {$timetable[$day][$hour]['course_type']}<br>";
                            
                    echo "</td>";

                    // Skip cells covered by colspan
                    $hour += $colspan - 1;
                } else {
                    // If no information is available, display an empty slot
                    echo "<td></td>";
                }
            }

            echo "</tr>";
        }

        echo "</tbody>";
        echo "</table>";
    } else {
        echo "Error: Course not selected.";
    }echo"<br><br><br><br><br>";
} else {
    echo "";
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
