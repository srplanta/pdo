<?php

// echo "Mehtod: " . $_SERVER["REQUEST_METHOD"] . "<br>";

// 1. session starts? PHP generates a unique, random Session ID and sends it to user's browser as a cookie (PHPSESSID).
// 2. same is saved in web server in $_SESSION (assosiative array)
// 3. upon every new page load, the browser sends that cookie back to the server so PHP can look up and load that specific user's saved $_SESSION data.

session_start();

include "pdo.php";
$message = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username == "" || $password == "") {
        $message = "Please enter your username and password.";
    } else {
        // 1. find user by username
        $sql = "select id, username, password_hash from tbl_users where username=:username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array(":username" => $username));
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. check the password against the stored hash
        if ($user && password_verify($password, $user["password_hash"])) {
            // $message = "Login correct. Welcome, " . $user["username"];
            // welcome user, start new session and redirect to dashboard
            session_regenerate_id(true);    // new ID, old one destroyed
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            header("Location: dashboard.php");
            exit;
        } else {
            $message = "Wrong username OR password.";
        }
    }
}
?>
<!-- ************************************************** -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>

<body>
    <h1>Login</h1>
    <?php if ($message != "") { ?>
    <p><strong><?php echo htmlspecialchars($message); ?></strong>
    </p>
    <?php } ?>

    <form action="login.php" method="post">
        <p>
            <label for="username">Username</label><br>
            <input type="text" id="username" name="username"
                value="<?php echo htmlspecialchars($username); ?>">
        </p>
        <p>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password">
        </p>
        <button type="submit">Log in</button>
    </form>
</body>

</html>