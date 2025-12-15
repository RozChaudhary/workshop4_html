<?php
$name = $email = "";
$errors = [];
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    
    if (empty($name)) {
        $errors["name"] = "Name is required.";
    }

    if (empty($email)) {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email address.";
    }

    if (empty($password)) {
        $errors["password"] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters.";
    } elseif (!preg_match("/[\W]/", $password)) {
        $errors["password"] = "Password must contain a special character.";
    }

    if ($password !== $confirmPassword) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    if (empty($errors)) {
        $jsonFile = "users.json";

        if (!file_exists($jsonFile)) {
            $errors["file"] = "JSON file not found.";
        } else {
            $jsonData = file_get_contents($jsonFile);
            $usersArray = json_decode($jsonData, true);

            if ($usersArray === null) {
                $errors["file"] = "Error reading JSON file.";
            } else {

                // Hash password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // New user record
                $newUser = [
                    "name" => $name,
                    "email" => $email,
                    "password" => $hashedPassword
                ];

                // Add user
                $usersArray[] = $newUser;

                // Write back to JSON
                if (file_put_contents($jsonFile, json_encode($usersArray, JSON_PRETTY_PRINT))) {
                    $successMessage = "Registration successful!";
                    $name = $email = "";
                } else {
                    $errors["file"] = "Could not write to JSON file.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel = "Stylesheet" href="style.css">

    
</head>

<body>

<div class="registration-container">
    <h2>User Registration</h2>

    <?php if ($successMessage): ?>
        <div class="success"><?php echo $successMessage; ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <div class="error"><?php echo $errors["name"] ?? ""; ?></div>

        <label>Email</label>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <div class="error"><?php echo $errors["email"] ?? ""; ?></div>

        <label>Password</label>
        <div class="password-wrapper">
            <input type="password" id="password" name="password">
            <span class="toggle" onclick="togglePassword('password', this)">Show</span>
        </div>
        <div class="error"><?php echo $errors["password"] ?? ""; ?></div>

        <label>Confirm Password</label>
        <div class="password-wrapper">
            <input type="password" id="confirm_password" name="confirm_password">
            <span class="toggle" onclick="togglePassword('confirm_password', this)">Show</span>
        </div>
        <div class="error"><?php echo $errors["confirm_password"] ?? ""; ?></div>

        <div class="error"><?php echo $errors["file"] ?? ""; ?></div>

        <button type="submit">Register</button>
    </form>
</div>

<script>
function togglePassword(fieldId, toggleElement) {
    const input = document.getElementById(fieldId);

    if (input.type === "password") {
        input.type = "text";
        toggleElement.textContent = "Hide";
    } else {
        input.type = "password";
        toggleElement.textContent = "Show";
    }
}
</script>

</body>
</html>



