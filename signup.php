
<?php

$conn = new mysqli("localhost", "root", "", "abc_kaiani");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone_number'] ?? '');

    // Check empty fields
    if (empty($username) || empty($email) ||
        empty($password) || empty($phone)) {

        die("Please fill in all fields.");
    }

    // Check password length
    if (strlen($password) < 8) {
        die("Password must be at least 8 characters.");
    }

    // Check if email already exists
    $check = $conn->prepare(
        "SELECT id FROM member WHERE email = ?"
    );

    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("This email is already registered.");
    }

    $check->close();

    // Hash password
    $hashed_password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Insert new member
    $stmt = $conn->prepare(
        "INSERT INTO member
        (username, email, password, phone_number)
        VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $username,
        $email,
        $hashed_password,
        $phone
    );

    if ($stmt->execute()) {
        echo "Registration successful!";

        echo '<br><a href="login.html">Login Here</a>';

    } else {
        echo "Registration failed: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();

?>
