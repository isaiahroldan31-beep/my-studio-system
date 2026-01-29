<div class="d-flex">
    <!-- Sidebar -->
    <nav id="sidebar" class="sidebar">
        <div class="sidebar-header p-3">
            <h5 class="mb-4 d-none d-md-block">Navigation</h5>
            <button class="btn btn-link text-white d-md-none" id="sidebarToggle">
                <i class="bi bi-x-lg fs-4"></i>
            </button>
        </div>
        <ul class="nav flex-column px-3">
            <li class="nav-item mb-2">
                <a class="nav-link" href="dashboard.php">
                    <i class="bi bi-house-door me-2"></i>
                    <span class="d-none d-md-inline">Dashboard</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link" href="bookings.php">
                    <i class="bi bi-calendar-check me-2"></i>
                    <span class="d-none d-md-inline">Bookings</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link" href="sales.php">
                    <i class="bi bi-graph-up me-2"></i>
                    <span class="d-none d-md-inline">Sales</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link" href="customers.php">
                    <i class="bi bi-people me-2"></i>
                    <span class="d-none d-md-inline">Customers</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link" href="reports.php">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>
                    <span class="d-none d-md-inline">Reports</span>
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link" href="settings.php">
                    <i class="bi bi-gear me-2"></i>
                    <span class="d-none d-md-inline">Settings</span>
                </a>
            </li>
            <li class="nav-item mt-auto">
                <hr class="my-3">
                <a class="nav-link text-danger" href="../logout.php">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    <span class="d-none d-md-inline">Logout</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="flex-fill">
        <!-- Mobile Menu Toggle -->
        <button class="btn btn-primary d-md-none position-fixed" id="mobileMenuToggle" style="top: 10px; left: 10px; z-index: 1050;">
            <i class="bi bi-list"></i>
        </button>

        <div class="main-content p-3 p-md-4">
