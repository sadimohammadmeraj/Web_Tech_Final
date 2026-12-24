
<?php
session_start();

require_once "db_connect.php";

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $newPassword = $_POST["newPassword"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    // Check empty fields
    if (empty($email) || empty($newPassword) || empty($confirmPassword)) {

        $error = "Please fill in all fields.";

    }

    // Check email format
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    }

    // Check password match
    elseif ($newPassword !== $confirmPassword) {

        $error = "New passwords do not match.";

    }

    // Check password strength
    elseif (!preg_match('/(?=.*[a-zA-Z])(?=.*[0-9]).{8,}/', $newPassword)) {

        $error = "Password needs at least 8 characters, 1 letter and 1 number.";

    }

    else {

        // Find email in Users table
        $stmt = $conn->prepare(
            "SELECT UserID FROM Users WHERE Email = ?"
        );

        if ($stmt) {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();

            // Email found
            if ($result && $result->num_rows === 1) {

                $user = $result->fetch_assoc();

                // Hash new password
                $newHashedPassword = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                // Update database password
                $update = $conn->prepare(
                    "UPDATE Users SET Password = ? WHERE UserID = ?"
                );

                if ($update) {

                    $update->bind_param(
                        "si",
                        $newHashedPassword,
                        $user["UserID"]
                    );

                    if ($update->execute()) {

                        $update->close();
                        $stmt->close();

                        // IMPORTANT: Redirect to login.php
                        header("Location: login.php?reset=success");
                        exit();

                    } else {

                        $error = "Password update failed.";

                        $update->close();

                    }

                } else {

                    $error = "Database update query failed.";

                }

            } else {

                $error = "Email does not match. Please enter your registered email.";

            }

            $stmt->close();

        } else {

            $error = "Database query failed.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password</title>

    <link rel="stylesheet" href="forgetpassword.css">

</head>

<body>

    <div class="container">

        <h1>Reset Password</h1>

        <!-- Display error -->
        <?php if (!empty($error)) { ?>

            <p class="error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </p>

        <?php } ?>

        <form id="forgotForm" action="forget_password.php" method="POST" novalidate>

            <!-- Email -->
            <div class="form-group">

                <label for="email">Email:</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your registered email"
                    value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                >

                <span class="error" id="emailError"></span>

            </div>

            <!-- New Password -->
            <div class="form-group">

                <label for="newPassword">New Password:</label>

                <input
                    type="password"
                    id="newPassword"
                    name="newPassword"
                    placeholder="Enter your new password"
                >

                <span class="error" id="newPasswordError"></span>

            </div>

            <!-- Confirm Password -->
            <div class="form-group">

                <label for="confirmPassword">Confirm New Password:</label>

                <input
                    type="password"
                    id="confirmPassword"
                    name="confirmPassword"
                    placeholder="Confirm your new password"
                >

                <span class="error" id="confirmPasswordError"></span>

            </div>

            <button type="submit">Reset Password</button>

            <a href="login.php" class="back-button">
                Back to Login
            </a>

        </form>

    </div>

    <script src="forgetpassword.js"></script>

</body>
</html>
