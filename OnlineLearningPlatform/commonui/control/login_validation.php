<?php
/*
 * Server-side validation for the common Login form.
 *
 * Rules (same as Lab Task 03 + Final Lab Task 01):
 *   1. Username or email cannot be empty.
 *   2. If an email is given, it must be in a valid email format.
 *   3. If a username is given, it must be at least 5 characters.
 *   4. Password cannot be empty and must be at least 8 characters.
 *   5. A user category must be selected (and must be a known one).
 *
 * Predefined PHP functions used:
 *   isset(), trim(), empty(), str_contains(), filter_var(), strlen(), in_array()
 */

const LOGIN_CATEGORIES = ['student', 'instructor', 'admin', 'moderator'];

function validateLogin(array $input): array
{
    $errors = [];

    $user     = isset($input['username']) ? trim($input['username']) : '';
    $password = isset($input['password']) ? $input['password'] : '';
    $category = isset($input['category']) ? trim($input['category']) : '';

    // Rule 1, 2, 3: username or email
    if (empty($user)) {
        $errors['username'] = 'Username or email cannot be empty';
    } elseif (str_contains($user, '@')) {
        if (filter_var($user, FILTER_VALIDATE_EMAIL) === false) {
            $errors['username'] = 'Enter a valid email (e.g. xyz@gmail.com)';
        }
    } elseif (strlen($user) < 5) {
        $errors['username'] = 'Username must be at least 5 characters';
    }

    // Rule 4: password
    if (empty($password)) {
        $errors['password'] = 'Password cannot be empty';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters';
    }

    // Rule 5: user category
    if (empty($category)) {
        $errors['category'] = 'Please select a user category';
    } elseif (!in_array($category, LOGIN_CATEGORIES, true)) {
        $errors['category'] = 'Invalid user category';
    }

    // Values to show again in the form (never send the password back)
    $old = ['username' => $user, 'category' => $category];

    return [$errors, $old];
}
