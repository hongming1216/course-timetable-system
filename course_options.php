<?php
// Assuming you have a valid database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "psm2";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch course list from the database for the dropdown
$courseQuery = "SELECT * FROM course";
$courseResult = mysqli_query($conn, $courseQuery);

$courseOptions = '';
while ($courseRow = mysqli_fetch_assoc($courseResult)) {
    $courseOptions .= "<option value='{$courseRow['course_id']}'>{$courseRow['course_name']}</option>";
}

// Close the database connection
mysqli_close($conn);

// Return the course options
echo $courseOptions;
?>
