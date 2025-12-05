<?php

$jsonFile = "users.json";

// Check form fields
if (!isset($_POST['Name'], $_POST['Email'], $_POST['Password'], $_POST['confirmPassword'])) {
    echo "Invalid form submission.";
    exit;
}

$name = trim($_POST['Name']);
$email = trim($_POST['Email']);
$password = $_POST['Password'];
$confirmPassword = $_POST['confirmPassword'];

// Validation checks
if ($name === "" || $email === "" || $password === "" || $confirmPassword === "") {
    echo "Please fill all fields.";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email format.";
    exit;
}

if ($password !== $confirmPassword) {
    echo "Passwords do not match.";
    exit;
}

if (strlen($password) < 8) {
    echo "Password must be at least 8 characters long.";
    exit;
}

// Load JSON users
$users = [];
if (file_exists($jsonFile)) {
    $users = json_decode(file_get_contents($jsonFile), true);
}

// Check duplicate email
foreach ($users as $user) {
    if ($user['email'] === $email) {
        echo "Email already exists!";
        exit;
    }
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Add new user
$newUser = [
    "name" => $name,
    "email" => $email,
    "password" => $hashedPassword
];

$users[] = $newUser;

// Save to JSON
file_put_contents($jsonFile, json_encode($users, JSON_PRETTY_PRINT));

// SUCCESS
echo "Registration Successful!";
?>
