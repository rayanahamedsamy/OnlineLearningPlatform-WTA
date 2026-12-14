<?php
/*
 * Login form - PHP server-side validation
 *
 * Rules:
 *   1. Username or email cannot be empty.
 *   2. If an email is given, it must be in a valid email format.
 *   3. If a username is given, it must be at least 5 characters.
 *   4. Password cannot be empty and must be at least 8 characters.
 *   5. A user category must be selected.
 *
 * Predefined PHP functions used:
 *   isset(), trim(), empty(), str_contains(), filter_var(), strlen(), in_array()
 */

$usernameError = $passwordError = $categoryError = $successMsg = $hasError = "";
$username = $category = "";

if (isset($_POST["login"])) {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $category = $_POST["category"] ?? "";

    // Rule 1, 2, 3: username or email
    if (empty($username)) {
        $usernameError = "Username or email cannot be empty";
        $hasError = 1;
    } elseif (str_contains($username, "@")) {
        if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $usernameError = "Enter a valid email (e.g. xyz@gmail.com)";
            $hasError = 1;
        }
    } elseif (strlen($username) < 5) {
        $usernameError = "Username must be at least 5 characters";
        $hasError = 1;
    }

    // Rule 4: password
    if (empty($password)) {
        $passwordError = "Password cannot be empty";
        $hasError = 1;
    } elseif (strlen($password) < 8) {
        $passwordError = "Password must be at least 8 characters";
        $hasError = 1;
    }

    // Rule 5: user category
    if (empty($category)) {
        $categoryError = "Please select a user category";
        $hasError = 1;
    } elseif (!in_array($category, ["student", "instructor", "admin", "moderator"], true)) {
        $categoryError = "Invalid user category";
        $hasError = 1;
    }

    if (empty($hasError)) {
        $successMsg = "Login successful as " . ucfirst($category) . "!";
        $username = $category = "";
    }
}
?>
