<?php
include('functions.php');

if (!isLoggedIn()) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}

$conn = mysqli_connect('localhost', 'root', '', 'psm2');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$userId = $_SESSION['user']['user_id'];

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

function deleteAllTimetableEntries($conn, $userId) {
    $sql = "DELETE FROM student_timetable WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userId);
    return $stmt->execute();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_all'])) {
    if (deleteAllTimetableEntries($conn, $userId)) {
        $_SESSION['success'] = "All timetable entries successfully deleted!";
    } else {
        $_SESSION['error'] = "Failed to delete timetable entries.";
    }
    header('location: history_timetable.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Timetable</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .remove-button {
            cursor: pointer;
            color: red;
        }
        .timetable-container {
            display: none;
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
        <a href="index.php">Dashboard</a>
        <a href="generate_timetable.php">Timetable Checking</a>
        <a href="#">Timetable Generating</a>
        <a href="#">History Timetable</a>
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
        <h2>User Timetable</h2>
    </div>
    <div class="content read">
        <div class="content update">
            <h2>Student Timetable</h2>
            <!--<button onclick="toggleTimetable()">Toggle Timetable</button>-->
            <div id="timetable-container" >
                <?php
                $timetableData = getStudentTimetable($conn, $userId);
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
                ?>
                <form method="POST" onsubmit="return confirmDeleteAll();">
                    <input type="submit" name="delete_all" value="Delete" class="remove-button">
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleTimetable() {
            var timetableContainer = document.getElementById("timetable-container");
            if (timetableContainer.style.display === "none") {
                timetableContainer.style.display = "block";
            } else {
                timetableContainer.style.display = "none";
            }
        }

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

        function confirmDeleteAll() {
            return confirm("Are you sure you want to delete the timetable?");
        }
    </script>
</body>
</html>
