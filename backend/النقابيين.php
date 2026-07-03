<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);
if ($input === null) {
    $input = $_POST;
}

// Validate input data
if (!isset($input['id']) && !isset($input['name']) && !isset($input['email'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// GET all النقابيين
if (isset($input['action']) && $input['action'] == 'get_all') {
    $stmt = $db->prepare('SELECT * FROM النقابيين');
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($result);
    exit;
}

// GET single النقابيين
if (isset($input['action']) && $input['action'] == 'get_one') {
    $stmt = $db->prepare('SELECT * FROM النقابيين WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
        exit;
    }
}

// POST create النقابيين
if (isset($input['action']) && $input['action'] == 'create') {
    if (!isset($input['name']) || !isset($input['email'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    $stmt = $db->prepare('INSERT INTO النقابيين (name, email) VALUES (:name, :email)');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':email', $input['email']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Created successfully'));
    exit;
}

// PUT update النقابيين
if (isset($input['action']) && $input['action'] == 'update') {
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['email'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('UPDATE النقابيين SET name = :name, email = :email WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':email', $input['email']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Updated successfully'));
    exit;
}

// DELETE delete النقابيين
if (isset($input['action']) && $input['action'] == 'delete') {
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    $stmt = $db->prepare('DELETE FROM النقابيين WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Deleted successfully'));
    exit;
}

http_response_code(404);
echo json_encode(array('error' => 'Not found'));
exit;