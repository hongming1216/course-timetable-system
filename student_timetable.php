<?php
include('functions.php');
if (!isLoggedIn()) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
}

// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "psm2";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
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
        <h2>Student Timetable</h2>
    </div>
    <div class="content read">
        <div class="content update">
            <h2>Generating Timetable</h2>

    <!-- Form to select courses -->
    <form action="student_timetable.php" method="post" id="timetableForm">
        <input type="hidden" name="user_id" value="<?php echo $_SESSION['user']['user_id']; ?>">
        <table id="courseTable">
            <tr>
                <td>
                    <label for="selectCourse">Select Course:</label>
                    <select name="course_id[]" onchange="populateSections(this)" required>
                        <?php
                        echo "<option selected disabled>Choose Course...</option>";

                        $courseQuery = "SELECT * FROM course";
                        $courseResult = mysqli_query($conn, $courseQuery);

                        while ($courseRow = mysqli_fetch_assoc($courseResult)) {
                            echo "<option value='{$courseRow['course_id']}'>{$courseRow['course_name']}</option>";
                        }
                        ?>
                    </select>
                </td>
                <td>
                    <label for="selectSection">Section:</label>
                    <select name="section[]" required>
                        <!-- Sections will be populated dynamically -->
                    </select>
                </td>
            </tr>
        </table>
        <br>
        <button type="button" onclick="addCourse()">Add More Course</button><br><br>
        &emsp;&emsp;&emsp;
        <button type="submit" name="generate_timetable">Generate Timetable</button>
        <br><br>
    </form>

    <?php
    // Close the database connection
    mysqli_close($conn);
    ?>
<div id="printableTimetable" class="timetable">
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['generate_timetable'])) {
    if (isset($_POST["course_id"]) && is_array($_POST["course_id"])) {
        $selectedCourses = $_POST["course_id"];
        $selectedSections = $_POST["section"];
        $user_id = $_POST["user_id"];

        echo "<h3>Selected Courses and Sections:</h3>";
        echo "<ul>";
        foreach ($selectedCourses as $key => $selectedCourse_id) {
            $selectedSection = $selectedSections[$key];
            echo "<li>Course ID: $selectedCourse_id, Section: $selectedSection</li>";
        }
        echo "</ul>";

        $conn = mysqli_connect($host, $username, $password, $database);

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $timetable = array();
        $daysOfWeek = array("Monday", "Tuesday", "Wednesday", "Thursday", "Friday");

        foreach ($daysOfWeek as $day) {
            $timetable[$day] = array_fill(8, 15, null);
        }

        foreach ($selectedCourses as $key => $selectedCourse_id) {
            $selectedSection = $selectedSections[$key];
            $courseSlotsQuery = "SELECT * FROM courseslot cs
                                JOIN course c ON cs.course_id = c.course_id
                                WHERE cs.course_id = '$selectedCourse_id'
                                AND cs.course_section = '$selectedSection'";
            $courseSlotsResult = mysqli_query($conn, $courseSlotsQuery);

            while ($slotRow = mysqli_fetch_assoc($courseSlotsResult)) {
                $courseDay = $slotRow['course_day'];
                $courseStartHour = $slotRow['course_timeslot'];
                $courseSlotId = $slotRow['course_slot_id'];
                $courseName = $slotRow['course_name'];
                $courseSection = $slotRow['course_section'];
                $courseDuration = $slotRow['course_duration'];

                $conflict = false;
                for ($i = 0; $i < $courseDuration; $i++) {
                    $courseTimeslot = $courseStartHour + $i;
                    if ($timetable[$courseDay][$courseTimeslot] !== null) {
                        $conflict = true;
                        break;
                    }
                }

                if ($conflict) {
                    echo "<script>alert('Timetable conflict detected for course $courseName in section $courseSection on $courseDay at $courseStartHour:00.');</script>";
                } else {
                    for ($i = 0; $i < $courseDuration; $i++) {
                        $courseTimeslot = $courseStartHour + $i;
                        $timetable[$courseDay][$courseTimeslot] = array(
                            'course_slot_id' => $courseSlotId,
                            'course_name' => $courseName,
                            'course_section' => $courseSection,
                            'course_duration' => $courseDuration
                        );
                    }
                }
            }
        }

        echo "<table border='1'>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>Day/Time</th>";
        for ($hour = 8; $hour <= 22; $hour++) {
            echo "<th>{$hour}:00</th>";
        }
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";

        foreach ($timetable as $day => $hours) {
            echo "<tr>";
            echo "<td>{$day}</td>";

            for ($hour = 8; $hour <= 22; $hour++) {
                if (isset($timetable[$day][$hour]) && $timetable[$day][$hour] !== null) {
                    $courseName = $timetable[$day][$hour]['course_name'];
                    $courseSection = $timetable[$day][$hour]['course_section'];
                    $courseDuration = $timetable[$day][$hour]['course_duration'];

                    echo "<td colspan='{$courseDuration}'>";
                    echo "<b>$courseName</b><br>Section: $courseSection<br>";
                    echo "</td>";

                    $hour += $courseDuration - 1;
                } else {
                    echo "<td>&nbsp;</td>";
                }
            }

            echo "</tr>";
        }

        echo "</tbody>";
        echo "</table>";
        ?>
        <!-- Save Timetable Button -->
        <form action="save_timetable.php" method="post">
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
            <input type="hidden" name="timetable_data" value="<?php echo htmlspecialchars(json_encode($timetable)); ?>">
            <button type="submit" name="save_timetable">Save Timetable</button>
        </form>
        <?php

        mysqli_close($conn);
    } else {
        echo "Error: Course not selected.";
    }
}
?>
    <div class="timetable_button" style="<?php echo ($_SERVER["REQUEST_METHOD"] == "POST") ? 'display:block;' : 'display:none;'; ?>">
        <button onclick="printTimetable()">Print</button>
        <br><br><br><br>
    </div>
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
    
    function toggleInfo() {
        var infoDiv = document.getElementById('login_info');
        infoDiv.style.display = infoDiv.style.display === 'block' ? 'none' : 'block';
    }

    function populateSections(selectElement) {
        var course_id = selectElement.value;
        var sectionDropdown = selectElement.closest('tr').querySelector('select[name="section[]"]');

        sectionDropdown.innerHTML = "";

        var xhr = new XMLHttpRequest();
        xhr.open("GET", "get_section.php?course_id=" + course_id, true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                sectionDropdown.innerHTML = xhr.responseText;
            } else if (xhr.readyState == 4 && xhr.status != 200) {
                console.log("Error fetching sections. Status: " + xhr.status);
            }
        };
        xhr.send();
    }

    function addCourse() {
        var table = document.getElementById("courseTable");
        var newRow = table.insertRow();
        var cell1 = newRow.insertCell(0);
        var cell2 = newRow.insertCell(1);

        var xhr = new XMLHttpRequest();
        xhr.open("GET", "course_options.php", true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var courseSelectHTML = xhr.responseText;

                cell1.innerHTML = '<label for="selectCourse">Select Course: </label>' +
                    '<select name="course_id[]" onchange="populateSections(this)" required>' +
                    "<option selected disabled>Choose Course...</option>" + courseSelectHTML + '</select>';
                cell2.innerHTML = '<label for="selectSection">Section: </label>' +
                    '<select name="section[]" required></select>';

                addRemoveButton(newRow);
            } else if (xhr.readyState == 4 && xhr.status != 200) {
                console.log("Error fetching course options. Status: " + xhr.status);
            }
        };
        xhr.send();
    }

    function addRemoveButton(row) {
        var removeButton = document.createElement("span");
        removeButton.innerHTML = " &#x274C;";
        removeButton.className = "remove-button";
        removeButton.onclick = function() {
            row.remove();
        };
        row.appendChild(removeButton);
    }

    addRemoveButton(document.getElementById("courseTable").rows[0]);

    function printTimetable() {
     var printContents = document.getElementById("printableTimetable").innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
    }
</script>
</body>
</html>
