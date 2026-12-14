let form = document.getElementById("instructorForm");

function showError(input, errorBox, message) {
    if (input) input.style.border = "2px solid red";
    errorBox.textContent = message;
    errorBox.style.display = "block";
}

function showOk(input, errorBox) {
    if (input) input.style.border = "1px solid green";
    errorBox.style.display = "none";
}

function validateForm(event) {
    let isValid = true;

    // Name must not be empty
    let nameInput = document.getElementById("name");
    let nameError = document.getElementById("nameError");
    if (nameInput.value.trim() === "") {
        showError(nameInput, nameError, "Name cannot be empty");
        isValid = false;
    } else {
        showOk(nameInput, nameError);
    }

    // Email (same check as PHP filter_var(): something@something.something)
    let emailInput = document.getElementById("email");
    let emailError = document.getElementById("emailError");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
        showError(emailInput, emailError, "Enter a valid email");
        isValid = false;
    } else {
        showOk(emailInput, emailError);
    }

    // Gender (one radio must be selected)
    let genderError = document.getElementById("genderError");
    if (!document.querySelector("input[name='gender']:checked")) {
        showError(null, genderError, "Select a gender");
        isValid = false;
    } else {
        showOk(null, genderError);
    }

    // Username (at least 5 characters)
    let usernameInput = document.getElementById("username");
    let usernameError = document.getElementById("usernameError");
    if (usernameInput.value.trim().length < 5) {
        showError(usernameInput, usernameError, "Username must be at least 5 characters");
        isValid = false;
    } else {
        showOk(usernameInput, usernameError);
    }

    // Password (at least 8 characters)
    let passwordInput = document.getElementById("password");
    let passwordError = document.getElementById("passwordError");
    if (passwordInput.value.length < 8) {
        showError(passwordInput, passwordError, "Password must be at least 8 characters");
        isValid = false;
    } else {
        showOk(passwordInput, passwordError);
    }

    // Confirm Password must match Password
    let confirmInput = document.getElementById("confirm_password");
    let confirmError = document.getElementById("confirm_passwordError");
    if (confirmInput.value === "" || confirmInput.value !== passwordInput.value) {
        showError(confirmInput, confirmError, "Passwords do not match");
        isValid = false;
    } else {
        showOk(confirmInput, confirmError);
    }

    // Invalid: stop here. Valid: let the form go to PHP for server-side validation.
    if (!isValid) {
        event.preventDefault();
        return false;
    }
    return true;
}

form.addEventListener("submit", validateForm);

// Hide a field's error while the user corrects it
function clearError(event) {
    let errorBox = document.getElementById(event.target.name + "Error");
    if (errorBox) {
        errorBox.style.display = "none";
    }
    event.target.style.border = "";
}
form.addEventListener("input", clearError);
form.addEventListener("change", clearError);

// Clear button: hide all errors and borders
form.addEventListener("reset", function () {
    document.querySelectorAll(".error").forEach((errorBox) => {
        errorBox.style.display = "none";
    });
    form.querySelectorAll("input, select").forEach((field) => {
        field.style.border = "";
    });
});
