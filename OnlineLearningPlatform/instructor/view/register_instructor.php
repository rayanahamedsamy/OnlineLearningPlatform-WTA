<?php
require_once __DIR__ . '/../control/register_instructor_validation.php';

$errors  = [];
$old     = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $old] = validateInstructorRegistration($_POST);

    if (empty($errors)) {
        $success = 'Registration successful! You can now log in.';
        $old = [];
    }
}

// Small view helpers
function old($key) {
    global $old;
    return htmlspecialchars($old[$key] ?? '', ENT_QUOTES);
}
function errorSpan($key, $defaultMessage) {
    global $errors;
    $id = $key . 'Error';
    if (isset($errors[$key])) {
        echo '<span class="error" id="' . $id . '" style="display:block">' . htmlspecialchars($errors[$key]) . '</span>';
    } else {
        echo '<span class="error" id="' . $id . '">' . $defaultMessage . '</span>';
    }
}
function checked($key, $value) {
    global $old;
    return (($old[$key] ?? '') === $value) ? 'checked' : '';
}
function selected($key, $value) {
    global $old;
    return (($old[$key] ?? '') === $value) ? 'selected' : '';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Instructor Registration</title>
    <link rel="stylesheet" href="../css/register_instructor.css">
</head>
<body>

    <ul id="main-header">
        <li class="logo"><img src="../../commonui/imgs/EducoreLogo.png" class="logo-img">Educore</li>
        <li><a href="../../commonui/view/hompage.html" class="nav-link">Home</a></li>
        <li><a href="../../commonui/view/login.php" class="nav-link">Login</a></li>
        <li><a href="../../student/view/register_student.html" class="nav-link">Student Register</a></li>
        <li><a href="register_instructor.php" class="nav-link active">Instructor Register</a></li>
    </ul>

    <form class="container" id="instructorForm" method="post" action="" novalidate>
        <h1>Instructor Registration</h1>

        <?php if ($success): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <fieldset>
            <legend>Personal Information</legend>

            <label>Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter name" value="<?= old('name') ?>" required>
            <?php errorSpan('name', 'Name cannot be empty'); ?>

            <label>Email:</label>
            <input type="email" id="email" name="email" placeholder="xyz@gmail.com" value="<?= old('email') ?>" required>
            <?php errorSpan('email', 'Enter a valid email'); ?>

            <p class="field-title">Gender:</p>
            <p class="radio-group">
                <input type="radio" name="gender" value="male" class="radio-input" <?= checked('gender', 'male') ?> required>Male
                <input type="radio" name="gender" value="female" class="radio-input" <?= checked('gender', 'female') ?>>Female
            </p>
            <?php errorSpan('gender', 'Select a gender'); ?>

            <label>City:</label>
            <select name="city">
                <option value="dhaka" <?= selected('city', 'dhaka') ?>>Dhaka</option>
                <option value="feni" <?= selected('city', 'feni') ?>>Feni</option>
            </select>
            <?php errorSpan('city', 'Select a valid city'); ?>
        </fieldset>

        <fieldset>
            <legend>Account Information</legend>

            <label>Username:</label>
            <input type="text" id="username" name="username" placeholder="Enter username" value="<?= old('username') ?>" required>
            <?php errorSpan('username', 'Username must be at least 5 characters'); ?>

            <label>Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter password" required>
            <?php errorSpan('password', 'Password must be at least 8 characters'); ?>

            <label>Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Retype password" required>
            <?php errorSpan('confirm_password', 'Passwords do not match'); ?>
        </fieldset>

        <input type="submit" value="Register" class="btn">
        <input type="reset" value="Clear" class="btn btn-reset">

        <p class="form-link">Already have an account? <a href="../../commonui/view/login.php" class="text-link">Login</a></p>
    </form>

    <p id="footer">2026 Educore</p>

    <script src="../js/register_instructor.js"></script>
</body>
</html>
