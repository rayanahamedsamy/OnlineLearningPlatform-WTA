<?php
/*
 * Server-side validation for the Instructor Registration form.
 *
 * Instructor rules (kept from Lab Task 03):
 *   1. Name cannot be empty.
 *   2. Email must be in a valid format.
 *   3. A gender must be selected.
 *   4. Username must be at least 5 characters.
 *   5. Password must be at least 8 characters.
 *   6. Confirm Password must match Password.
 *   (+ City must be one of the listed cities - server-side safety check)
 *
 * Predefined PHP functions used:
 *   isset(), trim(), empty(), filter_var(), in_array(), strlen(), strcmp()
 */

const INSTRUCTOR_GENDERS = ['male', 'female'];
const INSTRUCTOR_CITIES  = ['dhaka', 'feni'];

function validateInstructorRegistration(array $input): array
{
    $errors = [];

    $name     = isset($input['name']) ? trim($input['name']) : '';
    $email    = isset($input['email']) ? trim($input['email']) : '';
    $gender   = isset($input['gender']) ? $input['gender'] : '';
    $city     = isset($input['city']) ? $input['city'] : '';
    $username = isset($input['username']) ? trim($input['username']) : '';
    $password = isset($input['password']) ? $input['password'] : '';
    $confirm  = isset($input['confirm_password']) ? $input['confirm_password'] : '';

    // Rule 1: name cannot be empty
    if (empty($name)) {
        $errors['name'] = 'Name cannot be empty';
    }

    // Rule 2: valid email
    if (empty($email)) {
        $errors['email'] = 'Email cannot be empty';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email';
    }

    // Rule 3: gender selected
    if (!isset($input['gender']) || !in_array($gender, INSTRUCTOR_GENDERS, true)) {
        $errors['gender'] = 'Select a gender';
    }

    // City must be one of the options in the list
    if (!in_array($city, INSTRUCTOR_CITIES, true)) {
        $errors['city'] = 'Select a valid city';
    }

    // Rule 4: username at least 5 characters
    if (strlen($username) < 5) {
        $errors['username'] = 'Username must be at least 5 characters';
    }

    // Rule 5: password at least 8 characters
    if (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters';
    }

    // Rule 6: confirm password must match
    if (empty($confirm) || strcmp($password, $confirm) !== 0) {
        $errors['confirm_password'] = 'Passwords do not match';
    }

    $old = [
        'name'     => $name,
        'email'    => $email,
        'gender'   => $gender,
        'city'     => $city,
        'username' => $username,
    ];

    return [$errors, $old];
}
