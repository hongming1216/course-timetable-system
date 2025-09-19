<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (
        isset($_POST["courseId"]) &&
        isset($_POST["courseSection"]) &&
        isset($_POST["courseType"]) &&
        isset($_POST["courseDay"]) &&
        isset($_POST["courseTimeslot"]) &&
        isset($_POST["courseDuration"]) &&
        isset($_POST["courseLecturer"]) &&
        isset($_POST["courseRoom"])
    ) {
        $courseId = $_POST["courseId"];
        $courseSection = $_POST["courseSection"];
        $courseType = $_POST["courseType"];
        $courseDay = $_POST["courseDay"];
        $courseTimeslot = $_POST["courseTimeslot"];
        $courseDuration = $_POST["courseDuration"];
        $courseLecturer = $_POST["courseLecturer"];
        $courseRoom = $_POST["courseRoom"];

        $conn = mysqli_connect("localhost", "root", "", "psm2");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $insertQuery = "INSERT INTO courseslot (course_id, course_section, course_type, course_day, course_timeslot, course_duration, course_lecturer, course_room) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insertQuery);

        if (!$stmt) {
            die("Prepare failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "sssssiss", $courseId, $courseSection, $courseType, $courseDay, $courseTimeslot, $courseDuration, $courseLecturer, $courseRoom);

        if (!mysqli_stmt_execute($stmt)) {
            die("Error inserting course slot: " . mysqli_stmt_error($stmt));
        }

        echo "Course slot created successfully";

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    } else {
        echo "Invalid parameters.";
    }
} else {
    echo "Invalid request method.";
}
?>
