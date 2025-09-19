<?php include('functions.php') ?>
<!DOCTYPE html>
<html>
<head>
    <title>UTHM course timetable organization system</title>
    <link rel="stylesheet" type="text/css" href="loginstyle.css">
</head>
<body>
    <div class="container">
    <div class="header">
    <img src="picture/uthm.png">
        <h2>Sign in to your account</h2>
    </div>
    <form method="post" action="login.php">
        <?php echo display_error(); ?>
        <div class="input-group">
            <label>User ID</label>
            <input type="text" name="user_id" placeholder="matric">
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password">
        </div>
        <div class="input-group">
            <button type="submit" class="btn" name="login_btn">Login</button>
        </div>
        <p>
        <a href="https://wasap.uthm.edu.my/">Login problem? <br> Contact with Pusat Teknologi Maklumat</a>
        </p>
    </form>
    </div>
</body>
</html>
