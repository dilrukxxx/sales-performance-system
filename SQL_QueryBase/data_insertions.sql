INSERT INTO branches (BranchCode, BranchName) 
VALUES ('KB-01', 'Kesbewa First Banch');

-- Insert Users (Hierarchy Chain: Manager -> Supervisor -> Leader -> Agent)
INSERT INTO salesforce (AgentCode, Password, Role, BranchCode, ReportsToAgentCode, Name, Status, JoinedDate) VALUES 
-- Branch Manager (Reports to no one)
(10001, 'pass123', 'Branch Manager', 'KB-01', NULL, 'Manager Mary', 'Active', CURRENT_DATE),

-- Sales Supervisor (Reports to Manager)
(20001, 'pass123', 'Sales Supervisor', 'KB-01', 10001, 'Supervisor Sam', 'Active', CURRENT_DATE),

-- Team Leader (Reports to Supervisor)
(30001, 'pass123', 'Team Leader', 'KB-01', 20001, 'Leader Leon', 'Active', CURRENT_DATE),

-- Sales Agent (Reports to Team Leader)
(40001, 'pass123', 'Sales Agent', 'KB-01', 30001, 'Agent Alice', 'Active', CURRENT_DATE),

-- Life Insurance Advisor (LIA) (Reports to Manager directly in this example)
(50001, 'pass123', 'LIA', 'KB-01', 10001, 'Advisor Adam', 'Active', CURRENT_DATE),

-- Cashier (Reports to Manager)
(90001, 'pass123', 'Cashier', 'KB-01', 10001, 'Cashier Chris', 'Active', CURRENT_DATE);