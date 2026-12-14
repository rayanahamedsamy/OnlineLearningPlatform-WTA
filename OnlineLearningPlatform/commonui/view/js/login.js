let form = document.getElementById("loginForm");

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

    // Username or email (same rules as PHP: not empty, valid email OR min 5 characters)
    let usernameInput = document.getElementById("username");
    let usernameError = document.getElementById("usernameError");
    let user = usernameInput.value.trim();
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (user === "") {
        showError(usernameInput, usernameError, "Username or email cannot be empty");
        isValid = false;
    } else if (user.includes("@") && !emailPattern.test(user)) {
        showError(usernameInput, usernameError, "Enter a valid email (e.g. xyz@gmail.com)");
        isValid = false;
    } else if (!user.includes("@") && user.length < 5) {
        showError(usernameInput, usernameError, "Username must be at least 5 characters");
        isValid = false;
    } else {
        showOk(usernameInput, usernameError);
    }

    // Password (not empty, at least 8 characters)
    let passwordInput = document.getElementById("password");
    let passwordError = document.getElementById("passwordError");
    if (passwordInput.value === "") {
        showError(passwordInput, passwordError, "Password cannot be empty");
        isValid = false;
    } else if (passwordInput.value.length < 8) {
        showError(passwordInput, passwordError, "Password must be at least 8 characters");
        isValid = false;
    } else {
        showOk(passwordInput, passwordError);
    }

    // User category must be selected
    let categoryInput = document.getElementById("category");
    let categoryError = document.getElementById("categoryError");
    if (categoryInput.value === "") {
        showError(categoryInput, categoryError, "Please select a user category");
        isValid = false;
    } else {
        showOk(categoryInput, categoryError);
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
