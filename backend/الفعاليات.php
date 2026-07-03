<?php
require_once 'db.php';

// Get user role and authentication status
$userRole = isset($_SESSION['userRole']) ? $_SESSION['userRole'] : null;
$authStatus = isset($_SESSION['authStatus']) ? $_SESSION['authStatus'] : false;

// Check if user is logged in and authorized
if (!$authStatus || ($userRole != 'admin' && $_SERVER['REQUEST_METHOD'] == 'PUT' || $_SERVER['REQUEST_METHOD'] == 'DELETE')) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle different HTTP methods
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Retrieve all events
    $sql = "SELECT * FROM events";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($events);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Create new event
    if (!isset($inputData['title']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    $title = $pdo->quote($inputData['title']);
    $description = $pdo->quote($inputData['description']);
    $sql = "INSERT INTO events (title, description) VALUES ($title, $description)";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        http_response_code(201);
        echo json_encode(['message' => 'Event created successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Update existing event
    if (!isset($inputData['id']) || !isset($inputData['title']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    $eventId = $inputData['id'];
    $title = $pdo->quote($inputData['title']);
    $description = $pdo->quote($inputData['description']);
    $sql = "UPDATE events SET title = $title, description = $description WHERE id = :id";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $eventId);
        $stmt->execute();
        http_response_code(200);
        echo json_encode(['message' => 'Event updated successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Delete event
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required field']);
        exit;
    }
    $eventId = $inputData['id'];
    $sql = "DELETE FROM events WHERE id = :id";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $eventId);
        $stmt->execute();
        http_response_code(200);
        echo json_encode(['message' => 'Event deleted successfully']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
}