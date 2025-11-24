<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require 'db_connect.php';
header('Content-Type: application/json');


if (!isset($_SESSION['agentCode']) || !isset($_SESSION['role'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$agentCode = $_SESSION['agentCode'];
$role = $_SESSION['role'];
$branchCode = $_SESSION['branchCode'];

$response = [
    'success' => true,
    'stats' => []
];


$currentMonth = date('Y-m');


function createStat($title, $actual, $target, $format_as_number = false) {
    $percentage = ($target > 0) ? round(($actual / $target) * 100) : 0;
    $display_actual = $format_as_number ? number_format($actual) : $actual;
    $display_target = $format_as_number ? number_format($target) : $target;

    return [
        'title' => $title,
        'actual' => $display_actual,
        'target' => $display_target,
        'percentage' => $percentage
    ];
}


switch ($role) {
    case 'Branch Manager':
        // Targets
        $target_new_policies = 56; 
        $target_premium = 13000000; 
        $target_recruit_sup = 2; 
        $target_recruit_lia = 3; 
        
        
        $stmt = $conn->prepare("SELECT COUNT(DISTINCT p.PolicyNumber) as totalPolicies, SUM(si.PremiumAmount) as totalPremium 
                               FROM policies p
                               LEFT JOIN sales_invoices si ON p.PolicyNumber = si.PolicyNumber
                               WHERE si.BranchCode = ? AND DATE_FORMAT(p.CreateDate, '%Y-%m') = ?");
        $stmt->bind_param("ss", $branchCode, $currentMonth);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $actual_policies = $result['totalPolicies'] ?? 0;
        $actual_premium = $result['totalPremium'] ?? 0;
        $stmt->close();
        
        
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM salesforce WHERE Role = 'Sales Supervisor' AND BranchCode = ?");
        $stmt->bind_param("s", $branchCode);
        $stmt->execute();
        $actual_recruit_sup = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();

        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM salesforce WHERE Role = 'LIA' AND BranchCode = ?");
        $stmt->bind_param("s", $branchCode);
        $stmt->execute();
        $actual_recruit_lia = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();

        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM salesforce WHERE Role = 'Sales Agent' AND BranchCode = ?");
        $stmt->bind_param("s", $branchCode);
        $stmt->execute();
        $actual_recruit_sa = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();

        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM salesforce WHERE Role = 'Team Leader' AND BranchCode = ?");
        $stmt->bind_param("s", $branchCode);
        $stmt->execute();
        $actual_recruit_tl = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();

        $response['stats'][] = createStat("No Of New Policies", $actual_policies, $target_new_policies);
        $response['stats'][] = createStat("Total Premium Collection", $actual_premium, $target_premium, true);
        $response['stats'][] = createStat("Total Sales Supervisors", $actual_recruit_sup, $target_recruit_sup);
        $response['stats'][] = createStat("Total LIA", $actual_recruit_lia, $target_recruit_lia);
        $response['stats'][] = createStat("Total Sales Agents", $actual_recruit_sa, 20); 
        $response['stats'][] = createStat("Total Team Leaders", $actual_recruit_tl, 13); 
        break;

    case 'Sales Supervisor':
        
        $target_recruit_tl = 2; 
        $target_recruit_sa = 3; 
        
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM salesforce WHERE Role = 'Team Leader' AND ReportsToAgentCode = ? AND DATE_FORMAT(JoinedDate, '%Y-%m') = ?");
        $stmt->bind_param("is", $agentCode, $currentMonth);
        $stmt->execute();
        $actual_recruit_tl = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();

        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM salesforce WHERE Role = 'Sales Agent' AND ReportsToAgentCode = ? AND DATE_FORMAT(JoinedDate, '%Y-%m') = ?");
        $stmt->bind_param("is", $agentCode, $currentMonth);
        $stmt->execute();
        $actual_recruit_sa = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();
        
        $response['stats'][] = createStat("Recruit Team Leaders (This Month)", $actual_recruit_tl, $target_recruit_tl);
        $response['stats'][] = createStat("Recruit Sales Agents (Direct - This Month)", $actual_recruit_sa, $target_recruit_sa);

        
        $target_team_premium = 1900000; 
        
        
        $target_team_policies = 21;

        
        $stmt = $conn->prepare("
            SELECT SUM(PremiumAmount) as totalPremium 
            FROM sales_invoices 
            WHERE SupervisorCode = ? AND DATE_FORMAT(InvoiceDate, '%Y-%m') = ?
        ");
        $stmt->bind_param("is", $agentCode, $currentMonth);
        $stmt->execute();
        $actual_team_premium = $stmt->get_result()->fetch_assoc()['totalPremium'] ?? 0;
        $stmt->close();

        
        $stmt = $conn->prepare("
            SELECT COUNT(DISTINCT PolicyNumber) as totalPolicies 
            FROM sales_invoices 
            WHERE SupervisorCode = ? AND DATE_FORMAT(InvoiceDate, '%Y-%m') = ?
        ");
        $stmt->bind_param("is", $agentCode, $currentMonth);
        $stmt->execute();
        $actual_team_policies = $stmt->get_result()->fetch_assoc()['totalPolicies'] ?? 0;
        $stmt->close();

        $response['stats'][] = createStat("Team Premium Collection", $actual_team_premium, $target_team_premium, true);
        $response['stats'][] = createStat("Team New Policies", $actual_team_policies, $target_team_policies);
        break;

    case 'Team Leader':
        $target_new_policies = 3; 
        $target_premium = 500000; 
        $target_recruit_sa = 2; 

    
        $stmt = $conn->prepare("SELECT COUNT(DISTINCT PolicyNumber) as totalPolicies FROM policies WHERE FirstSaleAgentCode = ? AND DATE_FORMAT(CreateDate, '%Y-%m') = ?");
        $stmt->bind_param("is", $agentCode, $currentMonth);
        $stmt->execute();
        $actual_policies = $stmt->get_result()->fetch_assoc()['totalPolicies'] ?? 0;
        $stmt->close();

        
        $stmt = $conn->prepare("
            SELECT SUM(si.PremiumAmount) as totalPremium 
            FROM sales_invoices si 
            JOIN policies p ON si.PolicyNumber = p.PolicyNumber
            WHERE p.FirstSaleAgentCode = ? AND DATE_FORMAT(si.InvoiceDate, '%Y-%m') = ?
        ");
        $stmt->bind_param("is", $agentCode, $currentMonth);
        $stmt->execute();
        $actual_premium = $stmt->get_result()->fetch_assoc()['totalPremium'] ?? 0;
        $stmt->close();

        
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM salesforce WHERE Role = 'Sales Agent' AND ReportsToAgentCode = ? AND DATE_FORMAT(JoinedDate, '%Y-%m') = ?");
        $stmt->bind_param("is", $agentCode, $currentMonth);
        $stmt->execute();
        $actual_recruit_sa = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();
        
        $response['stats'][] = createStat("New Policies", $actual_policies, $target_new_policies);
        $response['stats'][] = createStat("Premium Collection", $actual_premium, $target_premium, true);
        $response['stats'][] = createStat("Recruit Sales Agents (This Month)", $actual_recruit_sa, $target_recruit_sa);
        break;

    case 'Sales Agent':
        $target_new_policies = 5;
        $target_premium = 300000;
        
        $stmt = $conn->prepare("SELECT COUNT(DISTINCT PolicyNumber) as totalPolicies FROM policies WHERE FirstSaleAgentCode = ? AND DATE_FORMAT(CreateDate, '%Y-%m') = ?");
        $stmt->bind_param("is", $agentCode, $currentMonth);
        $stmt->execute();
        $actual_policies = $stmt->get_result()->fetch_assoc()['totalPolicies'] ?? 0;
        $stmt->close();

        
        $stmt = $conn->prepare("
            SELECT SUM(si.PremiumAmount) as totalPremium 
            FROM sales_invoices si 
            JOIN policies p ON si.PolicyNumber = p.PolicyNumber
            WHERE p.FirstSaleAgentCode = ? AND DATE_FORMAT(si.InvoiceDate, '%Y-%m') = ?
        ");
        $stmt->bind_param("is", $agentCode, $currentMonth);
        $stmt->execute();
        $actual_premium = $stmt->get_result()->fetch_assoc()['totalPremium'] ?? 0;
        $stmt->close();
        
        $response['stats'][] = createStat("New Policies", $actual_policies, $target_new_policies);
        $response['stats'][] = createStat("Premium Collection", $actual_premium, $target_premium, true);
        break;

    case 'LIA':
        $target_new_policies = 5;
        $target_premium = 750000;
        
        $stmt = $conn->prepare("SELECT COUNT(DISTINCT PolicyNumber) as totalPolicies FROM policies WHERE FirstSaleAgentCode = ? AND DATE_FORMAT(CreateDate, '%Y-%m') = ?");
        $stmt->bind_param("is", $agentCode, $currentMonth);
        $stmt->execute();
        $actual_policies = $stmt->get_result()->fetch_assoc()['totalPolicies'] ?? 0;
        $stmt->close();

        
        $stmt = $conn->prepare("
            SELECT SUM(si.PremiumAmount) as totalPremium 
            FROM sales_invoices si 
            JOIN policies p ON si.PolicyNumber = p.PolicyNumber
            WHERE p.FirstSaleAgentCode = ? AND DATE_FORMAT(si.InvoiceDate, '%Y-%m') = ?
        ");
        $stmt->bind_param("is", $agentCode, $currentMonth);
        $stmt->execute();
        $actual_premium = $stmt->get_result()->fetch_assoc()['totalPremium'] ?? 0; 
        $stmt->close();
        
        $response['stats'][] = createStat("New Policies", $actual_policies, $target_new_policies);
        $response['stats'][] = createStat("Premium Collection", $actual_premium, $target_premium, true);
        break;
}

$conn->close();
echo json_encode($response);
?>