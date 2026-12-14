<?php
/*
 * Instructor Registration form - PHP server-side validation
 *
 * Rules (same as Lab Task 03):
 *   1. Name cannot be empty.
 *   2. Email must be in a valid format.
 *   3. A gender must be selected.
 *   4. Username must be at least 5 characters.
 *   5. Password must be at least 8 characters.
 *   6. Confirm Password must match Password.
 *   (+ City must be one of the listed cities)
 *
 * Predefined PHP functions used:
 *   isset(), trim(), empty(), filter_var(), in_array(), strlen(), strcmp()
 */

$nameError = $emailError = $genderError = $cityError = $usernameError =
$passwordError = $confirmError = $successMsg = $hasError = "";
$name = $email = $gender = $city = $username = "";

if (isset($_POST["submit"])) {

    $name     = trim($_POST["name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $gender   = $_POST["gender"] ?? "";
    $city     = $_POST["city"] ?? "";
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm_password"] ?? "";

    // Rule 1: name
    if (empty($name)) {
        $nameError = "Name cannot be empty";
        $hasError = 1;
    }

    // Rule 2: email
    if (empty($email)) {
        $emailError = "Email cannot be empty";
        $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email";
        $hasError = 1;
    }

    // Rule 3: gender
    if (empty($gender)) {
        $genderError = "Select a gender";
        $hasError = 1;
    } elseif (!in_array($gender, ["male", "female"], true)) {
        $genderError = "Invalid gender selection";
        $hasError = 1;
    }

    // City must be one of the listed cities
    if (!in_array($city, ["dhaka", "feni"], true)) {
        $cityError = "Select a valid city";
        $hasError = 1;
    }

    // Rule 4: username
    if (strlen($username) < 5) {
        $usernameError = "Username must be at least 5 characters";
        $hasError = 1;
    }

    // Rule 5: password
    if (strlen($password) < 8) {
        $passwordError = "Password must be at least 8 characters";
        $hasError = 1;
    }

    // Rule 6: confirm password
    if (empty($confirm) || strcmp($password, $confirm) !== 0) {
        $confirmError = "Passwords do not match";
        $hasError = 1;
    }

    if (empty($hasError)) {
        $successMsg = "Registration successful! You can now log in.";
        $name = $email = $gender = $city = $username = "";
    }
}
?>
