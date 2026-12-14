<?php include "../control/register_instructor_control.php" ?>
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

    <form class="container" id="instructorForm" action="" method="post" novalidate>
        <h1>Instructor Registration</h1>

        <p class="success"><?php echo $successMsg; ?></p>

        <fieldset>
            <legend>Personal Information</legend>

            <label>Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter name" value="<?php echo htmlspecialchars($name); ?>">
            <span class="error" id="nameError"><?php echo $nameError; ?></span>

            <label>Email:</label>
            <input type="email" id="email" name="email" placeholder="xyz@gmail.com" value="<?php echo htmlspecialchars($email); ?>">
            <span class="error" id="emailError"><?php echo $emailError; ?></span>

            <p class="field-title">Gender:</p>
            <p class="radio-group">
                <input type="radio" name="gender" value="male" class="radio-input" <?php if ($gender == "male") echo "checked"; ?>>Male
                <input type="radio" name="gender" value="female" class="radio-input" <?php if ($gender == "female") echo "checked"; ?>>Female
            </p>
            <span class="error" id="genderError"><?php echo $genderError; ?></span>

            <label>City:</label>
            <select name="city">
                <option value="dhaka" <?php if ($city == "dhaka") echo "selected"; ?>>Dhaka</option>
                <option value="feni" <?php if ($city == "feni") echo "selected"; ?>>Feni</option>
            </select>
            <span class="error" id="cityError"><?php echo $cityError; ?></span>
        </fieldset>

        <fieldset>
            <legend>Account Information</legend>

            <label>Username:</label>
            <input type="text" id="username" name="username" placeholder="Enter username" value="<?php echo htmlspecialchars($username); ?>">
            <span class="error" id="usernameError"><?php echo $usernameError; ?></span>

            <label>Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter password">
            <span class="error" id="passwordError"><?php echo $passwordError; ?></span>

            <label>Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Retype password">
            <span class="error" id="confirm_passwordError"><?php echo $confirmError; ?></span>
        </fieldset>

        <input type="submit" name="submit" value="Register" class="btn">
        <input type="reset" value="Clear" class="btn btn-reset">

        <p class="form-link">Already have an account? <a href="../../commonui/view/login.php" class="text-link">Login</a></p>
    </form>

    <p id="footer">2026 Educore</p>

    <script src="../js/register_instructor.js"></script>
</body>
</html>
