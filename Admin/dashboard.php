<?php
include 'header.php';
include 'sidebar.php';
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if admin is logged in
    const currentAdmin = JSON.parse(localStorage.getItem('currentAdmin'));
    if (!currentAdmin) {
        window.location.href = 'login.php';
        return;
    }
    // Load dashboard data
    loadDashboardStats();
    loadRecentBookings();
});

function loadDashboardStats() {
    const bookings = JSON.parse(localStorage.getItem('bookings')) || [];
    const users = JSON.parse(localStorage.getItem('users')) || [];
    const packages = JSON.parse(localStorage.getItem('packages')) || [];
    // Today's bookings
    const today = new Date().toDateString();
    const todayBookings = bookings.filter(b => new Date(b.date).toDateString() === today).length;
    document.querySelector('.card-body h4').innerText = todayBookings;
    // This month's revenue
    const thisMonth = new Date().getMonth();
    const thisYear = new Date().getFullYear();
    const monthBookings = bookings.filter(b => {
        const bDate = new Date(b.date);
        return bDate.getMonth() === thisMonth && bDate.getFullYear() === thisYear;
    });
    const revenue = monthBookings.reduce((sum, b) => {
        const pkg = packages.find(p => p.name === b.package);
        return sum + (pkg ? pkg.price : 0);
    }, 0);
    document.querySelectorAll('.card-body h4')[1].innerText = '$' + revenue.toLocaleString();
    // Total customers
    document.querySelectorAll('.card-body h4')[2].innerText = users.length;
    // Avg rating (placeholder)
    document.querySelectorAll('.card-body h4')[3].innerText = '4.8';
}

function loadRecentBookings() {
    const bookings = JSON.parse(localStorage.getItem('bookings')) || [];
    const users = JSON.parse(localStorage.getItem('users')) || [];
    // Sort by date descending and take first 3
    const recent = bookings.sort((a, b) => new Date(b.date) - new Date(a.date)).slice(0, 3);
    const listGroup = document.querySelector('.list-group');
    listGroup.innerHTML = '';
    recent.forEach(b => {
        const user = users.find(u => u.email === b.email);
        const name = user ? user.firstName + ' ' + user.lastName : 'Unknown';
        const status = b.status || 'Pending';
        const badgeClass = status === 'Confirmed' ? 'bg-success' : 'bg-warning';
        const item = document.createElement('div');
        item.className = 'list-group-item px-0';
        item.innerHTML = `
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">${name}</h6>
                    <small class="text-muted">${b.package} - ${new Date(b.date).toLocaleDateString()}</small>
                </div>
                <span class="badge ${badgeClass}">${status}</span>
            </div>
        `;
        listGroup.appendChild(item);
    });
}
</script>

        <h2>Dashboard</h2>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-check display-4 text-success mb-2"></i>
                        <h4 class="mb-1">24</h4>
                        <p class="text-muted mb-0">Today's Bookings</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-cash display-4 text-primary mb-2"></i>
                        <h4 class="mb-1">$12,450</h4>
                        <p class="text-muted mb-0">This Month</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-people display-4 text-info mb-2"></i>
                        <h4 class="mb-1">1,247</h4>
                        <p class="text-muted mb-0">Total Customers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-star display-4 text-warning mb-2"></i>
                        <h4 class="mb-1">4.8</h4>
                        <p class="text-muted mb-0">Avg Rating</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Recent Bookings</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Sarah Johnson</h6>
                                        <small class="text-muted">Premium Package - Oct 25, 2023</small>
                                    </div>
                                    <span class="badge bg-success">Confirmed</span>
                                </div>
                            </div>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Mike Chen</h6>
                                        <small class="text-muted">Deluxe Package - Oct 26, 2023</small>
                                    </div>
                                    <span class="badge bg-warning">Pending</span>
                                </div>
                            </div>
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Emma Davis</h6>
                                        <small class="text-muted">Basic Package - Oct 27, 2023</small>
                                    </div>
                                    <span class="badge bg-success">Confirmed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" onclick="window.location.href='bookings.php'">
                                <i class="bi bi-plus-circle me-2"></i>New Booking
                            </button>
                            <button class="btn btn-outline-primary" onclick="window.location.href='customers.php'">
                                <i class="bi bi-people me-2"></i>View Customers
                            </button>
                            <button class="btn btn-outline-success" onclick="window.location.href='reports.php'">
                                <i class="bi bi-graph-up me-2"></i>View Reports
                            </button>
                            <button class="btn btn-outline-info" onclick="window.location.href='settings.php'">
                                <i class="bi bi-gear me-2"></i>Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue Chart Placeholder -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Monthly Revenue Trend</h5>
            </div>
            <div class="card-body">
                <div style="height: 200px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                    <div class="text-center">
                        <i class="bi bi-graph-up display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">Revenue Chart</h5>
                        <p class="text-muted small">Chart visualization would be displayed here</p>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
