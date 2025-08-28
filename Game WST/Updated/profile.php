<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    http_response_code(401); // Unauthorized
    exit('Error: User not authenticated');
}

// Define constants for XML file path and error messages
const XML_FILE_PATH = 'users.xml';
const ERROR_USER_NOT_FOUND = 'Error: User not found';
const ERROR_LOADING_XML = 'Error: Unable to load user data';

// Load users.xml
$xml = simplexml_load_file(XML_FILE_PATH);
if ($xml === false) {
    http_response_code(500); // Internal Server Error
    exit(ERROR_LOADING_XML);
}

$username = $_SESSION['username'];

// Retrieve user data
$userData = null;
foreach ($xml->user as $user) {
    if ((string)$user->username === $username) {
        $userData = [
            'username' => (string)$user->username,
            'full_name' => (string)$user->full_name,
        ];
        break;
    }
}

if (!$userData) {
    http_response_code(404); // Not Found
    exit(ERROR_USER_NOT_FOUND);
}

// Echo user data as JavaScript object
echo "<script> var userData = " . json_encode($userData) . ";</script>";
?>

<!DOCTYPE html>
<html>
<link rel="stylesheet" type="text/css" href="profile.css">
<head>
    <title>Edit Profile</title>
</head>
<body>
<div id="profile-section">
    <h1>User Profile</h1>
    <label for="username">Username:</label>
    <span id="username"><?php echo $userData['username']; ?></span><br>
    <label for="full-name">Full Name:</label>
    <span id="full-name"><?php echo $userData['full_name']; ?></span><br>
    <label for="password">Password:</label>
    <span id="password">••••••••</span><br>

    <!-- Edit profile button redirects to edit_profile.php -->
    <button id="edit-profile-btn"><a href="edit_profile.php">Edit Profile</a></button>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        var userData = <?php echo json_encode($userData); ?>;
        var profileSection = document.getElementById("profile-section");
        var editProfileBtn = document.getElementById("edit-profile-btn");

        // Update profile information when the form is submitted
        document.getElementById("edit-profile-form").addEventListener("submit", function (event) {
            event.preventDefault();
            // Get new user information from the form
            var newUsername = document.getElementById("new-username").value;
            var newFullName = document.getElementById("new-full-name").value;
            var newPassword = document.getElementById("new-password").value;

            // Update user interface with the new information
            document.getElementById("username").textContent = newUsername || userData.username;
            document.getElementById("full-name").textContent = newFullName || userData.full_name;
            document.getElementById("password").textContent = newPassword || '••••••••';

            // Update user information in the XML file
            var updateXhr = new XMLHttpRequest();
            updateXhr.onreadystatechange = function () {
                if (updateXhr.readyState === XMLHttpRequest.DONE) {
                    // Handle the response here
                }
            };
            updateXhr.open("POST", "../php/updateUserProfile.php", true);
            updateXhr.setRequestHeader("Content-Type", "application/json;charset=UTF-8");
            updateXhr.send(JSON.stringify({ username: newUsername, full_name: newFullName, password: newPassword }));
        });
    });
</script>
<p>Go back to <a href="home.php">Home</a>.</p>
</body>
</html>
