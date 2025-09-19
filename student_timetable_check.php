<?php 
include('functions.php');
if (!isLoggedIn()) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}

$pdo = pdo_connect_mysql();
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;

// Get the logged-in user's user_id
$user_id = $_SESSION['user']['user_id'];

// Prepare the SQL statement to fetch users with the same pak value as the logged-in user's user_id
$stmt = $pdo->prepare('SELECT * FROM user WHERE pak = :user_id ORDER BY user_id LIMIT :current_page, :record_per_page');
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_STR); 
$stmt->bindValue(':current_page', ($page - 1) * $records_per_page, PDO::PARAM_INT);
$stmt->bindValue(':record_per_page', $records_per_page, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get the total number of records for the current pak
$stmt = $pdo->prepare('SELECT COUNT(*) FROM user WHERE pak = :user_id');
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_STR); // Bind as string
$stmt->execute();
$num_users = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Lecturer - Read User</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
    <link rel="stylesheet" type="text/css" href="style.css">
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
        <a href="lec_home.php">Dashboard</a>
        <a href="generate_timetable.php">Timetable Checking</a>
        <a href="student_timetable_check.php">Student Timetable Checking</a>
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
        <h2>Lecturer - Read User</h2>
    </div>

    <div class="content read">
        <h2>Read Users</h2>
        <table>
            <thead>
                <tr>
                    <td>ID</td>
                    <td>Name</td>
                    <td>Faculty</td>
                    <td>Programme</td>
                    <td>Year</td>
                    <td>Semester</td>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?=$user['user_id']?></td>
                    <td><?=$user['name']?></td>
                    <td><?=$user['faculty']?></td>
                    <td><?=$user['programme']?></td>
                    <td><?=$user['year']?></td>
                    <td><?=$user['semester']?></td>
                    <td class="actions">
                        <a href="student_personal_info.php?user_id=<?=$user['user_id']?>" class="edit"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="pagination">
            <?php if ($page > 1): ?>
            <a href="student_timetable_check.php?page=<?=$page-1?>"><i class="fas fa-angle-double-left fa-sm"></i></a>
            <?php endif; ?>
            <?php if ($page * $records_per_page < $num_users): ?>
            <a href="student_timetable_check.php?page=<?=$page+1?>"><i class="fas fa-angle-double-right fa-sm"></i></a>
            <?php endif; ?>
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

    // JavaScript function to toggle the additional information
    function toggleInfo() {
        var infoDiv = document.getElementById('login_info');
        infoDiv.style.display = infoDiv.style.display === 'block' ? 'none' : 'block';
    }
    </script>
</body>
</html>
