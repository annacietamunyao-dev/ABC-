
<?php

$conn = new mysqli("localhost", "root", "", "abc_kaiani");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if (empty($email) || empty($password) || empty($confirm_password)) {
    die("Please fill in all fields.");
}

    // Check if passwords match
    if ($password !== $confirm_password) {
        die("Passwords do not match!");
    }

    // Check password length
    if (strlen($password) < 8) {
        die("Password must be at least 8 characters.");
    }

    // Hash password
    $hashed_password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Update database
    $stmt = $conn->prepare(
        "UPDATE member SET password = ? WHERE email = ?"
    );

    $stmt->bind_param("ss", $hashed_password, $email);

    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "Password changed successfully!";
    } else {
        echo "Email not found or password unchanged.";
    }

    $stmt->close();
}

$conn->close();

?>
