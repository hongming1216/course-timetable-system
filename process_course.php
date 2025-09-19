<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the course information is set
    if (
        isset($_POST["courseId"], 
            $_POST["courseName"], 
            $_POST["courseDepartment"])
    ) {
        $courseId = $_POST["courseId"];
        $courseName = $_POST["courseName"];
        $courseDepartment = $_POST["courseDepartment"];

        // Assuming you have a valid database connection
        $host = "localhost";
        $username = "root";
        $password = "";
        $database = "psm2";

        $conn = mysqli_connect($host, $username, $password, $database);

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Insert the new course into the database
        $insertQuery = "INSERT INTO course (course_id, course_name, course_department) VALUES ('$courseId', '$courseName', '$courseDepartment')";
        mysqli_query($conn, $insertQuery);

        // Close the database connection
        mysqli_close($conn);

        // Redirect back to the course list page
        header("Location: coursecreate.php");
        exit();
    } else {
        echo "Error: Incomplete course information.";
    }
} else {
    echo "Invalid request method.";
}
?>
