<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Booking Management</h2>
            <button class="btn btn-primary" onclick="window.location.href='bookings.php?action=new'">
                <i class="bi bi-plus-circle me-2"></i>New Booking
            </button>
        </div>

        <!-- Booking Stats -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-check display-4 text-success mb-2"></i>
                        <h4 class="mb-1">24</h4>
                        <p class="text-muted mb-0">Confirmed</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-clock display-4 text-warning mb-2"></i>
                        <h4 class="mb-1">8</h4>
                        <p class="text-muted mb-0">Pending</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-x-circle display-4 text-danger mb-2"></i>
                        <h4 class="mb-1">3</h4>
                        <p class="text-muted mb-0">Cancelled</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-cash display-4 text-info mb-2"></i>
                        <h4 class="mb-1">$2,450</h4>
                        <p class="text-muted mb-0">Today's Revenue</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <select class="form-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="packageFilter">
                            <option value="">All Packages</option>
                            <option value="basic">Basic</option>
                            <option value="premium">Premium</option>
                            <option value="deluxe">Deluxe</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control" id="dateFilter">
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                <i class="bi bi-x-circle"></i> Clear
                            </button>
                            <button class="btn btn-outline-primary" onclick="exportBookings()">
                                <i class="bi bi-download"></i> Export
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bookings Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer</th>
                                <th>Package</th>
                                <th>Date & Time</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#BK001</td>
                                <td>
                                    <div>
                                        <div class="fw-bold">Sarah Johnson</div>
                                        <small class="text-muted">sarah.j@email.com</small>
                                    </div>
                                </td>
                                <td>Premium</td>
                                <td>Oct 25, 2023<br><small class="text-muted">2:00 PM</small></td>
                                <td class="fw-bold text-success">$199</td>
                                <td><span class="badge bg-success">Confirmed</span></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewBookingModal">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#BK002</td>
                                <td>
                                    <div>
                                        <div class="fw-bold">Mike Chen</div>
                                        <small class="text-muted">mike.chen@email.com</small>
                                    </div>
                                </td>
                                <td>Deluxe</td>
                                <td>Oct 26, 2023<br><small class="text-muted">10:00 AM</small></td>
                                <td class="fw-bold text-success">$299</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewBookingModal">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#BK003</td>
                                <td>
                                    <div>
                                        <div class="fw-bold">Emma Davis</div>
                                        <small class="text-muted">emma.davis@email.com</small>
                                    </div>
                                </td>
                                <td>Basic</td>
                                <td>Oct 27, 2023<br><small class="text-muted">3:30 PM</small></td>
                                <td class="fw-bold text-success">$99</td>
                                <td><span class="badge bg-success">Confirmed</span></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewBookingModal">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>#BK004</td>
                                <td>
                                    <div>
                                        <div class="fw-bold">Alex Rodriguez</div>
                                        <small class="text-muted">alex.rodriguez@email.com</small>
                                    </div>
                                </td>
                                <td>Premium</td>
                                <td>Oct 28, 2023<br><small class="text-muted">1:00 PM</small></td>
                                <td class="fw-bold text-success">$199</td>
                                <td><span class="badge bg-danger">Cancelled</span></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewBookingModal">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav aria-label="Bookings pagination" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- View Booking Modal -->
        <div class="modal fade" id="viewBookingModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Booking Details - #BK001</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Customer Information</h6>
                                <p><strong>Name:</strong> Sarah Johnson</p>
                                <p><strong>Email:</strong> sarah.j@email.com</p>
                                <p><strong>Phone:</strong> (555) 123-4567</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Booking Details</h6>
                                <p><strong>Package:</strong> Premium</p>
                                <p><strong>Date & Time:</strong> October 25, 2023 at 2:00 PM</p>
                                <p><strong>Amount:</strong> $199</p>
                                <p><strong>Status:</strong> <span class="badge bg-success">Confirmed</span></p>
                            </div>
                        </div>
                        <hr>
                        <h6>Package Includes</h6>
                        <ul>
                            <li>2-hour session</li>
                            <li>25 edited photos</li>
                            <li>Online gallery + USB</li>
                            <li>Makeup consultation</li>
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Edit Booking</button>
                        <button type="button" class="btn btn-success">Confirm Booking</button>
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
function clearFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('packageFilter').value = '';
    document.getElementById('dateFilter').value = '';
}

function exportBookings() {
    alert('Export functionality would be implemented here');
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
    // Load bookings data
    loadBookingsStats();
    loadBookingsTable();
    // Event listeners for filters
    document.getElementById('statusFilter').addEventListener('change', filterBookings);
    document.getElementById('packageFilter').addEventListener('change', filterBookings);
    document.getElementById('dateFilter').addEventListener('change', filterBookings);
});

function loadBookingsStats() {
    const bookings = JSON.parse(localStorage.getItem('bookings')) || [];
    const packages = JSON.parse(localStorage.getItem('packages')) || [];
    const today = new Date().toDateString();
    const todayBookings = bookings.filter(b => new Date(b.date).toDateString() === today);
    const confirmed = bookings.filter(b => b.status === 'Confirmed').length;
    const pending = bookings.filter(b => b.status === 'Pending').length;
    const cancelled = bookings.filter(b => b.status === 'Cancelled').length;
    const revenue = todayBookings.reduce((sum, b) => {
        const pkg = packages.find(p => p.name === b.package);
        return sum + (pkg ? pkg.price : 0);
    }, 0);
    document.querySelectorAll('.card-body h4')[0].innerText = confirmed;
    document.querySelectorAll('.card-body h4')[1].innerText = pending;
    document.querySelectorAll('.card-body h4')[2].innerText = cancelled;
    document.querySelectorAll('.card-body h4')[3].innerText = '$' + revenue.toLocaleString();
}

function loadBookingsTable(bookingsToShow = null) {
    const bookings = bookingsToShow || JSON.parse(localStorage.getItem('bookings')) || [];
    const users = JSON.parse(localStorage.getItem('users')) || [];
    const tbody = document.querySelector('tbody');
    tbody.innerHTML = '';
    bookings.forEach((b, index) => {
        const user = users.find(u => u.email === b.email);
        const name = user ? user.firstName + ' ' + user.lastName : 'Unknown';
        const email = user ? user.email : b.email;
        const status = b.status || 'Pending';
        const badgeClass = status === 'Confirmed' ? 'bg-success' : status === 'Cancelled' ? 'bg-danger' : 'bg-warning';
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>#BK${String(index + 1).padStart(3, '0')}</td>
            <td>
                <div>
                    <div class="fw-bold">${name}</div>
                    <small class="text-muted">${email}</small>
                </div>
            </td>
            <td>${b.package}</td>
            <td>${new Date(b.date).toLocaleDateString()}<br><small class="text-muted">${b.time || 'N/A'}</small></td>
            <td class="fw-bold text-success">$${b.amount || 'N/A'}</td>
            <td><span class="badge ${badgeClass}">${status}</span></td>
            <td>
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-primary" onclick="viewBooking(${index})">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-warning" onclick="editBooking(${index})">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-success" onclick="confirmBooking(${index})">
                        <i class="bi bi-check-circle"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="cancelBooking(${index})">
                        <i class="bi bi-x-circle"></i>
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function filterBookings() {
    const statusFilter = document.getElementById('statusFilter').value;
    const packageFilter = document.getElementById('packageFilter').value;
    const dateFilter = document.getElementById('dateFilter').value;
    let bookings = JSON.parse(localStorage.getItem('bookings')) || [];
    if (statusFilter) {
        bookings = bookings.filter(b => b.status === statusFilter);
    }
    if (packageFilter) {
        bookings = bookings.filter(b => b.package.toLowerCase().includes(packageFilter.toLowerCase()));
    }
    if (dateFilter) {
        bookings = bookings.filter(b => new Date(b.date).toDateString() === new Date(dateFilter).toDateString());
    }
    loadBookingsTable(bookings);
}

function viewBooking(index) {
    const bookings = JSON.parse(localStorage.getItem('bookings')) || [];
    const users = JSON.parse(localStorage.getItem('users')) || [];
    const b = bookings[index];
    const user = users.find(u => u.email === b.email);
    const modal = document.getElementById('viewBookingModal');
    modal.querySelector('.modal-title').innerText = `Booking Details - #BK${String(index + 1).padStart(3, '0')}`;
    modal.querySelector('.modal-body').innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <h6>Customer Information</h6>
                <p><strong>Name:</strong> ${user ? user.firstName + ' ' + user.lastName : 'Unknown'}</p>
                <p><strong>Email:</strong> ${user ? user.email : b.email}</p>
                <p><strong>Phone:</strong> ${user ? user.phone : 'N/A'}</p>
            </div>
            <div class="col-md-6">
                <h6>Booking Details</h6>
                <p><strong>Package:</strong> ${b.package}</p>
                <p><strong>Date & Time:</strong> ${new Date(b.date).toLocaleDateString()} at ${b.time || 'N/A'}</p>
                <p><strong>Amount:</strong> $${b.amount || 'N/A'}</p>
                <p><strong>Status:</strong> <span class="badge ${b.status === 'Confirmed' ? 'bg-success' : b.status === 'Cancelled' ? 'bg-danger' : 'bg-warning'}">${b.status || 'Pending'}</span></p>
            </div>
        </div>
        <hr>
        <h6>Notes</h6>
        <p>${b.notes || 'No notes'}</p>
    `;
    new bootstrap.Modal(modal).show();
}

function editBooking(index) {
    // Placeholder for edit functionality
    alert('Edit booking functionality would be implemented here');
}

function confirmBooking(index) {
    const bookings = JSON.parse(localStorage.getItem('bookings')) || [];
    bookings[index].status = 'Confirmed';
    localStorage.setItem('bookings', JSON.stringify(bookings));
    loadBookingsStats();
    loadBookingsTable();
}

function cancelBooking(index) {
    const bookings = JSON.parse(localStorage.getItem('bookings')) || [];
    bookings[index].status = 'Cancelled';
    localStorage.setItem('bookings', JSON.stringify(bookings));
    loadBookingsStats();
    loadBookingsTable();
}

function clearFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('packageFilter').value = '';
    document.getElementById('dateFilter').value = '';
    loadBookingsTable();
}

function exportBookings() {
    alert('Export functionality would be implemented here');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
