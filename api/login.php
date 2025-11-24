<?php

session_start();
require 'db_connect.php'; 
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$response = [
    'success' => false,
    'message' => 'Invalid Request'
];

if (isset($data['agentCode']) && isset($data['password'])) {
    
    $agentCode = $data['agentCode'];
    $password = $data['password'];

    $stmt = $conn->prepare("SELECT AgentCode, Password, Role, BranchCode, Name FROM salesforce WHERE AgentCode = ? AND Status = 'Active'");
    $stmt->bind_param("i", $agentCode);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $dbPassword = $row['Password'];
        $loginSuccessful = false;
        $needsHashing = false;

        if (password_verify($password, $dbPassword)) {
            $loginSuccessful = true;
        } 
        else if ($password === $dbPassword) {
            $loginSuccessful = true;
            $needsHashing = true; 
        }

        if ($loginSuccessful) {
            if ($needsHashing) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $conn->prepare("UPDATE salesforce SET Password = ? WHERE AgentCode = ?");
                $updateStmt->bind_param("si", $newHash, $agentCode);
                $updateStmt->execute();
                $updateStmt->close();
            }

            $_SESSION['agentCode'] = (int)$row['AgentCode'];
            $_SESSION['role'] = $row['Role'];
            $_SESSION['branchCode'] = $row['BranchCode'];
            $_SESSION['name'] = $row['Name'];

            $response['success'] = true;
            $response['message'] = 'Login Successful!';
            $response['role'] = $row['Role'];
            $response['name'] = $row['Name'];
        } else {
            $response['message'] = 'Invalid Agent Code or Password';
        }
        
    } else {
        $response['message'] = 'Invalid Agent Code or Password';
    }

    $stmt->close();
} else {
    $response['message'] = 'Agent Code and Password are required.';
}

$conn->close();
echo json_encode($response);
?>