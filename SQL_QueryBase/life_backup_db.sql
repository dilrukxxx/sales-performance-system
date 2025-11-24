DROP DATABASE IF EXISTS life_insurance_db;
CREATE DATABASE life_insurance_db;
USE life_insurance_db;


CREATE TABLE branches (
    BranchCode VARCHAR(10) NOT NULL PRIMARY KEY,
    BranchName VARCHAR(100) NOT NULL
);


CREATE TABLE salesforce (
    AgentCode INT(5) NOT NULL PRIMARY KEY,
    Password VARCHAR(255) NOT NULL,
    Role ENUM('Branch Manager', 'Sales Supervisor', 'Team Leader', 'Sales Agent', 'LIA', 'Cashier') NOT NULL,
    BranchCode VARCHAR(10),
    ReportsToAgentCode INT(5),
    Name VARCHAR(100),
    Status ENUM('Active', 'Resigned') NOT NULL DEFAULT 'Active',
    JoinedDate DATE DEFAULT (CURRENT_DATE), 
    
    
    FOREIGN KEY (BranchCode) REFERENCES branches(BranchCode),
    FOREIGN KEY (ReportsToAgentCode) REFERENCES salesforce(AgentCode)
);


CREATE TABLE policies (
    PolicyNumber VARCHAR(20) NOT NULL PRIMARY KEY,
    FirstSaleAgentCode INT(5),
    CreateDate DATE,
    
   
    FOREIGN KEY (FirstSaleAgentCode) REFERENCES salesforce(AgentCode)
);


CREATE TABLE sales_invoices (
    InvoiceID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    InvoiceDate DATE NOT NULL,
    PolicyNumber VARCHAR(20) NOT NULL,
    PremiumAmount DECIMAL(10, 2) NOT NULL,
    PaymentFrequent ENUM('Monthly', 'Quarter', 'By Annual', 'Annual'),
    CashHandedOverDate DATE,
    AgentSignature BOOLEAN DEFAULT FALSE,
    
   
    SalesAgentCode INT(5),
    TeamLeaderCode INT(5),
    SupervisorCode INT(5),
    BranchCode VARCHAR(10),


    FOREIGN KEY (PolicyNumber) REFERENCES policies(PolicyNumber),
    FOREIGN KEY (SalesAgentCode) REFERENCES salesforce(AgentCode),
    FOREIGN KEY (TeamLeaderCode) REFERENCES salesforce(AgentCode),
    FOREIGN KEY (SupervisorCode) REFERENCES salesforce(AgentCode),
    FOREIGN KEY (BranchCode) REFERENCES branches(BranchCode)
);