
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "abc_kaiani";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check form fields
    $user = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $pass = $_POST['password'] ?? '';
    $phone = $_POST['phone_number'] ?? '';

    if (empty($user) || empty($email) || empty($pass) || empty($phone)) {
        die("Please fill in all fields.");
    }

    // Hash password
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    // Insert member
    $sql = "INSERT INTO member
    (username, email, password, phone_number)
    VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssss", $user, $email, $hashed_password, $phone);

    if ($stmt->execute()) {
        echo "Member registered successfully!";
    } else {
        echo "Insert failed: " . $stmt->error;
    }

    $stmt->close();

}

$conn->close();
?>
