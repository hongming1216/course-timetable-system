<!-- Not use -->
<?php 
include('functions.php');
if (!isLoggedIn()) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
}
$pdo = pdo_connect_mysql();
$user_id = $_SESSION['user']['user_id'];
$user_type = $_SESSION['user']['user_type'];

$stmt = $pdo->prepare('SELECT sug_section FROM user WHERE user_id = :user_id');
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_STR);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reminder</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="content">
        <h2>Reminder</h2>
        <div class="login_info">
            <?php if ($user_type === 'suser') : ?>
                <p>You are suggested to register for section <?=htmlspecialchars($user['sug_section'])?>.</p>
            <?php elseif ($user_type === 'lecturer') : ?>
                <p>Your PAK is assigned with section <?=htmlspecialchars($user['sug_section'])?>.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
