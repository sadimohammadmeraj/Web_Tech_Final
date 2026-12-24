
const form = document.getElementById("changePasswordForm");

form.addEventListener("submit", function(event) {

    const email = document.getElementById("email").value.trim();

    const currentPassword =
        document.getElementById("currentPassword").value;

    const newPassword =
        document.getElementById("newPassword").value;

    const confirmPassword =
        document.getElementById("confirmPassword").value;

    let valid = true;

    // Clear previous errors
    document.querySelectorAll(".error").forEach(function(element) {
        element.innerText = "";
    });

    document.querySelectorAll("input").forEach(function(input) {
        input.classList.remove("errorBorder", "successBorder");
    });

    // Display error
    function showError(id, input, message) {

        document.getElementById(id).innerText = message;

        input.classList.add("errorBorder");

        valid = false;
    }

    // Email validation
    if (email === "") {

        showError(
            "emailError",
            document.getElementById("email"),
            "Email is required."
        );

    }
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

        showError(
            "emailError",
            document.getElementById("email"),
            "Enter a valid email."
        );

    }

    // Current password
    if (currentPassword === "") {

        showError(
            "currentPasswordError",
            document.getElementById("currentPassword"),
            "Current password is required."
        );

    }

    // New password
    if (newPassword === "") {

        showError(
            "newPasswordError",
            document.getElementById("newPassword"),
            "New password is required."
        );

    }
    else if (!/(?=.*[a-zA-Z])(?=.*[0-9]).{8,}/.test(newPassword)) {

        showError(
            "newPasswordError",
            document.getElementById("newPassword"),
            "Password needs at least 8 characters, letters and numbers."
        );

    }
    else if (newPassword === currentPassword) {

        showError(
            "newPasswordError",
            document.getElementById("newPassword"),
            "New password must be different from current password."
        );

    }

    // Confirm password
    if (confirmPassword === "") {

        showError(
            "confirmPasswordError",
            document.getElementById("confirmPassword"),
            "Please confirm your password."
        );

    }
    else if (confirmPassword !== newPassword) {

        showError(
            "confirmPasswordError",
            document.getElementById("confirmPassword"),
            "Passwords do not match."
        );

    }

    // Prevent submission only if validation fails
    if (!valid) {

        event.preventDefault();

    }

    // If valid, browser submits the form to PHP.
    // PHP verifies the database and redirects to login.php.

});
