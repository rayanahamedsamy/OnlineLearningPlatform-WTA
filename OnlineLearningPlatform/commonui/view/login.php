<?php
require_once __DIR__ . '/../control/login_validation.php';

$errors  = [];
$old     = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errors, $old] = validateLogin($_POST);

    if (empty($errors)) {
        $success = 'Login successful as ' . ucfirst($old['category']) . '!';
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
function selected($key, $value) {
    global $old;
    return (($old[$key] ?? '') === $value) ? 'selected' : '';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

    <ul id="main-header">
        <li class="logo"><img src="../imgs/EducoreLogo.png" class="logo-img">Educore</li>
        <li><a href="hompage.html" class="nav-link">Home</a></li>
        <li><a href="login.php" class="nav-link active">Login</a></li>
        <li><a href="../../student/view/register_student.html" class="nav-link">Student Register</a></li>
        <li><a href="../../instructor/view/register_instructor.php" class="nav-link">Instructor Register</a></li>
    </ul>

    <form class="container" id="loginForm" method="post" action="" novalidate>
        <h1>Login</h1>

        <?php if ($success): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <fieldset>
            <legend>Login Information</legend>

            <label>Username or Email:</label>
            <input type="text" id="username" name="username" placeholder="Enter username or email" value="<?= old('username') ?>" required>
            <?php errorSpan('username', 'Enter a username (min 5 characters) or a valid email'); ?>

            <label>Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter password" required>
            <?php errorSpan('password', 'Password must be at least 8 characters'); ?>

            <label>User Category:</label>
            <select id="category" name="category" required>
                <option value="">-- Select category --</option>
                <option value="student" <?= selected('category', 'student') ?>>Student</option>
                <option value="instructor" <?= selected('category', 'instructor') ?>>Instructor</option>
                <option value="admin" <?= selected('category', 'admin') ?>>Admin</option>
                <option value="moderator" <?= selected('category', 'moderator') ?>>Moderator</option>
            </select>
            <?php errorSpan('category', 'Please select a user category'); ?>
        </fieldset>

        <input type="submit" value="Login" class="btn">
        <input type="reset" value="Clear" class="btn btn-reset">

        <p class="form-link"><a href="../../student/view/register_student.html" class="text-link">Student Register</a> | <a href="../../instructor/view/register_instructor.php" class="text-link">Instructor Register</a></p>
    </form>

    <p id="footer">2026 Educore</p>

    <script src="js/login.js"></script>
</body>
</html>
