<?php

session_start();
header('Content-Type: text/html'); 

if (!isset($_SESSION['agentCode']) || !isset($_SESSION['role'])) {
    echo '<p style="color: red;">Error: You are not logged in.</p>';
    exit;
}

$role = $_SESSION['role'];
$name = $_SESSION['name'];

$initials = '';
$parts = explode(' ', $name);
foreach($parts as $part) { $initials .= strtoupper(substr($part, 0, 1)); }
?>

<div class="dashboard-container">
    <div class="sidebar">
    
        <div class="profile-card">
            <div class="avatar"><?php echo $initials; ?></div>
            <div class="profile-info">
                <h2 id="user-name"><?php echo htmlspecialchars($name); ?></h2>
                <span class="role-badge"><?php echo htmlspecialchars($role); ?></span>
            </div>
        </div>
        
        <div class="sidebar-menu">
            
        </div>

        
        <a class="sidebar-link logout-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
            Sign Out
        </a>
    </div>

    <div class="content">
        <?php
        switch ($role) {
            case 'Branch Manager': include '../dashboards/manager.php'; break;
            case 'Sales Supervisor': include '../dashboards/supervisor.php'; break;
            case 'Team Leader': include '../dashboards/leader.php'; break;
            case 'Sales Agent': include '../dashboards/agent.php'; break;
            case 'LIA': include '../dashboards/lia.php'; break;
            case 'Cashier': include '../dashboards/cashier.php'; break;
            default: echo "<h1>Unknown Role</h1>";
        }
        ?>
    </div>
</div>