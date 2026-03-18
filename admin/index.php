<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Supermix</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .theme-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; }
        .theme-box { background: var(--secondary); border: 1px solid var(--border); padding: 20px; border-radius: 15px; cursor: pointer; text-align: center; transition: var(--transition); }
        .theme-box:hover { border-color: var(--primary); transform: scale(1.05); }
        .theme-color { width: 40px; height: 40px; border-radius: 50%; margin: 0 auto 10px; }
        .chart-container { background: var(--bg-card); border: 1px solid var(--border); padding: 20px; border-radius: 20px; margin-bottom: 30px; }
        .btn-delete { background: none; border: 1px solid var(--danger); color: var(--danger); padding: 5px 10px; border-radius: 5px; cursor: pointer; transition: all 0.2s; }
        .btn-delete:hover { background: var(--danger); color: white; }
    </style>
</head>
<body>
    <script>
        if (sessionStorage.getItem('admin_auth') !== 'true') { window.location.href = 'login.php'; }
        document.documentElement.setAttribute('data-theme', localStorage.getItem('admin_theme') || 'default');
    </script>

    <div class="admin-container">
        <aside>
            <div class="logo-container">
                <img src="https://ajuda.supermix.com.br/hc/theming_assets/01J0KME0ZD1AE4EDRVZB4ATS3E" alt="Supermix">
                <span style="font-weight: 800; font-size: 1.2rem; letter-spacing: 1px;">ADMIN</span>
            </div>
            <nav>
                <ul>
                    <li><a href="#" class="nav-link active" onclick="showSection('dashboard', this)"><i data-lucide="layout-dashboard"></i> Dashboard</a></li>
                    <li><a href="#" class="nav-link" onclick="showSection('leads', this)"><i data-lucide="users"></i> Leads</a></li>
                    <li><a href="#" class="nav-link" onclick="showSection('stats', this)"><i data-lucide="bar-chart-3"></i> Estatísticas</a></li>
                    <li><a href="#" class="nav-link" onclick="showSection('settings', this)"><i data-lucide="palette"></i> Configurações</a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <a href="#" onclick="logout()" style="color: var(--danger); text-decoration: none; display: flex; align-items: center; gap: 10px; font-weight: 500;">
                    <i data-lucide="log-out"></i> Sair do Painel
                </a>
            </div>
        </aside>

        <main>
            <header>
                <div class="welcome-text">
                    <h1 id="page-title">Dashboard</h1>
                    <p>Controle administrativo da Supermix.</p>
                </div>
                <div class="header-actions">
                    <div class="search-box">
                        <i data-lucide="search" style="color: var(--text-dim);"></i>
                        <input type="text" id="searchInput" placeholder="Buscar por nome..." onkeyup="filterLeads()">
                    </div>
                </div>
            </header>

            <section id="dashboard" class="admin-section active">
                <div class="stats-grid">
                    <div class="stat-card"><div class="stat-icon"><i data-lucide="users"></i></div><div class="stat-info"><h3>Total de Leads</h3><div class="value" id="count-total">0</div></div></div>
                    <div class="stat-card"><div class="stat-icon"><i data-lucide="calendar"></i></div><div class="stat-info"><h3>Solicitações Hoje</h3><div class="value" id="count-today">0</div></div></div>
                    <div class="stat-card"><div class="stat-icon"><i data-lucide="zap"></i></div><div class="stat-info"><h3>Novos</h3><div class="value" id="count-new">0</div></div></div>
                </div>
                <div class="data-section">
                    <div class="section-header"><h2>Novos Leads</h2></div>
                    <div class="leads-table-container">
                        <table>
                            <thead><tr><th>NOME</th><th>TELEFONE</th><th>VOLUME</th><th>DATA/HORA</th><th>BOMBA?</th><th>OPÇÕES</th></tr></thead>
                            <tbody id="dashboardLeadsBody"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="leads" class="admin-section">
                <div class="data-section">
                    <div class="section-header">
                        <h2>Gerenciar Leads</h2>
                        <button class="btn-download" onclick="downloadLeads()"><i data-lucide="download"></i> Exportar TXT</button>
                    </div>
                    <div class="leads-table-container">
                        <table>
                            <thead><tr><th>NOME</th><th>E-MAIL</th><th>TELEFONE</th><th>VOLUME</th><th>AGENDAMENTO</th><th>BOMBA?</th><th>AÇÃO</th></tr></thead>
                            <tbody id="allLeadsBody"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="stats" class="admin-section">
                <div class="stats-grid" style="grid-template-columns: 1fr 1fr;">
                    <div class="chart-container"><h3>Volume por Estado</h3><canvas id="stateChart"></canvas></div>
                    <div class="chart-container"><h3>Leads nos últimos 7 dias</h3><canvas id="timeChart"></canvas></div>
                </div>
            </section>

            <section id="settings" class="admin-section">
                <div class="data-section">
                    <h2>Gerenciador de Temas</h2>
                    <div class="theme-grid">
                        <div class="theme-box" onclick="setTheme('default')"><div class="theme-color" style="background: #ed3024;"></div><span>Padrão</span></div>
                        <div class="theme-box" onclick="setTheme('blue')"><div class="theme-color" style="background: #2463ed;"></div><span>Blue</span></div>
                        <div class="theme-box" onclick="setTheme('green')"><div class="theme-color" style="background: #24ed5d;"></div><span>Green</span></div>
                        <div class="theme-box" onclick="setTheme('purple')"><div class="theme-color" style="background: #9b24ed;"></div><span>Purple</span></div>
                        <div class="theme-box" onclick="setTheme('gold')"><div class="theme-color" style="background: #edb424;"></div><span>Gold</span></div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        let leadsData = [];
        let stateChart, timeChart;

        async function init() { lucide.createIcons(); await loadData(); }

        async function loadData() {
            try { 
                const res = await fetch('leads.json?t=' + Date.now()); 
                leadsData = await res.json(); 
                updateUI(); 
                if(document.getElementById('stats').classList.contains('active')) renderCharts();
            } catch (err) { console.error(err); }
        }

        function updateUI() {
            const now = new Date().toISOString().split('T')[0];
            document.getElementById('count-total').innerText = leadsData.length;
            document.getElementById('count-today').innerText = leadsData.filter(l => l.date.includes(now)).length;
            document.getElementById('count-new').innerText = leadsData.filter(l => l.status === 'Novo').length;

            populateTable('dashboardLeadsBody', leadsData.slice(0, 5));
            populateTable('allLeadsBody', leadsData);
        }

        function populateTable(id, data) {
            const body = document.getElementById(id);
            body.innerHTML = data.map(l => `
                <tr class="lead-row">
                    <td>${l.name}</td>
                    ${id === 'allLeadsBody' ? `<td>${l.email}</td>` : ''}
                    <td>${l.phone}</td>
                    <td>${l.volume || '-'}</td>
                    <td>${l.schedule || '-'}</td>
                    <td>${l.pump || '-'}</td>
                    <td>
                        <button class="btn-delete" onclick="deleteLead('${l.id}')">Excluir</button>
                    </td>
                </tr>
            `).join('');
        }

        async function deleteLead(id) {
            if(!confirm('Deseja realmente excluir este lead?')) return;
            const formData = new FormData();
            formData.append('id', id);
            try {
                const res = await fetch('../delete_lead.php', { method: 'POST', body: formData });
                const result = await res.json();
                if(result.status === 'success') { await loadData(); }
            } catch (err) { console.error(err); }
        }

        function showSection(id, element) {
            document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            element.classList.add('active');
            document.getElementById('page-title').innerText = id.charAt(0).toUpperCase() + id.slice(1);
            if(id === 'stats') renderCharts();
        }

        function setTheme(theme) { document.documentElement.setAttribute('data-theme', theme); localStorage.setItem('admin_theme', theme); }

        function renderCharts() {
            const states = {};
            leadsData.forEach(l => states[l.state] = (states[l.state] || 0) + 1);
            if(stateChart) stateChart.destroy();
            stateChart = new Chart(document.getElementById('stateChart'), {
                type: 'pie',
                data: { labels: Object.keys(states), datasets: [{ data: Object.values(states), backgroundColor: ['#ed3024', '#2463ed', '#24ed5d', '#9b24ed', '#edb424'] }] },
                options: { plugins: { legend: { labels: { color: '#fff' } } } }
            });

            const dates = {};
            leadsData.forEach(l => { const d = l.date.split(' ')[0]; dates[d] = (dates[d] || 0) + 1; });
            if(timeChart) timeChart.destroy();
            timeChart = new Chart(document.getElementById('timeChart'), {
                type: 'line',
                data: { labels: Object.keys(dates), datasets: [{ label: 'Leads', data: Object.values(dates), borderColor: '#ed3024', tension: 0.4, fill: true, backgroundColor: 'rgba(237, 48, 36, 0.1)' }] },
                options: { scales: { y: { ticks: { color: '#aaa' }, grid: { color: 'rgba(255,255,255,0.05)' } }, x: { ticks: { color: '#aaa' }, grid: { color: 'rgba(255,255,255,0.05)' } } } }
            });
        }

        function filterLeads() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const filtered = leadsData.filter(l => l.name.toLowerCase().includes(query));
            populateTable('allLeadsBody', filtered);
        }

        function downloadLeads() {
            let c = "RELATÓRIO DE LEADS - SUPERMIX\n\n";
            leadsData.forEach(l => {
                c += `Nome: ${l.name} | E-mail: ${l.email} | Tel: ${l.phone}\n`;
                c += `Endereço: ${l.address}\n`;
                c += `Volume: ${l.volume} | Agendamento: ${l.schedule} | Bomba: ${l.pump}\n`;
                c += `Status: ${l.status} | Data Lead: ${l.date}\n`;
                c += `------------------------------------------\n`;
            });
            const blob = new Blob([c], { type: 'text/plain' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url; a.download = 'leads_supermix.txt'; a.click();
        }

        function logout() { sessionStorage.removeItem('admin_auth'); window.location.href = 'login.php'; }
        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>