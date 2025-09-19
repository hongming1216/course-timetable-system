<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the course_id is set and is an array
    if (isset($_POST["course_id"]) && is_array($_POST["course_id"])) {
        // Assuming you're processing all selected courses
        $selectedCourses = $_POST["course_id"];
        $selectedSections = $_POST["section"];

        // Display the selected courses and sections
        echo "<h3>Selected Courses and Sections:</h3>";
        echo "<ul>";
        foreach ($selectedCourses as $key => $selectedCourse_id) {
            $selectedSection = $selectedSections[$key];
            echo "<li>Course ID: $selectedCourse_id, Section: $selectedSection</li>";
        }
        echo "</ul>";

        // Assuming you have a valid database connection
        $host = "localhost";
        $username = "root";
        $password = "";
        $database = "psm2";

        $conn = mysqli_connect($host, $username, $password, $database);

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Create an associative array to store timetable data
        $timetable = array();

        // Define days of the week
        $daysOfWeek = array("Monday", "Tuesday", "Wednesday", "Thursday", "Friday");

        // Initialize the timetable array
        foreach ($daysOfWeek as $day) {
            $timetable[$day] = array_fill(8, 15, null); // Fill timeslots from 8 to 22 with null
        }

        // Fetch course slots for the selected courses
        foreach ($selectedCourses as $key => $selectedCourse_id) {
            $selectedSection = $selectedSections[$key];
            $courseSlotsQuery = "SELECT * FROM courseslot cs
                                JOIN course c ON cs.course_id = c.course_id
                                WHERE cs.course_id = '$selectedCourse_id'
                                AND cs.course_section = '$selectedSection'";
            $courseSlotsResult = mysqli_query($conn, $courseSlotsQuery);

            while ($slotRow = mysqli_fetch_assoc($courseSlotsResult)) {
                $courseDay = $slotRow['course_day'];
                $courseStartHour = $slotRow['course_timeslot']; // Get the starting hour
                $courseName = $slotRow['course_name'];
                $courseSection = $slotRow['course_section'];
                $courseDuration = $slotRow['course_duration'];

                // Check if the timeslot is already occupied
                $conflict = false;
                for ($i = 0; $i < $courseDuration; $i++) {
                    $courseTimeslot = $courseStartHour + $i;
                    if ($timetable[$courseDay][$courseTimeslot] !== null) {
                        $conflict = true;
                        break;
                    }
                }

                // If there's a conflict, display an error message
                if ($conflict) {
                    echo "<script>alert('Timetable conflict detected for course $courseName 
                    in section $courseSection on $courseDay at $courseStartHour:00.');</script>";
                } else {
                    // If no conflict, add the course to the timetable
                    for ($i = 0; $i < $courseDuration; $i++) {
                        $courseTimeslot = $courseStartHour + $i;
                        $timetable[$courseDay][$courseTimeslot] = array(
                            'course_name' => $courseName,
                            'course_section' => $courseSection,
                            'course_duration' => $courseDuration
                        );
                    }
                }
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
            echo "<th>{$hour}:00</th>";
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
                // Check if there is a course scheduled for this timeslot
                if (isset($timetable[$day][$hour]) && $timetable[$day][$hour] !== null) {
                    // Get course information
                    $courseName = $timetable[$day][$hour]['course_name'];
                    $courseSection = $timetable[$day][$hour]['course_section'];
                    $courseDuration = $timetable[$day][$hour]['course_duration'];

                    // Display course information
                    echo "<td colspan='{$courseDuration}'>";
                    echo "<b>$courseName</b><br>Section: $courseSection<br>";
                    echo "</td>";

                    // Skip cells covered by colspan
                    $hour += $courseDuration - 1;
                } else {
                    // If no information is available, display an empty slot
                    echo "<td>&nbsp;</td>"; // Non-breaking space to maintain cell height
                }
            }

            echo "</tr>";
        }

        echo "</tbody>";
        echo "</table>";
    } else {
        echo "Error: Course not selected.";
    }
} else {
    echo "Invalid request method.";
}
?>
