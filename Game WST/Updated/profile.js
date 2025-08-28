document.addEventListener("DOMContentLoaded", function () {
    var profileSection = document.getElementById("profile-section");
    var editProfileBtn = document.getElementById("edit-profile-btn");
    var editProfileModal = document.getElementById("edit-profile-modal");
    var closeBtn = document.querySelector(".modal-content.close");
    var userData = <?php echo json_encode($userData); ?>;

    // Show edit profile modal when edit button is clicked
    editProfileBtn.onclick = function () {
        editProfileModal.style.display = "block";
    };

    // Close the edit profile modal when the close button is clicked
    closeBtn.onclick = function () {
        editProfileModal.style.display = "none";
    };

    // Close the edit profile modal when the user clicks outside of it
    window.onclick = function (event) {
        if (event.target == editProfileModal) {
            editProfileModal.style.display = "none";
        }
    };

    // Update profile information when the form is submitted
    document.getElementById("edit-profile-form").onsubmit = function (event) {
        event.preventDefault();
        // Get new user information from the form
        var newUsername = document.getElementById("new-username").value;
        var newEmail = document.getElementById("new-email").value;
        var newPassword = document.getElementById("new-password").value;

        // Update user interface with the new information
        document.getElementById("username").textContent = newUsername || userData.username;
        document.getElementById("email").textContent = newEmail || userData.full_name; // Display full name instead of email
        document.getElementById("password").textContent = newPassword || userData.password;

        // Update user information in the XML file
        var updateXhr = new XMLHttpRequest();
        updateXhr.onreadystatechange = function () {
            if (updateXhr.readyState === XMLHttpRequest.DONE) {
                // Handle the response here
            }
        };
        updateXhr.open("POST", "../php/updateUserProfile.php", true);
        updateXhr.setRequestHeader("Content-Type", "application/json;charset=UTF-8");
        updateXhr.send(JSON.stringify({ username: newUsername, email: newEmail, password: newPassword }));
    };
});
