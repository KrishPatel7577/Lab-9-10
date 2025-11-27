<?php
// receive_testing.php - A raw output script for debugging logic
// This file does not include headers/footers to make inspecting the raw response easier.

echo "<h1>Debug: Receive Testing</h1>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h3>Data Received via POST:</h3>";
    
    // Check for specific expected fields from the Signup Form
    $expected_fields = ['firstname', 'lastname', 'email', 'password'];
    $missing_fields = [];

    foreach ($expected_fields as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            $missing_fields[] = $field;
        }
    }

    if (empty($missing_fields)) {
        echo "<p style='color: green;'><strong>SUCCESS:</strong> All critical fields present.</p>";
    } else {
        echo "<p style='color: red;'><strong>ERROR:</strong> Missing fields: " . implode(", ", $missing_fields) . "</p>";
    }

    echo "<hr>";
    echo "<h4>Raw Data Dump:</h4>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

} else {
    echo "This page is expecting a POST request. Go to <a href='signupform.php'>signupform.php</a> or <a href='loginform.php'>loginform.php</a> and submit a form to this page.";
}
?>