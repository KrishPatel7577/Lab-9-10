<?php
session_start();

// 1. DATABASE CONNECTION
// Use the shared connection file
require_once 'db/dbconnect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. GET USER INPUT
    // We capture all fields from signupform.php
    $firstname = htmlspecialchars($_POST['firstname']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $username_input = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password_input = $_POST['password'];
    $address = htmlspecialchars($_POST['address']);
    $city = htmlspecialchars($_POST['city']);
    $province = htmlspecialchars($_POST['province']);
    $postalcode = htmlspecialchars($_POST['postalcode']);

    // 3. SECURE THE PASSWORD
    // Hash the password so it is not stored as plain text
    $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);

    // 4. INSERT INTO DATABASE
    // IMPORTANT: Your 'users' table must have these exact columns.
    // If you haven't created the table yet, see the SQL hint below.
    $sql = "INSERT INTO users (firstname, lastname, username, email, password, address, city, province, postalcode) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        // "sssssssss" means we are binding 9 strings
        $stmt->bind_param("sssssssss", $firstname, $lastname, $username_input, $email, $hashed_password, $address, $city, $province, $postalcode);
        
        if ($stmt->execute()) {
            // SUCCESS: User created
            // Automatically log them in (Optional, but good UX)
            // $_SESSION['email'] = $email;
            
            // Redirect to the welcome page
            header("Location: welcome.php");
            exit();
        } else {
            // FAILURE: Could not insert
            // Common cause: Duplicate email if email column is UNIQUE
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
}
$conn->close();
?>