<?php
session_start();

$errorMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Load XML file
    $xml = new DOMDocument();
    $xml->load('users.xml');

    // Check if username and password match
    $users = $xml->getElementsByTagName("user");
    $valid = false;
    foreach ($users as $user) {
        if ($user->getElementsByTagName("username")[0]->nodeValue == $username && 
            $user->getElementsByTagName("password")[0]->nodeValue == $password) {
            $valid = true;
            break;
        }
    }

    if ($valid) {
        $_SESSION['username'] = $username;
        header("Location: home.php"); // Redirect to the home page
        exit(); // Make sure no further code is executed after redirection
    } else {
        $errorMessage = "Invalid username or password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link rel="stylesheet" type="text/css" href="login_ui.css">
</head>
<body>
    <div class="container">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <h2>PINYIN <br>CHALLENGE</br> </h2>
            <h3>Login </h3>
            <?php if (!empty($errorMessage)) { ?>
                <p style="color: red;"><?php echo $errorMessage; ?></p>
            <?php } ?>
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <input type="submit" value="Login">
            <p>Don't have an account? <a href="register.php">Register here</a>.</p>
        </form>
    </div>
</body>
</html>

