<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Reports & Analytics</h2>
            <div class="d-flex gap-2">
                <select class="form-select" id="reportType" style="width: auto;">
                    <option value="overview">Overview Report</option>
                    <option value="sales">Sales Report</option>
                    <option value="bookings">Bookings Report</option>
                    <option value="customers">Customer Report</option>
                </select>
                <button class="btn btn-outline-primary" onclick="generateReport()">
                    <i class="bi bi-file-earmark-spreadsheet"></i> Generate PDF
                </button>
                <button class="btn btn-primary" onclick="exportData()">
                    <i class="bi bi-download"></i> Export Data
                </button>
            </div>
        </div>

        <!-- Date Range Selector -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="reportTypeSelect" class="form-label">Report Type</label>
                        <select class="form-select" id="reportTypeSelect">
                            <option value="overview">Overview</option>
                            <option value="sales">Sales</option>
                            <option value="bookings">Bookings</option>
                            <option value="customers">Customers</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="startDate" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="startDate" value="2023-10-01">
                    </div>
                    <div class="col-md-2">
                        <label for="endDate" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="endDate" value="2023-10-31">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-secondary w-100" onclick="setQuickDate('thisMonth')">
                            This Month
                        </button>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-secondary w-100" onclick="setQuickDate('lastMonth')">
                            Last Month
                        </button>
                    </div>
                    <div class="col-md-1">
                        <button class="btn btn-primary w-100" onclick="loadReport()">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Metrics -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-cash display-4 text-success mb-2"></i>
                        <h4 class="mb-1">$12,450</h4>
                        <p class="text-muted mb-0">Total Revenue</p>
                        <small class="text-success">+15.3% vs last period</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-check display-4 text-primary mb-2"></i>
                        <h4 class="mb-1">89</h4>
                        <p class="text-muted mb-0">Total Bookings</p>
                        <small class="text-success">+12 vs last period</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-people display-4 text-info mb-2"></i>
                        <h4 class="mb-1">1,247</h4>
                        <p class="text-muted mb-0">Active Customers</p>
                        <small class="text-success">+45 new customers</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-star display-4 text-warning mb-2"></i>
                        <h4 class="mb-1">4.8</h4>
                        <p class="text-muted mb-0">Avg Rating</p>
                        <small class="text-success">+0.2 vs last period</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row mb-4">
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Revenue Trend</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart" height="200"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Package Distribution</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="packageChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Tables -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Top Performing Packages</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Package</th>
                                        <th>Bookings</th>
                                        <th>Revenue</th>
                                        <th>% of Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Premium</td>
                                        <td>40</td>
                                        <td>$7,960</td>
                                        <td>45%</td>
                                    </tr>
                                    <tr>
                                        <td>Basic</td>
                                        <td>31</td>
                                        <td>$3,069</td>
                                        <td>35%</td>
                                    </tr>
                                    <tr>
                                        <td>Deluxe</td>
                                        <td>18</td>
                                        <td>$5,382</td>
                                        <td>20%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Monthly Comparison</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th>Revenue</th>
                                        <th>Bookings</th>
                                        <th>Growth</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>October 2023</td>
                                        <td>$12,450</td>
                                        <td>89</td>
                                        <td class="text-success">+15.3%</td>
                                    </tr>
                                    <tr>
                                        <td>September 2023</td>
                                        <td>$10,800</td>
                                        <td>77</td>
                                        <td class="text-success">+8.7%</td>
                                    </tr>
                                    <tr>
                                        <td>August 2023</td>
                                        <td>$9,920</td>
                                        <td>71</td>
                                        <td class="text-success">+12.1%</td>
                                    </tr>
                                    <tr>
                                        <td>July 2023</td>
                                        <td>$8,850</td>
                                        <td>63</td>
                                        <td class="text-success">+6.4%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Insights -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Customer Insights</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 text-center">
                            <h6 class="text-muted">New Customers</h6>
                            <h4 class="mb-0">45</h4>
                            <small class="text-success">This month</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 text-center">
                            <h6 class="text-muted">Returning Customers</h6>
                            <h4 class="mb-0">34</h4>
                            <small class="text-info">75% of bookings</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 text-center">
                            <h6 class="text-muted">Avg Customer Value</h6>
                            <h4 class="mb-0">$503</h4>
                            <small class="text-warning">Lifetime value</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function setQuickDate(period) {
    const today = new Date();
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');

    if (period === 'thisMonth') {
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

        startDate.value = firstDay.toISOString().split('T')[0];
        endDate.value = lastDay.toISOString().split('T')[0];
    } else if (period === 'lastMonth') {
        const firstDay = new Date(today.getFullYear(), today.getMonth() - 1, 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth(), 0);

        startDate.value = firstDay.toISOString().split('T')[0];
        endDate.value = lastDay.toISOString().split('T')[0];
    }
}

function loadReport() {
    // In a real application, this would fetch data based on the selected parameters
    console.log('Loading report with parameters:', {
        type: document.getElementById('reportTypeSelect').value,
        startDate: document.getElementById('startDate').value,
        endDate: document.getElementById('endDate').value
    });
}

function generateReport() {
    alert('PDF report generation would be implemented here');
}

function exportData() {
    alert('Data export functionality would be implemented here');
}

// Sample charts using Chart.js
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Trend Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Jul', 'Aug', 'Sep', 'Oct'],
            datasets: [{
                label: 'Revenue ($)',
                data: [8850, 9920, 10800, 12450],
                borderColor: '#CD7F32',
                backgroundColor: 'rgba(205, 127, 50, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Package Distribution Chart
    const packageCtx = document.getElementById('packageChart').getContext('2d');
    new Chart(packageCtx, {
        type: 'doughnut',
        data: {
            labels: ['Premium', 'Basic', 'Deluxe'],
            datasets: [{
                data: [45, 35, 20],
                backgroundColor: ['#CD7F32', '#8B4513', '#F5F5DC'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>

        </div>
    </div>
</div>

<!-- Mobile Overlay -->
<div class="mobile-overlay" id="mobileOverlay"></div>

<script>
function setQuickDate(period) {
    const today = new Date();
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');

    if (period === 'thisMonth') {
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

        startDate.value = firstDay.toISOString().split('T')[0];
        endDate.value = lastDay.toISOString().split('T')[0];
    } else if (period === 'lastMonth') {
        const firstDay = new Date(today.getFullYear(), today.getMonth() - 1, 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth(), 0);

        startDate.value = firstDay.toISOString().split('T')[0];
        endDate.value = lastDay.toISOString().split('T')[0];
    }
}

function loadReport() {
    // In a real application, this would fetch data based on the selected parameters
    console.log('Loading report with parameters:', {
        type: document.getElementById('reportTypeSelect').value,
        startDate: document.getElementById('startDate').value,
        endDate: document.getElementById('endDate').value
    });
}

function generateReport() {
    alert('PDF report generation would be implemented here');
}

function exportData() {
    alert('Data export functionality would be implemented here');
}

// Sample charts using Chart.js
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Trend Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Jul', 'Aug', 'Sep', 'Oct'],
            datasets: [{
                label: 'Revenue ($)',
                data: [8850, 9920, 10800, 12450],
                borderColor: '#CD7F32',
                backgroundColor: 'rgba(205, 127, 50, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Package Distribution Chart
    const packageCtx = document.getElementById('packageChart').getContext('2d');
    new Chart(packageCtx, {
        type: 'doughnut',
        data: {
            labels: ['Premium', 'Basic', 'Deluxe'],
            datasets: [{
                data: [45, 35, 20],
                backgroundColor: ['#CD7F32', '#8B4513', '#F5F5DC'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Mobile sidebar functionality
    const sidebar = document.getElementById('sidebar');
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileOverlay = document.getElementById('mobileOverlay');

    // Mobile menu toggle
    mobileMenuToggle.addEventListener('click', function() {
        sidebar.classList.add('show');
        mobileOverlay.classList.add('show');
    });

    // Sidebar close button (mobile)
    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.remove('show');
        mobileOverlay.classList.remove('show');
    });

    // Close sidebar when clicking overlay
    mobileOverlay.addEventListener('click', function() {
        sidebar.classList.remove('show');
        mobileOverlay.classList.remove('show');
    });

    // Highlight active menu item
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.sidebar .nav-link');

    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
