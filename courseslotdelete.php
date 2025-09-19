<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Check if the course_slot_id is provided in the URL
    if (isset($_GET["id"])) {
        $courseSlotId = $_GET["id"];

        // Assuming you have a valid database connection
        $host = "localhost";
        $username = "root";
        $password = "";
        $database = "psm2";

        $conn = mysqli_connect($host, $username, $password, $database);

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Delete the course slot based on course_slot_id
        $deleteQuery = "DELETE FROM courseslot WHERE course_slot_id = $courseSlotId";

        if (mysqli_query($conn, $deleteQuery)) {
            echo "Course slot deleted successfully";
            header("Location: courseread.php");
        } else {
            echo "Error deleting course slot: " . mysqli_error($conn);
        }

        // Close the database connection
        mysqli_close($conn);
    } else {
        echo "Error: Course slot ID not provided.";
    }
} else {
    echo "Invalid request method.";
}
?>
