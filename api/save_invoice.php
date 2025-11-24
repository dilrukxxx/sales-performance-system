<?php


session_start();
require 'db_connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Cashier') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (empty($data['policyNumber']) || empty($data['premiumAmount'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields (Policy Number or Premium).']);
    exit;
}

$branchCode = !empty($data['branchCode']) ? $data['branchCode'] : null;
$supervisorCode = !empty($data['supervisorCode']) ? $data['supervisorCode'] : null;
$teamLeaderCode = !empty($data['teamLeaderCode']) ? $data['teamLeaderCode'] : null;
$salesAgentCode = !empty($data['salesAgentCode']) ? $data['salesAgentCode'] : null;

$invoiceDate = $data['invoiceDate'];
$policyNumber = $data['policyNumber'];
$premiumAmount = $data['premiumAmount'];
$paymentFrequent = $data['paymentFrequent'];
$agentSignature = $data['agentSignature'];
$cashHandedOverDate = $data['cashHandedOverDate'];

$firstSaleAgent = $salesAgentCode;
if (!$firstSaleAgent) $firstSaleAgent = $teamLeaderCode;
if (!$firstSaleAgent) $firstSaleAgent = $supervisorCode;

if (!$firstSaleAgent) {
     echo json_encode(['success' => false, 'message' => 'You must select at least one Agent, Leader, or Supervisor.']);
     exit;
}

$conn->begin_transaction();

try {
    $stmt = $conn->prepare("SELECT PolicyNumber FROM policies WHERE PolicyNumber = ?");
    $stmt->bind_param("s", $policyNumber);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt_new_policy = $conn->prepare("INSERT INTO policies (PolicyNumber, FirstSaleAgentCode, CreateDate) VALUES (?, ?, ?)");
        $stmt_new_policy->bind_param("sis", $policyNumber, $firstSaleAgent, $invoiceDate);
        $stmt_new_policy->execute();
        $stmt_new_policy->close();
    }
    $stmt->close();
    
    $stmt_invoice = $conn->prepare(
        "INSERT INTO sales_invoices (InvoiceDate, PolicyNumber, PremiumAmount, PaymentFrequent, CashHandedOverDate, AgentSignature, SalesAgentCode, TeamLeaderCode, SupervisorCode, BranchCode)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    
    $stmt_invoice->bind_param(
        "ssdssiiiis",
        $invoiceDate,
        $policyNumber,
        $premiumAmount,
        $paymentFrequent,
        $cashHandedOverDate,
        $agentSignature,
        $salesAgentCode, 
        $teamLeaderCode, 
        $supervisorCode, 
        $branchCode
    );
    
    $stmt_invoice->execute();
    $stmt_invoice->close();
    
    $conn->commit();
    
    echo json_encode(['success' => true, 'message' => 'Invoice saved successfully!']);

} catch (mysqli_sql_exception $exception) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $exception->getMessage()]);
}

$conn->close();
?>