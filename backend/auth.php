<?php
// Start the session to handle user authentication
session_start();

// Include database connection file
require_once 'db.php';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    // If user is logged in, send a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Handle login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if username and password are provided
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize input fields to prevent SQL injection
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare SQL query to select user from database
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if user exists
        if ($result->num_rows > 0) {
            // Fetch user data
            $user = $result->fetch_assoc();

            // Verify password using password_verify()
            if (password_verify($password, $user['password'])) {
                // If password is correct, log user in and send JSON response
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $response = array(
                    'status' => 'logged_in',
                    'user_id' => $user['id'],
                    'username' => $user['username']
                );
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            } else {
                // If password is incorrect, send error response
                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid password'
                );
                header('Content-Type: application/json');
                echo json_encode($response);
                exit;
            }
        } else {
            // If user does not exist, send error response
            $response = array(
                'status' => 'error',
                'message' => 'Invalid username or password'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    } else {
        // If username or password is missing, send error response
        $response = array(
            'status' => 'error',
            'message' => 'Missing username or password'
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

// Handle register request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if username, email, and password are provided
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize input fields to prevent SQL injection
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if username and email are unique
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if username or email is already taken
        if ($result->num_rows > 0) {
            // If username or email is taken, send error response
            $response = array(
                'status' => 'error',
                'message' => 'Username or email already taken'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }

        // Hash password using password_hash()
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare SQL query to insert new user into database
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        $stmt->execute();

        // If user is created successfully, log them in and send JSON response
        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['username'] = $username;
        $response = array(
            'status' => 'logged_in',
            'user_id' => $conn->insert_id,
            'username' => $username
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    } else {
        // If username, email, or password is missing, send error response
        $response = array(
            'status' => 'error',
            'message' => 'Missing username, email, or password'
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

// Handle logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy session to log user out
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>