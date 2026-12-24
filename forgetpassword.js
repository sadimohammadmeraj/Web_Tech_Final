
const form = document.getElementById("forgotForm");

const email = document.getElementById("email");
const newPassword = document.getElementById("newPassword");
const confirmPassword = document.getElementById("confirmPassword");

const emailError = document.getElementById("emailError");
const newPasswordError = document.getElementById("newPasswordError");
const confirmPasswordError = document.getElementById("confirmPasswordError");

form.addEventListener("submit", function(event) {

    event.preventDefault();

    let valid = true;

    // Clear previous errors
    emailError.textContent = "";
    newPasswordError.textContent = "";
    confirmPasswordError.textContent = "";

    document.querySelectorAll("input").forEach(function(input) {
        input.classList.remove("errorBorder", "successBorder");
    });

    // Email validation
    if (email.value.trim() === "") {

        emailError.textContent = "Email is required";
        email.classList.add("errorBorder");
        valid = false;

    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {

        emailError.textContent = "Enter a valid email";
        email.classList.add("errorBorder");
        valid = false;

    } else {

        email.classList.add("successBorder");

    }

    // New password validation
    if (newPassword.value === "") {

        newPasswordError.textContent = "New password is required";
        newPassword.classList.add("errorBorder");
        valid = false;

    } else if (!/(?=.*[a-zA-Z])(?=.*[0-9]).{8,}/.test(newPassword.value)) {

        newPasswordError.textContent =
            "Password needs 8 characters, 1 letter and 1 number";

        newPassword.classList.add("errorBorder");
        valid = false;

    } else {

        newPassword.classList.add("successBorder");

    }

    // Confirm password validation
    if (confirmPassword.value === "") {

        confirmPasswordError.textContent =
            "Please confirm your new password";

        confirmPassword.classList.add("errorBorder");
        valid = false;

    } else if (newPassword.value !== confirmPassword.value) {

        confirmPasswordError.textContent = "Passwords do not match";

        confirmPassword.classList.add("errorBorder");
        valid = false;

    } else {

        confirmPassword.classList.add("successBorder");

    }

    // Submit form to PHP
    if (valid) {

        form.submit();

    }

});
