
const form = document.getElementById("registrationForm");

form.addEventListener("submit", function(event) {

    event.preventDefault();

    let valid = true;

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const group = document.getElementById("group").value;
    const hsc = document.getElementById("hsc").value;
    const ssc = document.getElementById("ssc").value;

    const gender = document.querySelector(
        'input[name="gender"]:checked'
    );

    const nameInput = document.getElementById("name");
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const groupInput = document.getElementById("group");
    const hscInput = document.getElementById("hsc");
    const sscInput = document.getElementById("ssc");

    function showError(id, input, message) {

        document.getElementById(id).innerText = message;

        input.classList.add("errorBorder");
        input.classList.remove("successBorder");

        valid = false;
    }

    function showSuccess(id, input) {

        document.getElementById(id).innerText = "";

        input.classList.remove("errorBorder");
        input.classList.add("successBorder");
    }

    // Name validation

    if (name === "") {
        showError("nameError", nameInput, "Name is required");
    }
    else if (!/^[a-zA-Z ]+$/.test(name)) {
        showError("nameError", nameInput, "Enter a valid name");
    }
    else {
        showSuccess("nameError", nameInput);
    }

    // Email validation

    if (email === "") {
        showError("emailError", emailInput, "Email is required");
    }
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showError("emailError", emailInput, "Enter a valid email");
    }
    else {
        showSuccess("emailError", emailInput);
    }

    // Password validation

    if (password === "") {
        showError(
            "passwordError",
            passwordInput,
            "Password is required"
        );
    }
    else if (!/(?=.*[a-zA-Z])(?=.*[0-9]).{8,}/.test(password)) {
        showError(
            "passwordError",
            passwordInput,
            "Password needs 8 characters, 1 letter and 1 number"
        );
    }
    else {
        showSuccess("passwordError", passwordInput);
    }

    // Gender validation

    const genderError = document.getElementById("genderError");

    if (!gender) {
        genderError.innerText = "Please select your gender";
        valid = false;
    }
    else {
        genderError.innerText = "";
    }

    // Group validation

    if (group === "") {
        showError(
            "groupError",
            groupInput,
            "Please select your group"
        );
    }
    else {
        showSuccess("groupError", groupInput);
    }

    // HSC GPA validation

    if (hsc === "") {
        showError("hscError", hscInput, "HSC GPA is required");
    }
    else if (
        !Number.isFinite(Number(hsc)) ||
        Number(hsc) < 0 ||
        Number(hsc) > 5 ||
        !/^\d+(\.\d{1,2})?$/.test(hsc)
    ) {
        showError(
            "hscError",
            hscInput,
            "GPA must be between 0 and 5"
        );
    }
    else {
        showSuccess("hscError", hscInput);
    }

    // SSC GPA validation

    if (ssc === "") {
        showError("sscError", sscInput, "SSC GPA is required");
    }
    else if (
        !Number.isFinite(Number(ssc)) ||
        Number(ssc) < 0 ||
        Number(ssc) > 5 ||
        !/^\d+(\.\d{1,2})?$/.test(ssc)
    ) {
        showError(
            "sscError",
            sscInput,
            "GPA must be between 0 and 5"
        );
    }
    else {
        showSuccess("sscError", sscInput);
    }

    // Submit to PHP if everything is valid

    if (valid) {
        form.submit();
    }

});
