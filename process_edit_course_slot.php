<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (
        isset($_POST["course_slot_id"]) &&
        isset($_POST["courseDay"]) &&
        isset($_POST["courseTimeslot"]) &&
        isset($_POST["courseDuration"]) &&
        isset($_POST["courseLecturer"]) &&
        isset($_POST["courseRoom"])
    ) {
        $courseSlotId = $_POST["course_slot_id"];
        $courseDay = $_POST["courseDay"];
        $courseTimeslot = $_POST["courseTimeslot"];
        $courseDuration = $_POST["courseDuration"];
        $courseLecturer = $_POST["courseLecturer"];
        $courseRoom = $_POST["courseRoom"];

        $conn = mysqli_connect("localhost", "root", "", "psm2");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $updateQuery = "UPDATE courseslot SET course_day = ?, course_timeslot = ?, course_duration = ?, course_lecturer = ?, course_room = ? WHERE course_slot_id = ?";
        $stmt = mysqli_prepare($conn, $updateQuery);

        if (!$stmt) {
            die("Prepare failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "ssissi", $courseDay, $courseTimeslot, $courseDuration, $courseLecturer, $courseRoom, $courseSlotId);

        if (!mysqli_stmt_execute($stmt)) {
            die("Error updating course slot: " . mysqli_stmt_error($stmt));
        }

        echo "Course slot updated successfully";

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    } else {
        echo "Invalid parameters.";
    }
} else {
    echo "Invalid request method.";
}
?>
