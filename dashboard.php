<?php
session_start();

// protect the page: no login, no entry
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!-- ****************************************************** -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard</title>
</head>

<body>
    <h1>Dashboard</h1>
    <p>Welcome
        <?php echo htmlspecialchars($_SESSION["username"]); ?>
    </p>
    <p><a href="logout.php">Log Out</a></p>
</body>

</html>