
<?php
$showForm = true;

if (isset($_POST["buttonSubmit"])) {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmpassword = $_POST["confirmpassword"];

    $errors = [];

    if (empty($username)) {
        $errors[] = "Username is required!";
    }

    if (empty($email)) {
        $errors[] = "Email is required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format!";
    }

    if (empty($password)) {
        $errors[] = "Password is required!";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters!";
    }

    if ($password !== $confirmpassword) {
        $errors[] = "Passwords do not match!";
    }

    if (!empty($errors)) {

        echo "<h2 style='color:red;'>Registration Failed!</h2>";

        foreach ($errors as $error) {
            echo "<p style='color:red;'>* " . htmlspecialchars($error) . "</p>";
        }

    } else {

        $showForm = false;

        echo "<h2 style='color:green;'>Registration Successful!</h2>";
        echo "Welcome, " . htmlspecialchars($username) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Password: " . htmlspecialchars($password) . "<br>";
        echo "Confirm Password: " . htmlspecialchars($confirmpassword) . "<br>";
    }
}
?>

<?php if ($showForm) { ?>

<form style="border: 4px solid blue; padding: 20px; width: 300px; height: 350px; margin: auto;"
      action="form.php" method="post">

    <div style="font-size: 10px; text-align: right;">Login</div>

    <div style="font-size: 30px; text-align: center;">Registration</div>

    <label>Username*</label><br>
    <input type="text" name="username" placeholder="name"
           style="margin-bottom: 8px; padding: 10px; width: 100%;" required><br>

    <label>E-mail*</label><br>
    <input type="text" name="email" placeholder="Enter e-mail"
           style="margin-bottom: 8px; padding: 10px; width: 100%;" required><br>

    <label>Password*</label><br>
    <input type="password" name="password" placeholder="Enter password"
           style="margin-bottom: 8px; padding: 10px; width: 100%;" required><br>

    <label>Confirm Password*</label><br>
    <input type="password" name="confirmpassword" placeholder="Confirm password"
           style="margin-bottom: 8px; padding: 10px; width: 100%;" required><br>

    <button type="submit" name="buttonSubmit" value="Submit"
            style="background-color: #1e86d5; width: 100%; padding: 10px 20px; border: none; cursor: pointer;">
        Submit
    </button>

</form>

<?php } ?>
