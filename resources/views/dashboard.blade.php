<x-app-layout>
    <div class="dashboard-container">
        <!-- Top Bar -->
        <header class="topbar">
            <h2 class="logo">Fragrance Dashboard</h2>
            <div class="user-info">
                <span>Hi, Admin</span>
            </div>
        </header>

        <!-- Main Content -->
        <main class="dashboard-content">
            <!-- Stat Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Sales</h3>
                    <p>₱67,343</p>
                </div>
                <div class="stat-card">
                    <h3>Purchases</h3>
                    <p>₱2,343</p>
                </div>
                <div class="stat-card">
                    <h3>Orders</h3>
                    <p>35,343</p>
                </div>
                <div class="stat-card">
                    <h3>Customers</h3>
                    <p>1,248</p>
                </div>
            </div>

            <!-- Overview Section -->
            <section class="overview-section">
                <div class="overview-card">
                    <h3>Member Profit</h3>
                    <p class="profit">+2,345</p>
                    <small>Increased by 15% this month</small>
                </div>
                <div class="overview-card chart-center">
                    <h3>Total Sale</h3>
                    <div class="chart-circle">
                        <span>50%</span>
                    </div>
                </div>
                <div class="overview-card">
                    <h3>Recent Activities</h3>
                    <ul>
                        <li>✔ New Order received</li>
                        <li>✔ Payment confirmed</li>
                        <li>✔ Delivery scheduled</li>
                    </ul>
                </div>
            </section>

            <!-- Chart -->
            <div class="chart-card">
                <h3>Monthly Sales Overview</h3>
                <canvas id="salesChart"></canvas>
            </div>
        </main>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov'],
                datasets: [{
                    label: 'Sales',
                    data: [40,60,80,130,60,50,60,50,50],
                    backgroundColor: '#8ecae6',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>
</x-app-layout>
