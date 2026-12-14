<?php include "../control/login_control.php" ?>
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

    <form class="container" id="loginForm" action="" method="post" novalidate>
        <h1>Login</h1>

        <p class="success"><?php echo $successMsg; ?></p>

        <fieldset>
            <legend>Login Information</legend>

            <label>Username or Email:</label>
            <input type="text" id="username" name="username" placeholder="Enter username or email" value="<?php echo htmlspecialchars($username); ?>">
            <span class="error" id="usernameError"><?php echo $usernameError; ?></span>

            <label>Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter password">
            <span class="error" id="passwordError"><?php echo $passwordError; ?></span>

            <label>User Category:</label>
            <select id="category" name="category">
                <option value="">-- Select category --</option>
                <option value="student" <?php if ($category == "student") echo "selected"; ?>>Student</option>
                <option value="instructor" <?php if ($category == "instructor") echo "selected"; ?>>Instructor</option>
                <option value="admin" <?php if ($category == "admin") echo "selected"; ?>>Admin</option>
                <option value="moderator" <?php if ($category == "moderator") echo "selected"; ?>>Moderator</option>
            </select>
            <span class="error" id="categoryError"><?php echo $categoryError; ?></span>
        </fieldset>

        <input type="submit" name="login" value="Login" class="btn">
        <input type="reset" value="Clear" class="btn btn-reset">

        <p class="form-link"><a href="../../student/view/register_student.html" class="text-link">Student Register</a> | <a href="../../instructor/view/register_instructor.php" class="text-link">Instructor Register</a></p>
    </form>

    <p id="footer">2026 Educore</p>

    <script src="js/login.js"></script>
</body>
</html>
