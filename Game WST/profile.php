<?php
session_start();

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $userData = [];

    // Define the path to the XML file (relative to the current directory)
    $xmlFilePath = 'users.xml';

    // Load users.xml
    $xml = simplexml_load_file($xmlFilePath);
    if ($xml === false) {
        // Error loading XML file
        http_response_code(500); // Internal Server Error
        exit('Error: Unable to load user data');
    }

    // Find the user in the XML data
    $userNode = $xml->xpath("//user[username='$username']")[0];
    if (!$userNode) {
        // User not found
        http_response_code(404); // Not Found
        exit('Error: User not found');
    }

    // Extract user data
    $userData['full_name'] = (string) $userNode->full_name;
    $userData['username'] = (string) $userNode->username;
    $userData['password'] = (string) $userNode->password; // Include password field

    // Return user data as JSON
    header('Content-Type: application/json');
    echo json_encode($userData);
} else {
    // User not logged in
    http_response_code(401); // Unauthorized
    exit('Error: User not authenticated');
}
?>
