
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "db_connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $currentPassword = $_POST["currentPassword"] ?? "";
    $newPassword = $_POST["newPassword"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    // STEP 1: Validate empty fields
    if (
        empty($email) ||
        empty($currentPassword) ||
        empty($newPassword) ||
        empty($confirmPassword)
    ) {

        $error = "Please fill in all fields.";

    }

    // STEP 2: Validate email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email.";

    }

    // STEP 3: Check password confirmation
    elseif ($newPassword !== $confirmPassword) {

        $error = "New passwords do not match.";

    }

    // STEP 4: Check password strength
    elseif (!preg_match('/(?=.*[a-zA-Z])(?=.*[0-9]).{8,}/', $newPassword)) {

        $error = "Password must contain at least 8 characters, letters and numbers.";

    }

    // STEP 5: New password must be different
    elseif ($newPassword === $currentPassword) {

        $error = "New password must be different from current password.";

    }

    else {

        // STEP 6: Find email in database
        $stmt = $conn->prepare(
            "SELECT UserID, Password FROM Users WHERE Email = ?"
        );

        if (!$stmt) {

            $error = "Database query failed: " . $conn->error;

        } else {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();

            // STEP 7: Check email exists
            if ($result && $result->num_rows === 1) {

                $user = $result->fetch_assoc();

                // STEP 8: Verify current password
                if (password_verify($currentPassword, $user["Password"])) {

                    // STEP 9: Hash new password
                    $hashedPassword = password_hash(
                        $newPassword,
                        PASSWORD_DEFAULT
                    );

                    // STEP 10: Update database
                    $update = $conn->prepare(
                        "UPDATE Users SET Password = ? WHERE UserID = ?"
                    );

                    if (!$update) {

                        $error = "Update query failed: " . $conn->error;

                    } else {

                        $update->bind_param(
                            "si",
                            $hashedPassword,
                            $user["UserID"]
                        );

                        // STEP 11: Execute update
                        if ($update->execute()) {

                            // Confirm that a row was changed
                            if ($update->affected_rows === 1) {

                                $update->close();
                                $stmt->close();
                                $conn->close();

                                // STEP 12: Redirect to login
                                header("Location: login.php?changed=success");
                                exit();

                            } else {

                                $error = "Password was not changed. Please try a different password.";

                            }

                        } else {

                            $error = "Password update failed: " . $update->error;

                        }

                        $update->close();
                    }

                } else {

                    $error = "Incorrect current password.";

                }

            } else {

                $error = "Email does not exist in database.";

            }

            $stmt->close();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Change Password</title>

    <link rel="stylesheet" href="changePassword.css">

</head>

<body>

    <div class="container">

        <h1>Change Password</h1>

        <!-- PHP Error Message -->
        <?php if (!empty($error)) { ?>

            <p style="color:#ff6b6b; text-align:center; margin-bottom:15px;">

                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>

            </p>

        <?php } ?>

        <form id="changePasswordForm" method="POST"
              action="changePassword.php" novalidate>

            <!-- Email -->
            <div class="form-group">

                <label for="email">Email:</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your registered email"
                    value="<?php echo htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, 'UTF-8'); ?>"
                >

                <span class="error" id="emailError"></span>

            </div>

            <!-- Current Password -->
            <div class="form-group">

                <label for="currentPassword">Current Password:</label>

                <input
                    type="password"
                    id="currentPassword"
                    name="currentPassword"
                    placeholder="Enter current password"
                >

                <span class="error" id="currentPasswordError"></span>

            </div>

            <!-- New Password -->
            <div class="form-group">

                <label for="newPassword">New Password:</label>

                <input
                    type="password"
                    id="newPassword"
                    name="newPassword"
                    placeholder="Enter new password"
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
                    placeholder="Confirm new password"
                >

                <span class="error" id="confirmPasswordError"></span>

            </div>

            <!-- Submit Button -->
            <button type="submit">
                Change Password
            </button>

            <!-- Back to Login -->
            <a href="login.php" class="back-button">
                Back to Login
            </a>

        </form>

    </div>

    <script src="changePassword.js"></script>

</body>

</html>
