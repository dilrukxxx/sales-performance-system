<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Performance Evaluation System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    
        :root {
            --bg-dark: #121212;
            --bg-card: #1e1e1e;
            --bg-input: #2c2c2c;
            --accent-yellow: #fbbf24; 
            --accent-yellow-hover: #f59e0b;
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --border-color: #333333;
        }

        body { 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; 
            background-color: var(--bg-dark); 
            color: var(--text-main);
        }

        
        .login-box { 
            background-color: var(--bg-card); 
            padding: 2rem; 
            border: 1px solid var(--border-color); 
            border-radius: 0.5rem; 
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5); 
            width: 100%; 
            max-width: 400px; 
        }

        .login-box h1 { 
            font-size: 1.5rem; 
            font-weight: 700; 
            text-align: center; 
            margin-bottom: 1.5rem; 
            border-bottom: 2px solid var(--accent-yellow); 
            padding-bottom: 1rem; 
            color: var(--accent-yellow);
        }

        
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text-muted); }
        
        .form-group input, .form-group select { 
            width: 100%; 
            padding: 0.75rem; 
            background-color: var(--bg-input);
            border: 1px solid var(--border-color); 
            border-radius: 0.375rem; 
            color: white;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: var(--accent-yellow);
        }

        
        .btn { 
            width: 100%; 
            background-color: var(--accent-yellow); 
            color: #000000; 
            padding: 0.75rem; 
            border-radius: 0.375rem; 
            font-weight: 700; 
            cursor: pointer; 
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .btn:hover { 
            background-color: var(--accent-yellow-hover); 
            box-shadow: 0 0 10px rgba(251, 191, 36, 0.4);
        }

        
        #error-message { color: #ef4444; margin-top: 1rem; text-align: center; font-weight: bold;}
        #form-message { color: #10b981; margin-top: 1rem; text-align: center; font-weight: bold;}

        .dashboard-container { width: 100%; max-width: 1200px; margin: 2rem auto; display: flex; gap: 2rem; }
        
        .sidebar { 
            width: 250px; 
            background: var(--bg-card); 
            padding: 1.5rem; 
            border-radius: 0.5rem; 
            border: 1px solid var(--border-color);
            align-self: flex-start; 
        }
        .sidebar h2 { 
            font-size: 1.2rem; 
            font-weight: 700; 
            border-bottom: 1px solid var(--border-color); 
            padding-bottom: 1rem; 
            margin-bottom: 1.5rem; 
            color: var(--accent-yellow);
        }
        .sidebar-link { 
            display: block; 
            padding: 0.75rem 1rem; 
            color: var(--text-muted); 
            border-radius: 0.375rem; 
            cursor: pointer; 
            margin-bottom: 0.5rem;
            transition: all 0.2s;
        }
        .sidebar-link:hover { 
            background: var(--bg-input); 
            color: var(--accent-yellow); 
            padding-left: 1.25rem; 
        }

        .content { 
            flex: 1; 
            background: var(--bg-card); 
            padding: 2rem; 
            border-radius: 0.5rem; 
            border: 1px solid var(--border-color);
        }
        .content h1 { 
            font-size: 1.8rem; 
            font-weight: 700; 
            margin-bottom: 2rem; 
            color: white;
            border-left: 4px solid var(--accent-yellow);
            padding-left: 1rem;
        }

        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
        
        .stat-card { 
            background-color: var(--bg-input); 
            border: 1px solid var(--border-color); 
            border-radius: 0.5rem; 
            padding: 1.5rem; 
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 3px;
            background: var(--accent-yellow);
            transform: scaleX(0);
            transition: transform 0.3s ease;
            transform-origin: left;
        }
        .stat-card:hover::before { transform: scaleX(1); }

        .stat-card h3 { font-weight: 600; color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; }
        .stat-card .numbers { font-size: 1.8rem; font-weight: 700; margin-top: 0.5rem; color: white; }
        .stat-card .target { font-size: 1rem; color: #6b7280; }
        
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
        @media (max-width: 768px) { 
            .dashboard-container { flex-direction: column; } 
            .sidebar { width: 100%; }
            .form-grid { grid-template-columns: 1fr; }
        }
        .sidebar { 
            width: 280px; 
            background: var(--bg-card); 
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            justify-content: space-between; 
            padding: 0; 
            align-self: stretch; 
        }

        .profile-card {
            padding: 2rem 1.5rem;
            background: linear-gradient(180deg, rgba(251, 191, 36, 0.1) 0%, rgba(30, 30, 30, 0) 100%);
            border-bottom: 1px solid var(--border-color);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .avatar {
            width: 80px;
            height: 80px;
            background-color: var(--accent-yellow);
            color: #000;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            box-shadow: 0 0 15px rgba(251, 191, 36, 0.3);
        }

        .profile-info h2 {
            font-size: 1.1rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
        }

        .role-badge {
            background-color: var(--bg-input);
            color: var(--accent-yellow);
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            border: 1px solid var(--border-color);
        }

        .sidebar-menu {
            flex: 1;
            padding: 1.5rem;
        }

        .logout-btn { 
            margin: 1.5rem;
            padding: 0.75rem 1rem; 
            background-color: #2c2c2c;
            color: #ef4444; 
            border: 1px solid var(--border-color);
            border-radius: 0.375rem; 
            cursor: pointer; 
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        .logout-btn:hover { 
            background-color: #3f1a1a;
            border-color: #ef4444;
        }
    </style>
</head>
<body>

    <div id="login-container" class="flex items-center justify-center min-h-screen p-4">
        <div class="login-box">
            <h1>LIFE BACKUP</h1>
            <form id="login-form">
                <div class="form-group">
                    <label for="agent-code">Agent Code</label>
                    <input type="text" id="agent-code" placeholder="Enter your 5-digit code" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn">Secure Login</button>
                <div id="error-message"></div>
            </form>
        </div>
    </div>

    <div id="app-content" class="min-h-screen p-4" style="display: none;"></div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            
            const loginContainer = document.getElementById('login-container');
            const appContent = document.getElementById('app-content');
            const loginForm = document.getElementById('login-form');
            const errorMessage = document.getElementById('error-message');
            
            let statsInterval = null; 

            loginForm.addEventListener('submit', (event) => {
                event.preventDefault();
                errorMessage.textContent = '';
                const agentCode = document.getElementById('agent-code').value;
                const password = document.getElementById('password').value;
                const btn = loginForm.querySelector('button');
                const originalText = btn.innerText;
                btn.innerText = "AUTHENTICATING...";
                btn.disabled = true;

                fetch('api/login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ agentCode: agentCode, password: password })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loginContainer.style.display = 'none';
                        appContent.style.display = 'block';
                        loadDashboard();
                    } else {
                        errorMessage.textContent = data.message;
                        btn.innerText = originalText;
                        btn.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Login Error:', error);
                    errorMessage.textContent = 'A network error occurred.';
                    btn.innerText = originalText;
                    btn.disabled = false;
                });
            });

            function loadDashboard() {
                appContent.innerHTML = '<p class="text-center p-4 text-yellow-400">Loading secure dashboard...</p>';
                fetch('api/get_dashboard.php')
                    .then(response => response.text())
                    .then(html => {
                        appContent.innerHTML = html;
                        attachDashboardListeners();
                    })
                    .catch(error => {
                        console.error('Dashboard Load Error:', error);
                        appContent.innerHTML = '<p style="color: red;">Error loading dashboard.</p>';
                    });
            }

            function attachDashboardListeners() {
                if (statsInterval) { clearInterval(statsInterval); statsInterval = null; }

                const logoutButton = document.querySelector('.logout-btn'); 
                if (logoutButton) {
                    logoutButton.addEventListener('click', () => {
                        if (statsInterval) clearInterval(statsInterval);
                        fetch('api/logout.php').then(() => {
                            appContent.style.display = 'none';
                            appContent.innerHTML = '';
                            loginContainer.style.display = 'flex';
                            document.getElementById('agent-code').value = '';
                            document.getElementById('password').value = '';
                            errorMessage.textContent = '';
                            const btn = loginForm.querySelector('button');
                            btn.innerText = "Secure Login";
                            btn.disabled = false;
                        });
                    });
                }

                const statsContainer = document.querySelector('.stats-grid');
                if (statsContainer) {
                    loadDashboardStats(statsContainer, true);
                    statsInterval = setInterval(() => { loadDashboardStats(statsContainer, false); }, 5000); 
                }

                const invoiceForm = document.getElementById('invoice-form');
                if (invoiceForm) {
                    loadCashierFormData();
                    const formMessage = document.getElementById('form-message');
                    
                    invoiceForm.addEventListener('submit', (event) => {
                        event.preventDefault();
                        formMessage.textContent = 'Saving...';
                        const formData = {
                            branchCode: document.getElementById('branch-code').value,
                            supervisorCode: document.getElementById('supervisor-code').value,
                            teamLeaderCode: document.getElementById('team-leader-code').value,
                            salesAgentCode: document.getElementById('sales-agent-code').value,
                            invoiceDate: document.getElementById('invoice-date').value,
                            policyNumber: document.getElementById('policy-number').value,
                            premiumAmount: document.getElementById('premium-amount').value,
                            paymentFrequent: document.getElementById('payment-frequent').value,
                            agentSignature: document.getElementById('agent-signature').value,
                            cashHandedOverDate: document.getElementById('cash-handed-over-date').value
                        };

                        fetch('api/save_invoice.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify(formData)
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                formMessage.style.color = '#10b981';
                                formMessage.textContent = data.message;
                                invoiceForm.reset();
                                loadCashierFormData(); 
                            } else {
                                formMessage.style.color = '#ef4444';
                                formMessage.textContent = data.message;
                            }
                            setTimeout(() => formMessage.textContent = '', 3000);
                        })
                        .catch(error => {
                            console.error('Invoice save error:', error);
                            formMessage.style.color = '#ef4444';
                            formMessage.textContent = 'A network error occurred.';
                        });
                    });
                }
            }

            function loadDashboardStats(container, showLoadingText) {
                if (showLoadingText) container.innerHTML = '<p class="text-yellow-400">Loading stats...</p>';
                
                fetch('api/get_dashboard_stats.php')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if (container.innerHTML.trim() === '' || container.innerHTML.includes('Loading')) {
                                container.innerHTML = ''; 
                                data.stats.forEach((stat, index) => {
                                    const uniqueId = `stat-val-${index}`;
                                    const rawValue = String(stat.actual).replace(/,/g, '');
                                    
                                    const card = `
                                        <div class="stat-card transition duration-500 transform hover:scale-105">
                                            <h3>${stat.title}</h3>
                                            <div class="numbers">
                                                <span id="${uniqueId}" class="text-yellow-400">0</span> / <span class="target">${stat.target}</span>
                                            </div>
                                            <div class="percentage" style="color: ${stat.percentage < 100 ? '#ef4444' : '#10b981'}">
                                                (${stat.percentage}%)
                                            </div>
                                        </div>
                                    `;
                                    container.innerHTML += card;
                                    if (!isNaN(parseFloat(rawValue))) {
                                        animateValue(uniqueId, 0, parseFloat(rawValue), 500);
                                    } else {
                                        document.getElementById(uniqueId).innerText = stat.actual;
                                    }
                                });
                            } else {
                                data.stats.forEach((stat, index) => {
                                    const uniqueId = `stat-val-${index}`;
                                    const element = document.getElementById(uniqueId);
                                    if (element) {
                                        const currentVal = parseFloat(element.innerText.replace(/,/g, '')) || 0;
                                        const newVal = parseFloat(String(stat.actual).replace(/,/g, '')) || 0;
                                        if (currentVal !== newVal) {
                                            animateValue(uniqueId, currentVal, newVal, 1500);
                                        }
                                    }
                                });
                            }
                        }
                    })
                    .catch(error => console.error(error));
            }

            function animateValue(id, start, end, duration) {
                const obj = document.getElementById(id);
                if (!obj) return;
                let startTimestamp = null;
                const step = (timestamp) => {
                    if (!startTimestamp) startTimestamp = timestamp;
                    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                    const current = Math.floor(progress * (end - start) + start);
                    obj.innerHTML = current.toLocaleString();
                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    } else {
                        obj.innerHTML = end.toLocaleString(); 
                    }
                };
                window.requestAnimationFrame(step);
            }
            
            function loadCashierFormData() {
                fetch('api/get_form_data.php')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            populateSelect('branch-code', data.branches);
                            populateSelect('supervisor-code', data.supervisors);
                            populateSelect('team-leader-code', data.teamLeaders);
                            populateSelect('sales-agent-code', data.salesAgents);
                        }
                    });
                const today = new Date().toISOString().split('T')[0];
                document.getElementById('invoice-date').value = today;
                document.getElementById('cash-handed-over-date').value = today;
            }

            function populateSelect(id, items) {
                const select = document.getElementById(id);
                select.innerHTML = '<option value="">Select...</option>';
                items.forEach(item => {
                    select.innerHTML += `<option value="${item.id}">${item.id} - ${item.name}</option>`;
                });
            }
        });
    </script>
</body>
</html>