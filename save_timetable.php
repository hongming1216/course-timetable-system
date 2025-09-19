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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_timetable'])) {
    $user_id = $_POST['user_id'];
    $timetable_data = json_decode($_POST['timetable_data'], true);

    // Array to keep track of inserted course slot IDs
    $inserted_course_slot_ids = array();

    foreach ($timetable_data as $day => $hours) {
        foreach ($hours as $hour => $slot) {
            if ($slot !== null) {
                $course_slot_id = $slot['course_slot_id'];

                // Check if the course slot ID has already been inserted
                if (!in_array($course_slot_id, $inserted_course_slot_ids)) {
                    // Insert the course slot into the database
                    $query = "INSERT INTO student_timetable (user_id, course_slot_id) VALUES ('$user_id', '$course_slot_id')";
                    if (!mysqli_query($conn, $query)) {
                        echo "Error: " . mysqli_error($conn);
                    }

                    // Add the course slot ID to the list of inserted IDs
                    $inserted_course_slot_ids[] = $course_slot_id;
                }
            }
        }
    }
    echo "Timetable saved successfully!";
    mysqli_close($conn);
    header('location: student_timetable.php'); // Redirect to avoid form resubmission
    exit(); // Exit to prevent further execution of the script
}
?>
