<?php 
include('functions.php');
if (!isAdmin()) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
}
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['user']);
    header("location: login.php");
}

// Check if user_id is provided
if (!isset($_GET['user_id'])) {
    header('location: userread.php');
    exit();
}

// Fetch user data based on user_id
$user_id = $_GET['user_id'];
$db = new mysqli('localhost', 'root', '', 'psm2');

if ($db->connect_errno) {
    echo "Failed to connect to MySQL: " . $db->connect_error;
    exit();
}

$query = "SELECT * FROM user WHERE user_id = '$user_id'";
$result = $db->query($query);
$user = $result->fetch_assoc();

if (!$user) {
    header('location: userread.php');
    exit();
}

$user_type = $user['user_type'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $faculty = isset($_POST['faculty']) ? $_POST['faculty'] : '';
    $programme = isset($_POST['programme']) ? $_POST['programme'] : '';
    $year = isset($_POST['year']) ? $_POST['year'] : '';
    $semester = isset($_POST['semester']) ? $_POST['semester'] : '';
    $pak = isset($_POST['pak']) ? $_POST['pak'] : '';

    if ($user_type == 'admin') {
        $query = "UPDATE user SET name='$name' WHERE user_id='$user_id'";
    } elseif ($user_type == 'lecturer') {
        $query = "UPDATE user SET name='$name', faculty='$faculty' WHERE user_id='$user_id'";
    } elseif ($user_type == 'user') {
        $query = "UPDATE user SET name='$name', faculty='$faculty', programme='$programme', year='$year', semester='$semester', pak='$pak' WHERE user_id='$user_id'";
    }

    if ($db->query($query) === TRUE) {
        $_SESSION['success'] = "User updated successfully";
        header('location: userread.php');
        exit();
    } else {
        echo "Error updating record: " . $db->error;
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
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
    
    <!-- Login Info -->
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
    <!-- Main Content -->
    <div class="content">
        <h2>Admin- Edit User</h2>
    </div>
    <div class="container">
        <div class="content update">
            <h2>Edit Users #<?=$user['user_id']?></h2> 
            <a href="userread.php" class="create-users">Back to user list</a>
            <div class="content update">
                <?php echo display_error(); ?>
                <form id="user_form" action="" method="post">
                    <label for="user_id">User ID:</label>
                    <input type="text" name="user_id" id="user_id" value="<?php echo $user['user_id']; ?>" readonly disabled>

                    <label for="user_type">User Type:</label>
                    <input type="text" name="user_type" id="user_type" value="<?php echo ucfirst($user['user_type']); ?>" readonly disabled>

                    <label for="name">Name:</label>
                    <input type="text" name="name" id="name" value="<?php echo $user['name']; ?>" required>

                    <?php if ($user_type == 'lecturer' || $user_type == 'user') : ?>
                        <label for="faculty">Faculty:</label>
                        <select name="faculty" id="faculty" style="width: 42%">
                            <option value="fsktm" <?php if ($user['faculty'] == 'fsktm') echo 'selected'; ?>>FSKTM</option>
                            <option value="fkaab" <?php if ($user['faculty'] == 'fkaab') echo 'selected'; ?>>FKAAB</option>
                            <option value="fkee" <?php if ($user['faculty'] == 'fkee') echo 'selected'; ?>>FKEE</option>
                            <option value="fkmp" <?php if ($user['faculty'] == 'fkmp') echo 'selected'; ?>>FKMP</option>
                            <option value="fptv" <?php if ($user['faculty'] == 'fptv') echo 'selected'; ?>>FPTV</option>
                            <option value="fptp" <?php if ($user['faculty'] == 'fptp') echo 'selected'; ?>>FPTP</option>
                            <option value="fast" <?php if ($user['faculty'] == 'fast') echo 'selected'; ?>>FAST</option>
                            <option value="ftk" <?php if ($user['faculty'] == 'ftk') echo 'selected'; ?>>FTK</option>
                        </select>
                    <?php endif; ?>

                    <?php if ($user_type == 'user') : ?>
                        <label for="programme">Programme:</label>
                        <select name="programme" id="programme" style="width: 42%">
                            <!-- Update with the appropriate options -->
                        </select>

                        <label for="year">Year:</label>
                        <select name="year" id="year" style="width: 42%">
                            <option value="20202021" <?php if ($user['year'] == '20202021') echo 'selected'; ?>>2020/2021</option>
                            <option value="20212022" <?php if ($user['year'] == '20212022') echo 'selected'; ?>>2021/2022</option>
                            <option value="20222023" <?php if ($user['year'] == '20222023') echo 'selected'; ?>>2022/2023</option>
                            <option value="20232024" <?php if ($user['year'] == '20232024') echo 'selected'; ?>>2023/2024</option>
                        </select>

                        <label for="semester">Semester:</label>
                        <select name="semester" id="semester" style="width: 42%">
                            <option value="1" <?php if ($user['semester'] == '1') echo 'selected'; ?>>1</option>
                            <option value="2" <?php if ($user['semester'] == '2') echo 'selected'; ?>>2</option>
                        </select>

                        <label for="pak">PAK:</label>
                        <select name="pak" id="pak" style="width: 42%">
                            <!-- PHP loop to fetch options from user list where user_type is lecturer -->
                            <?php
                            // Reopen connection to the database
                            $db = new mysqli('localhost', 'root', '', 'psm2');

                            if ($db->connect_errno) {
                                echo "Failed to connect to MySQL: " . $db->connect_error;
                                exit();
                            }

                            $query = "SELECT user_id, name FROM user WHERE user_type = 'lecturer'";
                            $result = $db->query($query);

                            echo "<option selected disabled>Choose PAK...</option>";
                            if ($result) {
                                while ($row = $result->fetch_assoc()) {
                                    $lecturer_user_id = $row['user_id'];
                                    $lecturer_name = $row['name'];
                                    $selected = $user['pak'] == $lecturer_user_id ? 'selected' : '';
                                    echo "<option value='$lecturer_user_id' $selected>$lecturer_user_id - $lecturer_name</option>";
                                }
                            } else {
                                echo "Error: " . $db->error;
                            }

                            $db->close();
                            ?>
                        </select>
                    <?php endif; ?>

                    <div class="form-button">
                        <button type="submit" class="btn" name="update_btn">Update User</button>
                    </div>
                </form>
            </div>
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

    function updateProgrammes() {
        var facultyDropdown = document.getElementById("faculty");
        var programmeDropdown = document.getElementById("programme");
        var selectedFaculty = facultyDropdown.value;

        // Clear existing options
        programmeDropdown.innerHTML = '';

        // Populate options based on selected faculty
        var programmes = [];
        if (selectedFaculty === "fsktm") {
            programmes = ["BIW", "BIS", "BIT", "BIP", "BIM"];
        } else if (selectedFaculty === "fkaab") {
            programmes = ["BFF", "BFR"];
        } else if (selectedFaculty === "fkee") {
            programmes = ["BEJ", "BEV"];
        } else if (selectedFaculty === "fkmp") {
            programmes = ["BDC", "BDD", "BDG", "BDJ", "BDM", "BDX"];
        } else if (selectedFaculty === "fptp") {
            programmes = ["BPA", "BPB", "BPC", "BPD", "BPP"];
        } else if (selectedFaculty === "fptv") {
            programmes = ["BBA", "BBB", "BBC", "BBD", "BBE", "BBF", "BBG", "BBJ", "BBN", "BBO", "BBQ", "BBS", "BBX", "BBY", "BBZ", "MBC", "MBE", "MBT", "MBV", "PBD"];
        } else if (selectedFaculty === "fast") {
            programmes = ["BWA", "BWC", "BWD", "BWK", "BWQ", "BWS", "BWW"];
        } else if (selectedFaculty === "ftk") {
            programmes = ["BNA", "BNB", "BNC", "BND", "BNE", "BNF", "BNG", "BNM", "BNN", "BNS", "BNT"];
        }

        // Add options to the programme dropdown
        programmes.forEach(function(programme) {
            var option = document.createElement("option");
            option.text = programme;
            programmeDropdown.add(option);
        });

        // Set the selected programme
        programmeDropdown.value = "<?php echo $user['programme']; ?>";
    }


    // Call the updateProgrammes function to populate the programme dropdown when the page loads
    window.onload = function() {
        updateProgrammes();
    };

    // Add event listener to faculty dropdown to update programmes
    document.getElementById("faculty").addEventListener("change", updateProgrammes);
    </script>
    <style>
    .hidden {
        display: none;
    }

    .form-group {
        margin-bottom: 10px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
    }

    .form-group input,
    .form-group select {
        width: 50%;
        padding: 8px;
        margin-bottom: 10px;
        box-sizing: border-box;
    }

    .form-button {
        margin-left: 43%;
    }
    #user_id,
    #name,
    #user_type,
    #faculty,
    #programme,
    #year,
    #semester,
    #pak {height: 40px;
        margin: 10px 5px;
        padding: 5px 10px;
        background: white;
        font-size: 16px;
        border-radius: 5px;
        border: 1px solid gray;
    }
    </style>
</body>
</html>
