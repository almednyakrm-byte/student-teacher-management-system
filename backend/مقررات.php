<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data from JSON or POST
$inputData = json_decode(file_get_contents('php://input'), true);
if (empty($inputData)) {
    $inputData = $_POST;
}

// Define CRUD operations
function getRegulations() {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM regulations");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function createRegulation() {
    global $pdo;
    if ($userRole !== 'admin') {
        http_response_code(403);
        return json_encode(array('error' => 'Forbidden'));
    }
    $data = array(
        'name' => trim($inputData['name']),
        'description' => trim($inputData['description']),
        'created_by' => $userID
    );
    $stmt = $pdo->prepare("INSERT INTO regulations (name, description, created_by) VALUES (:name, :description, :created_by)");
    $stmt->execute($data);
    http_response_code(201);
    return json_encode(array('message' => 'Regulation created successfully'));
}

function updateRegulation($id) {
    global $pdo;
    if ($userRole !== 'admin') {
        http_response_code(403);
        return json_encode(array('error' => 'Forbidden'));
    }
    $data = array(
        'name' => trim($inputData['name']),
        'description' => trim($inputData['description']),
        'updated_by' => $userID
    );
    $stmt = $pdo->prepare("UPDATE regulations SET name = :name, description = :description, updated_by = :updated_by WHERE id = :id");
    $stmt->execute(array_merge($data, array('id' => $id)));
    http_response_code(200);
    return json_encode(array('message' => 'Regulation updated successfully'));
}

function deleteRegulation($id) {
    global $pdo;
    if ($userRole !== 'admin') {
        http_response_code(403);
        return json_encode(array('error' => 'Forbidden'));
    }
    $stmt = $pdo->prepare("DELETE FROM regulations WHERE id = :id");
    $stmt->execute(array('id' => $id));
    http_response_code(200);
    return json_encode(array('message' => 'Regulation deleted successfully'));
}

// Handle HTTP requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $regulations = getRegulations();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($regulations);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($inputData['id'])) {
        $regulation = getRegulation($inputData['id']);
        if (!$regulation) {
            http_response_code(404);
            echo json_encode(array('error' => 'Regulation not found'));
        } else {
            $updatedRegulation = updateRegulation($inputData['id']);
            http_response_code(200);
            echo $updatedRegulation;
        }
    } else {
        $createdRegulation = createRegulation();
        http_response_code(201);
        echo $createdRegulation;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    parse_str(file_get_contents('php://input'), $inputData);
    $id = $inputData['id'];
    $regulation = getRegulation($id);
    if (!$regulation) {
        http_response_code(404);
        echo json_encode(array('error' => 'Regulation not found'));
    } else {
        $updatedRegulation = updateRegulation($id);
        http_response_code(200);
        echo $updatedRegulation;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $inputData['id'];
    $regulation = getRegulation($id);
    if (!$regulation) {
        http_response_code(404);
        echo json_encode(array('error' => 'Regulation not found'));
    } else {
        $deletedRegulation = deleteRegulation($id);
        http_response_code(200);
        echo $deletedRegulation;
    }
}

// Helper function to get regulation by ID
function getRegulation($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM regulations WHERE id = :id");
    $stmt->execute(array('id' => $id));
    return $stmt->fetch(PDO::FETCH_ASSOC);
}