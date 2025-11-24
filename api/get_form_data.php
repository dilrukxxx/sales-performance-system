<?php

session_start();
require 'db_connect.php';
header('Content-Type: application/json');

// Check if user is a cashier
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Cashier') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$response = [
    'success' => true,
    'branches' => [],
    'supervisors' => [],
    'teamLeaders' => [],
    'salesAgents' => []
];

$result = $conn->query("SELECT BranchCode, BranchName FROM branches");
while ($row = $result->fetch_assoc()) {
    $response['branches'][] = ['id' => $row['BranchCode'], 'name' => $row['BranchName']];
}

$result = $conn->query("SELECT AgentCode, Name FROM salesforce WHERE Role = 'Sales Supervisor' AND Status = 'Active'");
while ($row = $result->fetch_assoc()) {
    $response['supervisors'][] = ['id' => $row['AgentCode'], 'name' => $row['Name']];
}

$result = $conn->query("SELECT AgentCode, Name FROM salesforce WHERE Role = 'Team Leader' AND Status = 'Active'");
while ($row = $result->fetch_assoc()) {
    $response['teamLeaders'][] = ['id' => $row['AgentCode'], 'name' => $row['Name']];
}

$sql = "SELECT AgentCode, Name, Role FROM salesforce WHERE (Role = 'Sales Agent' OR Role = 'LIA') AND Status = 'Active'";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $displayName = $row['Name'] . " (" . $row['Role'] . ")";
    $response['salesAgents'][] = ['id' => $row['AgentCode'], 'name' => $displayName];
}

$conn->close();
echo json_encode($response);
?>