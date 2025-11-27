<?php
// 1. Start the session
session_start();

// 2. Connect to the database
// We use the separate file created in the 'db' folder for cleaner code
require_once 'db/dbconnect.php';

// 3. Check if data was sent via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 4. Get and Sanitize Input
    // Source 21: "Remove all special characters" from email
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password']; // Do not sanitize password; we need the raw string to verify

    // 5. Prepare SQL Statement
    // We look for the user by email
    $sql = "SELECT id, password FROM users WHERE email = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters (s = string)
        $stmt->bind_param("s", $email);
        
        // Execute the query
        $stmt->execute();
        
        // Store result to check if user exists
        $stmt->store_result();

        // 6. Check if email exists
        if ($stmt->num_rows == 1) {
            // Bind the result variables
            $stmt->bind_result($id, $hashed_password);
            $stmt->fetch();

            // 7. Verify Password
            // Source 23: Use password_verify() function
            if (password_verify($password, $hashed_password)) {
                // SUCCESS: Password is correct
                
                // Set session variables [cite: 87]
                $_SESSION['loggedin'] = true;
                $_SESSION['id'] = $id;
                $_SESSION['email'] = $email;

                // Redirect user to the members area or home page
                header("Location: labsolutions.php");
                exit();
            } else {
                // FAILURE: Password incorrect
                echo "Invalid password. <a href='loginform.php'>Try again</a>";
            }
        } else {
            // FAILURE: No user found with that email
            echo "No account found with that email. <a href='signupform.php'>Sign up</a>";
        }

        // Close statement
        $stmt->close();
    } else {
        echo "Database error: Could not prepare statement.";
    }
}

// Close connection
$conn->close();
?>