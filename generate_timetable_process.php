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
                    $courseDuration = $slotRow['course_duration'];
                    $courseTimeslot = $slotRow['course_timeslot'];

                    $timetable[$day][$courseTimeslot] = array(
                        'course_name' => $courseName,
                        'course_section' => $courseSection,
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
                    echo "{$timetable[$day][$hour]['course_name']}<br>{$timetable[$day][$hour]['course_section']}<br>";
                            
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
    }
} else {
    echo "Invalid request method.";
}
?>
