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
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin -Create User</title>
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
        <h2>Admin - Create user</h2>
    </div>
    <div class="container">
    <!--user-->
    <div class="content update">
    <h2>Create User</h2> 
        <a href="userread.php" class="create-users">Back to user list</a>
        <div class="content update">
        <?php echo display_error(); ?>
            <form id="user_form" action="usercreate.php" method="post">
                <label for="user_type">Select User Type:</label>
                <select name="user_type" id="user_type" onchange="toggleFields()" style="width: 42.5%">
                    <option selected disabled>Choose User Type...</option>
                    <option value="admin">Admin</option>
                    <option value="lecturer">Lecturer</option>
                    <option value="user">Student</option>
                </select>

                <div id="admin_fields" class="hidden">
                    <!-- Admin fields -->
                    <label for="admin_user_id">User ID</label>
                    <input type="text" name="admin_user_id" id="admin_user_id" placeholder="Admin ID">
                    <label for="admin_name">Name</label>
                    <input type="text" name="admin_name" id="admin_name" placeholder="Name">
                </div>

                <div id="lecturer_fields" class="hidden">
                    <!-- Lecturer fields -->
                    <label for="lecturer_user_id">User ID</label>
                    <input type="text" name="lecturer_user_id" id="lecturer_user_id" placeholder="Lecturer ID">
                    <label for="lecturer_name">Name</label>
                    <input type="text" name="lecturer_name" id="lecturer_name" placeholder="Name">
                    <label for="lecturer_faculty">Faculty</label>
                    <select name="lecturer_faculty" id="lecturer_faculty" style="width: 42%">
                        <option selected disabled>Choose Faculty...</option>
                        <option value="fsktm">FSKTM</option>
                        <option value="fkaab">FKAAB</option>
                        <option value="fkee">FKEE</option>
                        <option value="fkmp">FKMP</option>
                        <option value="fptv">FPTV</option>
                        <option value="fptp">FPTP</option>
                        <option value="fast">FAST</option>
                        <option value="ftk">FTK</option>
                    </select>
                </div>

                <div id="user_fields" class="hidden">
                    <!-- User fields -->
                    <label for="user_user_id">User ID</label>
                    <input type="text" name="user_user_id" id="user_user_id" placeholder="Matric Number">
                    <label for="user_name">Name</label>
                    <input type="text" name="user_name" id="user_name" placeholder="Name">
                    <label for="user_faculty">Faculty</label>
                    <select name="user_faculty" id="user_faculty" onchange="updateProgrammes()" style="width: 42%">
                        <option selected disabled>Choose Faculty...</option>
                        <option value="fsktm">FSKTM</option>
                        <option value="fkaab">FKAAB</option>
                        <option value="fkee">FKEE</option>
                        <option value="fkmp">FKMP</option>
                        <option value="fptv">FPTV</option>
                        <option value="fptp">FPTP</option>
                        <option value="fast">FAST</option>
                        <option value="ftk">FTK</option>
                    </select>
                    <label for="user_programme">Programme</label>
                    <select name="user_programme" id="user_programme" style="width: 42%">
                    </select>
                    <label for="user_year">Year</label>
                    <select name="user_year" id="user_year" style="width: 42%">
                        <option selected disabled>Choose Year Intake...</option>    
                        <option value="20202021">2020/2021</option>
                        <option value="20212022">2021/2022</option>
                        <option value="20222023">2022/2023</option>
                        <option value="20232024">2023/2024</option>
                    </select>
                    <label for="user_semester">Semester</label>
                    <select name="user_semester" id="user_semester" style="width: 42%">
                        <option selected disabled>Choose Semester Intake...</option>    
                        <option value="1">1</option>
                        <option value="2">2</option>
                    </select>
                    <label for="user_pak">PAK</label>
                    <select name="user_pak" id="user_pak" style="width: 42%">
                        <!-- PHP loop to fetch options from user list where user_type is lecturer -->
                        <?php
                        // Establish connection to the database
                        $db = new mysqli('localhost', 'root', '', 'psm2');

                        // Check for connection errors
                        if ($db->connect_errno) {
                            echo "Failed to connect to MySQL: " . $db->connect_error;
                            exit();
                        }

                        // Prepare and execute query to retrieve lecturer user IDs from userregistration table
                        $query = "SELECT user_id FROM user WHERE user_type = 'lecturer'";
                        $result = $db->query($query);

                            echo "<option selected disabled>Choose PAK...</option>";
                        // Check if query executed successfully
                        if ($result) {
                            // Fetch and display options for PAK dropdown list
                            while ($row = $result->fetch_assoc()) {
                                // Retrieve lecturer name from the user table based on user_id
                                $lecturer_user_id = $row['user_id'];
                                $lecturer_query = "SELECT name FROM user WHERE user_id = '$lecturer_user_id'";
                                $lecturer_result = $db->query($lecturer_query);
                                
                                // Check if query executed successfully
                                if ($lecturer_result && $lecturer_result->num_rows > 0) {
                                    $lecturer_name = $lecturer_result->fetch_assoc()['name'];
                                    echo "<option value='" . $lecturer_user_id . "'>" . $lecturer_name . "</option>";
                                } else {
                                    // Display error if query fails or no lecturer found
                                    echo "<option value='" . $lecturer_user_id . "'>Unknown Lecturer</option>";
                                }
                            }
                            // Free result set
                            $result->free();
                        } else {
                            // Display error if query fails
                            echo "Error: " . $db->error;
                        }

                        // Close database connection
                        $db->close();
                        ?>
                    </select>
                </div>

                <div class="form-button">
                    <button type="submit" class="btn" name="createuser_btn">Create User</button>
                </div>
            </form>

        </div>
    </div>


    <!--userRegistration-->
    <div class="content update">
        <h2>Create User email (For login purpose)</h2> 
        <form action="usercreate.php" method="post">
        <?php echo display_error(); ?>
        <table>
        <tr>
            <td><label for="userRegistration_id">User Registration ID</label></td>
            <td><input type="int" name="userRegistration_id" placeholder="" value="Auto" id="userRegistration_id" readonly></td>
        </tr>
        <tr>
            <td><label for="user_id">user_id</label></td>
            <td><input type="text" name="user_id" placeholder="Admin ID / Lecturer ID / Matric Number" id="user_id" required></td>
        </tr>
        <tr>
            <td><label for="email">Email</label></td>
            <td><input type="email" name="email" placeholder="name@uthm.edu.my / matric@student.uthm.edu.my" id="email" required></td>
        </tr>
        <tr>
            <td><label for="user_type">User Type</label></td>
            <td><select name="user_type" id="user_type" style="width: 94.5%">
                <option selected disabled>Choose User Type...</option>
                <option value="admin">Admin</option>
                <option value="lecturer">Lecturer</option>
                <option value="user">Student</option>
            </select></td>
        </tr>
        <tr>
            <td><label>Password</label></td>
            <td><input type="password" name="password_1"></td>
        </tr>
        <tr>
            <td><label>Confirm password</label></td>
            <td><input type="password" name="password_2"></td>
        </tr>
        <tr>
            <td><label for="status">Status</label></td>
            <td><select name="status" id="status" style="width: 94.5%">
                <option selected disabled>Choose Status...</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit" class="btn" name="register_btn">Create user registration</button></td>
        </tr>
        </table>
        </form>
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
    function toggleFields() {
        var userType = document.getElementById("user_type").value;
        var adminFields = document.getElementById("admin_fields");
        var lecturerFields = document.getElementById("lecturer_fields");
        var userFields = document.getElementById("user_fields");

        // Hide all fields first
        adminFields.classList.add("hidden");
        lecturerFields.classList.add("hidden");
        userFields.classList.add("hidden");

        // Show fields based on selected user type
        if (userType === "admin") {
            adminFields.classList.remove("hidden");
        } else if (userType === "lecturer") {
            lecturerFields.classList.remove("hidden");
        } else if (userType === "user") {
            userFields.classList.remove("hidden");
        }
    }
    function updateProgrammes() {
        var facultyDropdown = document.getElementById("user_faculty");
        var programmeDropdown = document.getElementById("user_programme");
        var selectedFaculty = facultyDropdown.value;

        // Clear existing options
        programmeDropdown.innerHTML = '';

        // Populate options based on selected faculty
        if (selectedFaculty === "fsktm") {
            var programmes = ["BIW", "BIS", "BIT", "BIP", "BIM"];
        } else if (selectedFaculty === "fkaab") {
            var programmes = ["BFF", "BFR"];
        }
        else if (selectedFaculty === "fkee") {
            var programmes = ["BEJ", "BEV"];
        }
        else if (selectedFaculty === "fkmp") {
            var programmes = ["BDC", "BDD", "BDG", "BDJ", "BDM", "BDX"];
        }
        else if (selectedFaculty === "fptp") {
            var programmes = ["BPA", "BPB", "BPC", "BPD", "BPP"];
        }
        else if (selectedFaculty === "fptv") {
            var programmes = ["BBA", "BBB", "BBC", "BBD", "BBE", "BBF", "BBG", "BBJ", "BBN", "BBO", "BBQ", "BBS", "BBX", "BBY", "BBZ", "MBC", "MBE", "MBT", "MBV", "PBD"];
        }
        else if (selectedFaculty === "fast") {
            var programmes = ["BWA", "BWC", "BWD", "BWK", "BWQ", "BWS", "BWW"];
        }
        else if (selectedFaculty === "ftk") {
            var programmes = ["BNA", "BNB", "BNC", "BND", "BNE", "BNF", "BNG", "BNM", "BNN", "BNS", "BNT"];
        }
        
        // Add options to the programme dropdown
        for (var i = 0; i < programmes.length; i++) {
            var option = document.createElement("option");
            option.text = programmes[i];
            programmeDropdown.add(option);
        }
    }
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
    .form-button{
        margin-left: 43%
    }
    </style>
</body>
</html>
