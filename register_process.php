
<?php

require_once __DIR__ . "/db_connect.php";

// Allow POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: registration.php");
    exit();
}

// Receive form data
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$gender = $_POST["gender"] ?? "";
$group = $_POST["group"] ?? "";
$hsc = $_POST["hsc"] ?? "";
$ssc = $_POST["ssc"] ?? "";

// Check empty fields
if (
    $name === "" ||
    $email === "" ||
    $password === "" ||
    $gender === "" ||
    $group === "" ||
    $hsc === "" ||
    $ssc === ""
) {
    die("Please fill in all fields.");
}

// Validate name
if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
    die("Please enter a valid name.");
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

// Validate password
if (!preg_match("/^(?=.*[a-zA-Z])(?=.*[0-9]).{8,}$/", $password)) {
    die("Password must contain at least 8 characters, one letter and one number.");
}

// Validate gender
if (!in_array($gender, ["Male", "Female", "Other"], true)) {
    die("Invalid gender selection.");
}

// Validate group
if (!in_array($group, ["Science", "Business", "Humanities"], true)) {
    die("Invalid group selection.");
}

// Validate GPA
if (
    !is_numeric($hsc) ||
    !is_numeric($ssc) ||
    !preg_match("/^\d+(\.\d{1,2})?$/", $hsc) ||
    !preg_match("/^\d+(\.\d{1,2})?$/", $ssc) ||
    (float)$hsc < 0 || (float)$hsc > 5 ||
    (float)$ssc < 0 || (float)$ssc > 5
) {
    die("GPA must be between 0 and 5.");
}

$hsc = (float)$hsc;
$ssc = (float)$ssc;

// Check whether email already exists
$check = $conn->prepare(
    "SELECT UserID FROM Users WHERE Email = ?"
);

$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $check->close();
    die("This email is already registered. Please use another email.");
}

$check->close();

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert user into database
$sql = "INSERT INTO Users
        (FullName, Email, Password, Gender, `Group`, HSC_GPA, SSC_GPA)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssssdd",
    $name,
    $email,
    $hashedPassword,
    $gender,
    $group,
    $hsc,
    $ssc
);

// Execute query
if ($stmt->execute()) {

    echo "<script>
        alert('Registration successful! Please login.');
        window.location.href = 'login.php';
    </script>";

} else {

    if ($stmt->errno === 1062) {
        echo "This email is already registered.";
    } else {
        echo "Registration failed. Please try again.";
    }
}

$stmt->close();
$conn->close();

?>
