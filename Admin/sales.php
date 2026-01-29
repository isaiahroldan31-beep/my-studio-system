<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Sales Management</h2>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary" onclick="exportSales()">
                    <i class="bi bi-download"></i> Export Report
                </button>
                <button class="btn btn-primary" onclick="generateInvoice()">
                    <i class="bi bi-receipt"></i> Generate Invoice
                </button>
            </div>
        </div>

        <!-- Sales Stats -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-cash display-4 text-success mb-2"></i>
                        <h4 class="mb-1">$12,450</h4>
                        <p class="text-muted mb-0">This Month</p>
                        <small class="text-success">+15.3% vs last month</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-receipt display-4 text-primary mb-2"></i>
                        <h4 class="mb-1">89</h4>
                        <p class="text-muted mb-0">Total Transactions</p>
                        <small class="text-success">+12 this month</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-graph-up display-4 text-info mb-2"></i>
                        <h4 class="mb-1">$140</h4>
                        <p class="text-muted mb-0">Avg Transaction</p>
                        <small class="text-info">Per booking</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-trophy display-4 text-warning mb-2"></i>
                        <h4 class="mb-1">Premium</h4>
                        <p class="text-muted mb-0">Top Package</p>
                        <small class="text-warning">45% of sales</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Range Selector -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="periodSelect" class="form-label">Time Period</label>
                        <select class="form-select" id="periodSelect">
                            <option value="thisMonth">This Month</option>
                            <option value="lastMonth">Last Month</option>
                            <option value="thisQuarter">This Quarter</option>
                            <option value="thisYear">This Year</option>
                            <option value="custom">Custom Range</option>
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
                        <button class="btn btn-primary w-100" onclick="loadSalesData()">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales Tables -->
        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Recent Transactions</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Customer</th>
                                        <th>Package</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>#TXN001</td>
                                        <td>
                                            <div>
                                                <div class="fw-bold">Sarah Johnson</div>
                                                <small class="text-muted">Premium Package</small>
                                            </div>
                                        </td>
                                        <td>Premium</td>
                                        <td>Oct 25, 2023</td>
                                        <td class="fw-bold text-success">$199</td>
                                        <td><span class="badge bg-success">Paid</span></td>
                                    </tr>
                                    <tr>
                                        <td>#TXN002</td>
                                        <td>
                                            <div>
                                                <div class="fw-bold">Mike Chen</div>
                                                <small class="text-muted">Deluxe Package</small>
                                            </div>
                                        </td>
                                        <td>Deluxe</td>
                                        <td>Oct 24, 2023</td>
                                        <td class="fw-bold text-success">$299</td>
                                        <td><span class="badge bg-success">Paid</span></td>
                                    </tr>
                                    <tr>
                                        <td>#TXN003</td>
                                        <td>
                                            <div>
                                                <div class="fw-bold">Emma Davis</div>
                                                <small class="text-muted">Basic Package</small>
                                            </div>
                                        </td>
                                        <td>Basic</td>
                                        <td>Oct 23, 2023</td>
                                        <td class="fw-bold text-success">$99</td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                    </tr>
                                    <tr>
                                        <td>#TXN004</td>
                                        <td>
                                            <div>
                                                <div class="fw-bold">Alex Rodriguez</div>
                                                <small class="text-muted">Premium Package</small>
                                            </div>
                                        </td>
                                        <td>Premium</td>
                                        <td>Oct 22, 2023</td>
                                        <td class="fw-bold text-success">$199</td>
                                        <td><span class="badge bg-success">Paid</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Package Performance -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Package Performance</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Premium</span>
                                <span class="fw-bold">$7,960 (45%)</span>
                            </div>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-primary" style="width: 45%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Basic</span>
                                <span class="fw-bold">$3,069 (35%)</span>
                            </div>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-success" style="width: 35%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Deluxe</span>
                                <span class="fw-bold">$5,382 (20%)</span>
                            </div>
                            <div class="progress mb-2">
                                <div class="progress-bar bg-warning" style="width: 20%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Payment Methods</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span><i class="bi bi-credit-card me-2"></i>Credit Card</span>
                                <span class="fw-bold">68%</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span><i class="bi bi-cash me-2"></i>Cash</span>
                                <span class="fw-bold">22%</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span><i class="bi bi-bank me-2"></i>Bank Transfer</span>
                                <span class="fw-bold">10%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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

function loadSalesData() {
    // In a real application, this would fetch data based on the selected parameters
    console.log('Loading sales data with parameters:', {
        period: document.getElementById('periodSelect').value,
        startDate: document.getElementById('startDate').value,
        endDate: document.getElementById('endDate').value
    });
}

function exportSales() {
    alert('Sales export functionality would be implemented here');
}

function generateInvoice() {
    alert('Invoice generation would be implemented here');
}

document.addEventListener('DOMContentLoaded', function() {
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if admin is logged in
    const currentAdmin = JSON.parse(localStorage.getItem('currentAdmin'));
    if (!currentAdmin) {
        window.location.href = 'login.php';
        return;
    }
    // Load sales data
    loadSalesStats();
    loadRecentTransactions();
    loadPackagePerformance();
    // Event listeners
    document.getElementById('periodSelect').addEventListener('change', loadSalesData);
    document.getElementById('startDate').addEventListener('change', loadSalesData);
    document.getElementById('endDate').addEventListener('change', loadSalesData);
});

function loadSalesStats() {
    const bookings = JSON.parse(localStorage.getItem('bookings')) || [];
    const packages = JSON.parse(localStorage.getItem('packages')) || [];
    const today = new Date();
    const thisMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const nextMonth = new Date(today.getFullYear(), today.getMonth() + 1, 1);
    const monthBookings = bookings.filter(b => {
        const bDate = new Date(b.date);
        return bDate >= thisMonth && bDate < nextMonth;
    });
    const revenue = monthBookings.reduce((sum, b) => {
        const pkg = packages.find(p => p.name === b.package);
        return sum + (pkg ? pkg.price : 0);
    }, 0);
    const transactions = monthBookings.length;
    const avgTransaction = transactions > 0 ? revenue / transactions : 0;
    // Update stats
    document.querySelectorAll('.card-body h4')[0].innerText = '$' + revenue.toLocaleString();
    document.querySelectorAll('.card-body h4')[1].innerText = transactions;
    document.querySelectorAll('.card-body h4')[2].innerText = '$' + avgTransaction.toFixed(0);
    // Top package
    const packageSales = {};
    monthBookings.forEach(b => {
        const pkg = packages.find(p => p.name === b.package);
        if (pkg) {
            packageSales[b.package] = (packageSales[b.package] || 0) + pkg.price;
        }
    });
    const topPackage = Object.keys(packageSales).reduce((a, b) => packageSales[a] > packageSales[b] ? a : b, '');
    const topPercentage = revenue > 0 ? (packageSales[topPackage] / revenue * 100).toFixed(0) : 0;
    document.querySelectorAll('.card-body h4')[3].innerText = topPackage || 'N/A';
    document.querySelectorAll('.card-body small')[3].innerText = topPercentage + '% of sales';
}

function loadRecentTransactions() {
    const bookings = JSON.parse(localStorage.getItem('bookings')) || [];
    const users = JSON.parse(localStorage.getItem('users')) || [];
    const packages = JSON.parse(localStorage.getItem('packages')) || [];
    // Sort by date descending and take first 4
    const recent = bookings.sort((a, b) => new Date(b.date) - new Date(a.date)).slice(0, 4);
    const tbody = document.querySelector('tbody');
    tbody.innerHTML = '';
    recent.forEach((b, index) => {
        const user = users.find(u => u.email === b.email);
        const name = user ? user.firstName + ' ' + user.lastName : 'Unknown';
        const pkg = packages.find(p => p.name === b.package);
        const amount = pkg ? pkg.price : 0;
        const status = b.status === 'Confirmed' ? 'Paid' : 'Pending';
        const badgeClass = status === 'Paid' ? 'bg-success' : 'bg-warning';
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>#TXN${String(index + 1).padStart(3, '0')}</td>
            <td>
                <div>
                    <div class="fw-bold">${name}</div>
                    <small class="text-muted">${b.package} Package</small>
                </div>
            </td>
            <td>${b.package}</td>
            <td>${new Date(b.date).toLocaleDateString()}</td>
            <td class="fw-bold text-success">$${amount}</td>
            <td><span class="badge ${badgeClass}">${status}</span></td>
        `;
        tbody.appendChild(row);
    });
}

function loadPackagePerformance() {
    const bookings = JSON.parse(localStorage.getItem('bookings')) || [];
    const packages = JSON.parse(localStorage.getItem('packages')) || [];
    const today = new Date();
    const thisMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    const nextMonth = new Date(today.getFullYear(), today.getMonth() + 1, 1);
    const monthBookings = bookings.filter(b => {
        const bDate = new Date(b.date);
        return bDate >= thisMonth && bDate < nextMonth;
    });
    const packageSales = {};
    let totalRevenue = 0;
    monthBookings.forEach(b => {
        const pkg = packages.find(p => p.name === b.package);
        if (pkg) {
            packageSales[b.package] = (packageSales[b.package] || 0) + pkg.price;
            totalRevenue += pkg.price;
        }
    });
    const performanceDiv = document.querySelector('.card-body');
    performanceDiv.innerHTML = '';
    Object.keys(packageSales).forEach(pkgName => {
        const sales = packageSales[pkgName];
        const percentage = totalRevenue > 0 ? (sales / totalRevenue * 100).toFixed(0) : 0;
        const color = pkgName === 'Premium' ? 'bg-primary' : pkgName === 'Basic' ? 'bg-success' : 'bg-warning';
        const item = document.createElement('div');
        item.className = 'mb-3';
        item.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <span>${pkgName}</span>
                <span class="fw-bold">$${sales.toLocaleString()} (${percentage}%)</span>
            </div>
            <div class="progress mb-2">
                <div class="progress-bar ${color}" style="width: ${percentage}%"></div>
            </div>
        `;
        performanceDiv.appendChild(item);
    });
}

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
    loadSalesData();
}

function loadSalesData() {
    // Reload stats and tables based on date range
    loadSalesStats();
    loadRecentTransactions();
    loadPackagePerformance();
}

function exportSales() {
    alert('Sales export functionality would be implemented here');
}

function generateInvoice() {
    alert('Invoice generation would be implemented here');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
