<?php 
include('functions.php');
if (!isAdmin()) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit;
}
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['user']);
    header("location: login.php");
    exit;
}

$pdo = pdo_connect_mysql();

// Handle form submission
if (isset($_POST['save'])) {
    foreach ($_POST['sections'] as $user_id => $section) {
        // Update section for the lecturer
        $stmt_lecturer = $pdo->prepare('UPDATE user SET sug_section = :section WHERE user_id = :user_id AND user_type = "lecturer"');
        $stmt_lecturer->bindValue(':section', $section, PDO::PARAM_STR);
        $stmt_lecturer->bindValue(':user_id', $user_id, PDO::PARAM_STR);
        $stmt_lecturer->execute();

        // Update section for users with the same PAK value as the lecturer
        $stmt_users = $pdo->prepare('UPDATE user SET sug_section = :section WHERE pak = :pak');
        $stmt_users->bindValue(':section', $section, PDO::PARAM_STR);
        $stmt_users->bindValue(':pak', $user_id, PDO::PARAM_STR);
        $stmt_users->execute();
    }
    header('Location: section_manage.php');
    exit;
}



// Get the page via GET request (URL param: page), if non exists default the page to 1
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
// Number of records to show on each page
$records_per_page = 10;

// Prepare the SQL statement and get records from our table, LIMIT will determine the page
$stmt = $pdo->prepare('SELECT * FROM user WHERE user_type = "lecturer" ORDER BY user_id LIMIT :current_page, :record_per_page');
$stmt->bindValue(':current_page', ($page-1)*$records_per_page, PDO::PARAM_INT);
$stmt->bindValue(':record_per_page', $records_per_page, PDO::PARAM_INT);
$stmt->execute();
// Fetch the records so we can display them in our template.
$lecturers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get the total number of records, this is so we can determine whether there should be a next and previous button
$num_lecturers = $pdo->query('SELECT COUNT(*) FROM user WHERE user_type = "lecturer"')->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Section Management</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <a href="javascript:void(0)" class="openbtn" onclick="openNav()">&#9776; Menu</a>
        <a href="#" class="profile_info" style="float:right" onclick="toggleInfo()"><img src="picture/admin.png"></a>
        <a href="#" style="float:right">Reminder</a>
        <a href="#" style="float:right">Notification</a>
        <a href="admin_account.php" style="float:right">Account</a>
    </div>
    <!-- Side Navigation -->
    <div id="mySidenav" class="sidenav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a> 
        <a href="home.php">Dashboard</a>
        <a href="userread.php">User management</a>
        <a href="courseread.php">Course management</a>
        <a href="section_manage.php">Section Management</a>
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
        <h2>Admin - Section Management</h2>
    </div>

    <div class="content read">
        <h2>Manage Sections</h2>
        <form action="section_manage.php" method="post">
            <table>
                <thead>
                    <tr>
                        <td>ID</td>
                        <td>Name</td>
                        <td>Faculty</td>
                        <td>Suggested Section</td>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lecturers as $lecturer): ?>
                    <tr>
                        <td><?=$lecturer['user_id']?></td>
                        <td><?=$lecturer['name']?></td>
                        <td><?=$lecturer['faculty']?></td>
                        <td>
                        <select name="sections[<?=$lecturer['user_id']?>]">
                            <option value="">Select Section</option>
                            <?php for ($i = 1; $i <= 13; $i++): ?>
                                <option value="sec<?=$i?>" <?=($lecturer['sug_section'] === "sec$i") ? 'selected' : ''?>>sec<?=$i?></option>
                            <?php endfor; ?>
                        </select>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <input type="submit" name="save" value="Save">
        </form>
        <div class="pagination">
            <?php if ($page > 1): ?>
            <a href="section_manage.php?page=<?=$page-1?>"><i class="fas fa-angle-double-left fa-sm"></i></a>
            <?php endif; ?>
            <?php if ($page*$records_per_page < $num_lecturers): ?>
            <a href="section_manage.php?page=<?=$page+1?>"><i class="fas fa-angle-double-right fa-sm"></i></a>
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
