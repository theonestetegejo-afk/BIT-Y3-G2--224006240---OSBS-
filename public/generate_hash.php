<?php
// public/generate_hash.php

// The plain text password you want to hash
$password_to_hash = "password123";

// Generate the secure hash using BCRYPT (the default PHP algorithm)
$hashed_password = password_hash($password_to_hash, PASSWORD_DEFAULT);

echo "<h2>Password Hash Generator</h2>";
echo "<p><strong>Plain Password:</strong> " . $password_to_hash . "</p>";
echo "<p><strong>Hashed Password:</strong> " . $hashed_password . "</p>";
echo "<p><em>Copy the Hashed Password above and paste it into the 'password_hash' column in phpMyAdmin.</em></p>";

// Optional: Test if the hash actually works
if (password_verify($password_to_hash, $hashed_password)) {
    echo "<p style='color: green;'><strong>Success:</strong> The hash is valid and can be used to log in!</p>";
} else {
    echo "<p style='color: red;'><strong>Error:</strong> Hash verification failed.</p>";
}
?>