<?php
// Start the session to handle user data
session_start();

// Import the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, send a JSON response with their status
    header('Content-Type: application/json');
    echo json_encode(array('status' => 'logged_in', 'user_id' => $_SESSION['user_id']));
    exit;
}

// Check if the user is trying to register
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if all required fields are present
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password'])) {
        // If any field is missing, send a JSON response with an error message
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields'));
        exit;
    }

    // Sanitize and validate user input
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Check if the username and email are unique
    $query = $db->prepare('SELECT * FROM users WHERE username = :username OR email = :email');
    $query->bindParam(':username', $username);
    $query->bindParam(':email', $email);
    $query->execute();
    if ($query->rowCount() > 0) {
        // If the username or email is already taken, send a JSON response with an error message
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'error', 'message' => 'Username or email is already taken'));
        exit;
    }

    // Hash the password using password_hash()
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert the new user into the database
    $query = $db->prepare('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)');
    $query->bindParam(':username', $username);
    $query->bindParam(':email', $email);
    $query->bindParam(':password', $hashed_password);
    $query->execute();

    // Send a JSON response with a success message
    header('Content-Type: application/json');
    echo json_encode(array('status' => 'success', 'message' => 'User created successfully'));
    exit;
}

// Check if the user is trying to login
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if all required fields are present
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        // If any field is missing, send a JSON response with an error message
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields'));
        exit;
    }

    // Sanitize and validate user input
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Check if the username and password are correct
    $query = $db->prepare('SELECT * FROM users WHERE username = :username');
    $query->bindParam(':username', $username);
    $query->execute();
    $user = $query->fetch();
    if ($user && password_verify($password, $user['password'])) {
        // If the username and password are correct, log the user in
        $_SESSION['user_id'] = $user['id'];
        // Send a JSON response with a success message
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'success', 'message' => 'Logged in successfully'));
        exit;
    } else {
        // If the username or password is incorrect, send a JSON response with an error message
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'error', 'message' => 'Invalid username or password'));
        exit;
    }
}

// Check if the user is trying to logout
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    // Send a JSON response with a success message
    header('Content-Type: application/json');
    echo json_encode(array('status' => 'success', 'message' => 'Logged out successfully'));
    exit;
}


This code handles user registration, login, logout, and checks the current session user status. It uses prepared statements to prevent SQL injection and hashes passwords using `password_hash()` for secure password storage. It also checks user input for security and sends JSON responses for AJAX calls.