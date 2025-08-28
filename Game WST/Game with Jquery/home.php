<?php
// Start the session (if not already started)
session_start();

// Check if username is set in the session
if(isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
} else {
    // Redirect to login page or handle the case where username is not set
    // For now, let's set it to an empty string
    $username = '';
}

// Logout functionality
if (isset($_POST['logout'])) {
    // Unset all of the session variables
    $_SESSION = array();

    // Destroy the session
    session_destroy();

    // Redirect to login page
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Game Home</title>
    <link rel="stylesheet" type="text/css" href="home_ui.css">
</head>
<body>
<div class="navigation-bar">
    <div class="left-buttons">
        <form action="how-to-play.html">
            <button type="submit">How to Play</button>
        </form>
        <form action="about.html">
            <button type="submit">About</button>
        </form>
    </div>
    <div class="right-buttons">
        <form action="profile.php" method="get">
            <input type="hidden" name="user_id" value="<?php echo $username; ?>">
            <button type="submit" class="profile-button"></button>
        </form>
        <!-- Logout form -->
        <form method="post">
            <button type="submit" name="logout">Logout</button>
        </form>
    </div>
</div>
<h6>PINYIN <br>CHALLENGE</br></h6>

<div>
    <form action="play_game.php" class="play-game-button">
        <button type="submit">Play Game</button>
    </form>
</div>

<div class="container">
    <div class="statistics">
        <p>Hello, <?php echo $username !== '' ? $username : 'Guest'; ?>!</p>
        <p>Your basic statistics:</p>
        <ul>
            <li>Games Played: <!-- Fetch from database or session variable --></li>
            <li>Wins: <!-- Fetch from database or session variable --></li>
            <li>Losses: <!-- Fetch from database or session variable --></li>
        </ul>
    </div>
</div>

<!-- Modal for How to Play -->
<div id="how-to-play-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>How to Play</h2>
        <p>Welcome to the Guess the Picture game!</p>
        <p>In this game, you will be presented with a picture, and below it, there will be a set of random letters. Your task is to guess the correct word that matches the picture by arranging the letters in the correct order.</p>
        <p>To play the game:</p>
        <ol>
            <li>Drag the letters to the boxes below the picture to form a word that describes the picture.</li>
            <li>If you place the correct letters in the correct order, they will stay in the boxes.</li>
            <li>If you place an incorrect letter or arrange the letters incorrectly, they will revert back to their original position.</li>
            <li>Complete the word to proceed to the next picture.</li>
            <li>You win the game by correctly guessing all the words.</li>
        </ol>
        <p>Enjoy playing and have fun!</p>
    </div>
</div>

<!-- jQuery library -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- JavaScript for modal functionality -->
<script>
    $(document).ready(function() {
        // Get the modal
        var modal = document.getElementById("how-to-play-modal");

        // Get the button that opens the modal
        var btn = document.getElementById("how-to-play-button");

        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close")[0];

        // When the user clicks the button, open the modal 
        btn.onclick = function() {
            modal.style.display = "block";
        }

        // When the user clicks on <span> (x), close the modal
        span.onclick = function() {
            modal.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    });
</script>
</body>
</html>
