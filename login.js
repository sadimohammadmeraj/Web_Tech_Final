
const loginForm = document.getElementById("loginForm");

loginForm.addEventListener("submit", function(event) {

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    const emailError = document.getElementById("emailError");
    const passwordError = document.getElementById("passwordError");

    emailError.textContent = "";
    passwordError.textContent = "";

    let valid = true;

    // Email validation
    if (email === "") {

        emailError.textContent = "Email is required!";
        valid = false;

    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

        emailError.textContent = "Enter a valid email!";
        valid = false;

    }

    // Password validation
    if (password === "") {

        passwordError.textContent = "Password is required!";
        valid = false;

    }

    if (!valid) {
        event.preventDefault();
    }

});

// Forgot Password Navigation
document.getElementById("forgotBtn").addEventListener("click", function() {

    window.location.href = "forget_password.php";

});
