<!-- get_section.php -->
<?php
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["course_id"])) {
    $selectedCourse_id = $_GET["course_id"];

    // Assuming you have a valid database connection
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "psm2";

    $conn = mysqli_connect($host, $username, $password, $database);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Fetch sections for the selected course
    $sectionQuery = "SELECT DISTINCT course_section FROM courseslot WHERE course_id = '$selectedCourse_id'";
    $sectionResult = mysqli_query($conn, $sectionQuery);

    // Generate the section dropdown options
    $sectionDropdown = "";
    while ($sectionRow = mysqli_fetch_assoc($sectionResult)) {
        $sectionDropdown .= "<option value='{$sectionRow['course_section']}'>{$sectionRow['course_section']}</option>";
    }

    // Return the section dropdown options
    echo $sectionDropdown;

    // Close the database connection
    mysqli_close($conn);
} else {
    echo "Error: Course ID not provided.";
}
?>