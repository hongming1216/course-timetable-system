<?php 
session_start();

// connect to database
$db = mysqli_connect('localhost', 'root', '', 'psm2');
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}
// variable declaration
$user_id = "";
$email = "";
$errors = array(); 

// call the register() function if register_btn is clicked
if (isset($_POST['register_btn'])) {
    register();
}

// REGISTER USER
function register(){

    // call these variables with the global keyword to make them available in function
    global $db, $errors, $user_id, $email;

    // receive all input values from the form. Call the e() function

    // defined below to escape form values
    $user_id = e($_POST['user_id']);
    $email = e($_POST['email']);
    $password_1 = e($_POST['password_1']);
    $password_2 = e($_POST['password_2']);
    $status = e($_POST['status']);

    // form validation: ensure that the form is correctly filled
    if (empty($user_id)) { 
    array_push($errors, "User ID is required"); 
    }
    if (empty($email)) { 
    array_push($errors, "Email is required"); 
    }
    if (empty($password_1)) { 
    array_push($errors, "Password is required"); 
    }
    if ($password_1 != $password_2) {
    array_push($errors, "The two passwords do not match");
    }
    if (empty($status)) { 
    array_push($errors, "Status is required"); 
    }

    // register user if there are no errors in the form
    if (count($errors) == 0) {
    $password = md5($password_1);//encrypt the password before saving in the database

        //admin
        if (isset($_POST['user_type']) && $_POST['user_type'] == 'admin') {
            $user_type = e($_POST['user_type']);
            
            $query = "INSERT INTO userregistration (user_id, email, user_type, password, status) 
            VALUES('$user_id', '$email', '$user_type', '$password', '$status')";
            mysqli_query($db, $query);
            $_SESSION['success'] = "New user admin successfully created!!";
        }
        //lecturer
        elseif (isset($_POST['user_type']) && $_POST['user_type'] == 'lecturer') {
            $user_type = e($_POST['user_type']);

            $query = "INSERT INTO userregistration (user_id, email, user_type, password, status) 
            VALUES('$user_id', '$email', '$user_type', '$password', '$status')";
            mysqli_query($db, $query);
            $_SESSION['success'] = "New user lecturer successfully registered!!";
    
            // get id of the created user
            $logged_in_user_id = mysqli_insert_id($db);
            $_SESSION['user'] = getUserById($logged_in_user_id); // put logged in user in session
            $_SESSION['success'] = "You are now logged in"; 
        }
        //student
        else{
            $query = "INSERT INTO userregistration (user_id, email, user_type, password, status) 
            VALUES('$user_id', '$email', '$user_type', '$password', '$status')";
            mysqli_query($db, $query);
            $_SESSION['success'] = "New user student successfully registered!!";

            // get id of the created user
            $logged_in_username = mysqli_insert_id($db);
            $_SESSION['user'] = getUserById($logged_in_username); // put logged in user in session
            $_SESSION['success'] = "You are now logged in"; 
            header('location: index.php'); 
            }
    }
}

// return user array from their id
function getUserById($userRegistration_id){
    global $db;
    $query = "SELECT * FROM userregistration WHERE user_id=" . $userRegistration_id;
    $result = mysqli_query($db, $query);
    $user = mysqli_fetch_assoc($result);
    return $user;
}

// escape string
function e($val){
    global $db;
    return mysqli_real_escape_string($db, trim($val));
}

function display_error() {
    global $errors;
    if (count($errors) > 0){
        echo '<div class="error">';
        foreach ($errors as $error){
            echo $error .'<br>';
        }
        echo '</div>';
    }
} 
function isLoggedIn(){
    if (isset($_SESSION['user'])) {
        return true;
    }
    else{
        return false;
    }
}

// log user out if logout button clicked
if (isset($_GET['logout'])) {
    session_destroy();
    unset($_SESSION['user']);
    header("location: login.php");
}

// call the login() function if register_btn is clicked
if (isset($_POST['login_btn'])) {
    login();
}

// LOGIN USER
function login(){
    global $db, $user_id, $errors;
    
    // grap form values
    $user_id = e($_POST['user_id']);
    $password = e($_POST['password']);
    
    // make sure form is filled properly
    if (empty($user_id)) {
        array_push($errors, "User ID is required");
    }
    if (empty($password)) {
        array_push($errors, "Password is required");
    }
        
    // attempt login if no errors on form
    if (count($errors) == 0) {
        $password = md5($password);
        $query = "SELECT * FROM userregistration WHERE user_id='$user_id' AND 
        password='$password' LIMIT 1";
        $results = mysqli_query($db, $query);
        
        if (mysqli_num_rows($results) == 1) { // user found
            // check if user is admin or user
            $logged_in_user = mysqli_fetch_assoc($results);
            
            if ($logged_in_user['user_type'] == 'admin') {
                $_SESSION['user'] = $logged_in_user;
                $_SESSION['success'] = "You are now logged in";
                header('location: home.php'); 
            }
            elseif ($logged_in_user['user_type'] == 'lecturer') {
                $_SESSION['user'] = $logged_in_user;
                $_SESSION['success'] = "You are now logged in";
                header('location: lec_home.php'); 
            }
            else{
                $_SESSION['user'] = $logged_in_user;
                $_SESSION['success'] = "You are now logged in";
                header('location: index.php');
            }
        }
        else {
            array_push($errors, "Wrong user ID & password combination");
        }
    }
}
function isAdmin(){
    if (isset($_SESSION['user']) && $_SESSION['user']['user_type'] == 'admin' ) {
        return true;
    }
    else{
        return false;
    }
}
// call the createuser() function if createuser_btn is clicked
if (isset($_POST['createuser_btn'])) {
    createuser();
}

// CREATE USER
function createuser() {
    global $db, $errors;

    // Receive all input values from the form
    $user_type = e($_POST['user_type']);

    // Form validation: ensure that the form is correctly filled based on user type
    if ($user_type === "admin") {
        $user_id = e($_POST['admin_user_id']);
        $name = e($_POST['admin_name']);

        if (empty($user_id)) { 
            array_push($errors, "User ID is required for admin"); 
        }
        if (empty($name)) { 
            array_push($errors, "Name is required for admin "); 
        }
    } elseif ($user_type === "lecturer") {
        $user_id = e($_POST['lecturer_user_id']);
        $name = e($_POST['lecturer_name']);
        $faculty = e($_POST['lecturer_faculty']);

        if (empty($user_id)) { 
            array_push($errors, "User ID is required"); 
        }
        if (empty($name)) { 
            array_push($errors, "Name is required"); 
        }
        if (empty($faculty)) { 
            array_push($errors, "Faculty is required for lecturer"); 
        }
    } elseif ($user_type === "user") {
        $user_id = e($_POST['user_user_id']);
        $name = e($_POST['user_name']);
        $faculty = e($_POST['user_faculty']);
        $programme = e($_POST['user_programme']);
        $year = e($_POST['user_year']);
        $semester = e($_POST['user_semester']);
        $pak = e($_POST['user_pak']);

        if (empty($user_id)) { 
            array_push($errors, "User ID is required"); 
        }
        if (empty($name)) { 
            array_push($errors, "Name is required"); 
        }
        if (empty($faculty)) { 
            array_push($errors, "Faculty is required for user"); 
        }
        if (empty($programme)) { 
            array_push($errors, "Programme is required for user"); 
        }
        if (empty($year)) { 
            array_push($errors, "Year is required for user"); 
        }
        if (empty($semester)) { 
            array_push($errors, "Semester is required for user"); 
        }
        if (empty($pak)) { 
            array_push($errors, "PAK is required for user"); 
        }
    }

    // If there are no errors in the form, insert user data
    if (count($errors) == 0) {
        // Insert data into the database
            $query = "INSERT INTO user (user_id, name, user_type"; // Added user_type
        if ($user_type === "lecturer") {
            $query .= ", faculty";
        } elseif ($user_type === "user") {
            $query .= ", faculty, programme, year, semester, pak";
        }
        $query .= ") VALUES ('$user_id', '$name', '$user_type'"; // Added user_type
        if ($user_type === "lecturer") {
            $query .= ", '$faculty'";
        } elseif ($user_type === "user") {
            $query .= ", '$faculty', '$programme', '$year', '$semester', '$pak'";
        }
        $query .= ")";
        
        mysqli_query($db, $query);
        $_SESSION['success'] = "New User successfully created!!";
    }
}


function pdo_connect_mysql() {
    $DATABASE_HOST = 'localhost';
    $DATABASE_USER = 'root';
    $DATABASE_PASS = '';
    $DATABASE_NAME = 'psm2';
    try {
    	return new PDO('mysql:host=' . $DATABASE_HOST . ';dbname=' . $DATABASE_NAME . ';charset=utf8', $DATABASE_USER, $DATABASE_PASS);
    } catch (PDOException $exception) {
    	// If there is an error with the connection, stop the script and display the error.
    	exit('Failed to connect to database!');
    }
}
        