<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" type="text/css" href="register_ui.css">
</head>
<body>
    <div class="container">
        <h4>PINYIN <br>CHALLENGE</br> </h4>
        <h5>Register</h5>
        <?php
        // Define variables for error messages
        $errorMessage = '';

        // Process form submission
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Retrieve form data
            $full_name = $_POST['full_name'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            // Validation: Ensure all fields are filled
            if (empty($full_name) || empty($username) || empty($password) || empty($confirm_password)) {
                $errorMessage = "All fields are required.";
            } elseif ($password !== $confirm_password) { // Validation: Confirm password match
                $errorMessage = "Password and Confirm Password do not match.";
            } else {
                // Load XML file
                $xmlFilePath = 'users.xml';
                $xml = new DOMDocument();
                if (file_exists($xmlFilePath) && filesize($xmlFilePath) > 0) {
                    $xml->load($xmlFilePath);
                } else {
                    // Create a new XML structure if file doesn't exist or empty
                    $xml->appendChild($xml->createElement('users'));
                }

                // Check if username already exists
                $users = $xml->getElementsByTagName("user");
                foreach ($users as $user) {
                    if ($user->getElementsByTagName("username")[0]->nodeValue == $username) {
                        $errorMessage = "Username already exists. Please choose a different one.";
                        break;
                    }
                }

                if (empty($errorMessage)) { // If no error, proceed with registration
                    // Create a new user element
                    $user = $xml->createElement("user");
                    $user->appendChild($xml->createElement("full_name", $full_name));
                    $user->appendChild($xml->createElement("username", $username));
                    $user->appendChild($xml->createElement("password", $password));
                    // Append the new user to the XML structure
                    $xml->documentElement->appendChild($user);
                    // Save XML file
                    $xml->save($xmlFilePath);
                    
                    // Redirect to home.php after successful registration
                    header("Location: login.php");
                    exit(); // Make sure no further code is executed after redirection
                }
            }
        }
        ?>
        <?php if (!empty($errorMessage)) { ?>
            <p style="color: red;"><?php echo $errorMessage; ?></p>
        <?php } ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <input type="text" name="full_name" placeholder="Full Name" required><br><br>
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required><br><br>
            <input type="submit" value="Register">
        </form>
        <p>Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
</body>
</html>
