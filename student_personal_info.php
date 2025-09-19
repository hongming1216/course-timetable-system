<?php
include('functions.php');

// Redirect if user is not logged in
if (!isLoggedIn()) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}

// Fetch user data from session
$logged_in_user_id = $_SESSION['user']['user_id'];
$user_type = $_SESSION['user']['user_type'];

// Get the user ID from the URL if provided
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : $logged_in_user_id;


// Connect to the database
$db = new mysqli('localhost', 'root', '', 'psm2');
if ($db->connect_errno) {
    echo "Failed to connect to MySQL: " . $db->connect_error;
    exit();
}

// Fetch user details from the database
$query = "SELECT * FROM user WHERE user_id = '$user_id'";
$result = $db->query($query);
$user = $result->fetch_assoc();

// Function to get student timetable
function getStudentTimetable($conn, $userId) {
    $sql = "SELECT 
                st.course_slot_id,
                c.course_name, 
                cs.course_section, 
                cs.course_day, 
                cs.course_timeslot, 
                cs.course_duration
            FROM 
                student_timetable st
            JOIN 
                courseslot cs ON st.course_slot_id = cs.course_slot_id
            JOIN 
                course c ON cs.course_id = c.course_id
            WHERE 
                st.user_id = ?";
                
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Personal Info</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        .remove-button {
            cursor: pointer;
            color: red;
        }
    </style>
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
        <a href="generate_timetable.php">Timetable Checking</a>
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
        <h2>Edit Account</h2>
    </div>
    <?php include('message.php'); ?>

    <div class="container">
        <div class="content update">
            <!-- Personal Detail Form -->
            <h3>Personal Detail</h3>
            <form>
                <label for="picture">Picture:</label>
                <?php if (!empty($user['picture'])): ?>
                    <img src="data:image/jpeg;base64,<?php echo base64_encode($user['picture']); ?>" alt="User Picture" width="100" height="100">
                <?php else: ?>
                    <img src="picture/user.png" alt="Default Picture" width="100" height="100">
                <?php endif; ?>
                <input type="file" name="picture" id="picture" accept="image/*" readonly disabled>
                <br>
                <label for="user_id">User ID:</label>
                <input type="text" name="user_id" id="user_id" value="<?php echo $user['user_id']; ?>" readonly disabled>
                <br>
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" value="<?php echo $user['name']; ?>" readonly disabled>
                <br>
                <label for="phone_no">Phone No:</label>
                <input type="text" name="phone_no" id="phone_no" value="<?php echo $user['phone_no']; ?>"disabled>
                <br>
                <label for="personal_email">Personal Email:</label>
                <input type="email" name="personal_email" id="personal_email" value="<?php echo $user['personal_email']; ?>"disabled>
                <br>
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
    
    <div class="content update">
        <h2>Student Timetable</h2>
        <div id="timetable-container">
            <?php
            $timetableData = getStudentTimetable($db, $user_id);
            if ($timetableData) {
                $timetable = [];

                foreach ($timetableData as $row) {
                    $courseDay = $row['course_day'];
                    $courseStartHour = $row['course_timeslot'];
                    $courseName = $row['course_name'];
                    $courseSection = $row['course_section'];
                    $courseDuration = $row['course_duration'];
                    $courseSlotId = $row['course_slot_id'];

                    for ($i = 0; $i < $courseDuration; $i++) {
                        $courseTimeslot = $courseStartHour + $i;
                        $timetable[$courseDay][$courseTimeslot] = [
                            'course_name' => $courseName,
                            'course_section' => $courseSection,
                            'course_duration' => $courseDuration,
                            'course_slot_id' => $courseSlotId
                        ];
                    }
                }

                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                $timeslots = range(8, 22);

                echo "<table border='1'>";
                echo "<thead>";
                echo "<tr>";
                echo "<th>Day/Time</th>";
                foreach ($timeslots as $hour) {
                    echo "<th>{$hour}:00</th>";
                }
                echo "</tr>";
                echo "</thead>";
                echo "<tbody>";

                foreach ($days as $day) {
                    echo "<tr>";
                    echo "<td>{$day}</td>";

                    for ($hour = 8; $hour <= 22; $hour++) {
                        if (isset($timetable[$day][$hour])) {
                            $courseName = $timetable[$day][$hour]['course_name'];
                            $courseSection = $timetable[$day][$hour]['course_section'];
                            $courseDuration = $timetable[$day][$hour]['course_duration'];
                            $courseSlotId = $timetable[$day][$hour]['course_slot_id'];

                            echo "<td colspan='{$courseDuration}'>";
                            echo "<b>$courseName</b><br>Section: $courseSection<br>";
                            echo "</td>";

                            $hour += $courseDuration - 1; // Skip cells covered by colspan
                        } else {
                            echo "<td>&nbsp;</td>"; // Non-breaking space to maintain cell height
                        }
                    }

                    echo "</tr>";
                }

                echo "</tbody>";
                echo "</table>";
            } else {
                echo "<p>No timetable data found.</p>";
            }
            ?><br><br><br><br>
        </div>
    </div>

    <script>
        function openNav() {
            document.getElementById("mySidenav").style.width = "250px";
        }

        function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
        }

        function toggleInfo() {
            var loginInfo = document.getElementById("login_info");
            if (loginInfo.style.display === "none") {
                loginInfo.style.display = "block";
            } else {
                loginInfo.style.display = "none";
            }
        }
    </script>
</body>
</html>
