
<?php

$conn = new mysqli("localhost", "root", "", "abc_kaiani");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        die("Please fill in all fields.");
    }

    // Find member
    $stmt = $conn->prepare(
        "SELECT id, email, password FROM member WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $member = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $member['password'])) {

            echo "Login successful! Welcome.";

        } else {
            echo "Incorrect password.";
        }

    } else {
        echo "Email not found. Please sign up.";
    }

    $stmt->close();
}

$conn->close();

?>
