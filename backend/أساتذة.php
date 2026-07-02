<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (isset($_SESSION['role']) && $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    try {
        // Prepare SQL query to select all rows from 'أساتذة' table
        $stmt = $pdo->prepare('SELECT * FROM أساتذة');
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Return HTTP response with 200 status code and JSON data
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($rows);
    } catch (PDOException $e) {
        // Return HTTP response with 500 status code and error message
        http_response_code(500);
        echo json_encode(array('error' => $e->getMessage()));
    }
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Validate input data
        if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input data'));
            exit;
        }
        
        // Sanitize input data
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);
        
        // Prepare SQL query to insert new row into 'أساتذة' table
        $stmt = $pdo->prepare('INSERT INTO أساتذة (name, email, phone) VALUES (:name, :email, :phone)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        
        // Return HTTP response with 201 status code and JSON data
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'New row inserted successfully'));
    } catch (PDOException $e) {
        // Return HTTP response with 500 status code and error message
        http_response_code(500);
        echo json_encode(array('error' => $e->getMessage()));
    }
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    try {
        // Validate input data
        if (!isset($input['id']) || !isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input data'));
            exit;
        }
        
        // Sanitize input data
        $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);
        
        // Prepare SQL query to update existing row in 'أساتذة' table
        $stmt = $pdo->prepare('UPDATE أساتذة SET name = :name, email = :email, phone = :phone WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        
        // Return HTTP response with 200 status code and JSON data
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Row updated successfully'));
    } catch (PDOException $e) {
        // Return HTTP response with 500 status code and error message
        http_response_code(500);
        echo json_encode(array('error' => $e->getMessage()));
    }
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    try {
        // Validate input data
        if (!isset($input['id'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid input data'));
            exit;
        }
        
        // Sanitize input data
        $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
        
        // Prepare SQL query to delete existing row from 'أساتذة' table
        $stmt = $pdo->prepare('DELETE FROM أساتذة WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        // Return HTTP response with 200 status code and JSON data
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Row deleted successfully'));
    } catch (PDOException $e) {
        // Return HTTP response with 500 status code and error message
        http_response_code(500);
        echo json_encode(array('error' => $e->getMessage()));
    }
}