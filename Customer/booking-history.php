<?php
include '../Php/header.php';
?>
<script>
// Check if user is logged in
const currentUser = JSON.parse(localStorage.getItem('currentUser'));
if (!currentUser) {
    window.location.href = 'login.php?redirect=booking-history.php';
}

// Get user's bookings from local storage
function getUserBookings() {
    const bookings = JSON.parse(localStorage.getItem('bookings')) || [];
    return bookings.filter(booking => booking.customer_id === currentUser.id);
}

// Get packages from local storage
function getPackages() {
    return JSON.parse(localStorage.getItem('packages')) || [];
}

// Display bookings
function displayBookings(bookings = null) {
    const bookingsList = document.getElementById('bookingsList');
    const userBookings = bookings || getUserBookings();
    const packages = getPackages();

    if (userBookings.length === 0) {
        bookingsList.innerHTML = '<div class="text-center py-5"><p class="text-muted">No bookings found.</p></div>';
        return;
    }

    bookingsList.innerHTML = userBookings.map(booking => {
        const package = packages.find(p => p.id === booking.package_id) || {};
        const bookingDate = new Date(booking.session_date);
        const months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];

        return `
            <div class="booking-item mb-4 p-4 border rounded" data-status="${booking.status}" data-package="${package.name || ''}">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <div class="date-badge">
                            <div class="month">${months[bookingDate.getMonth()]}</div>
                            <div class="day">${bookingDate.getDate()}</div>
                            <div class="year">${bookingDate.getFullYear()}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-1">${package.name || 'Unknown Package'}</h5>
                        <p class="text-muted mb-2">${booking.session_time} at Studio Location</p>
                        <div>
                            <span class="badge bg-${getStatusColor(booking.status)} me-2">${booking.status}</span>
                            <span class="badge bg-primary">${package.name || 'Unknown'}</span>
                        </div>
                    </div>
                    <div class="col-md-2 text-center">
                        <div class="price">$${booking.total_amount || package.price || 0}</div>
                        <small class="text-muted">${booking.payment_status || 'Paid'}</small>
                    </div>
                    <div class="col-md-2 text-end">
                        <div class="btn-group" role="group">
                            <button class="btn btn-sm btn-outline-primary" onclick="viewBooking('${booking.id}')">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-success" onclick="downloadPhotos('${booking.id}')">
                                <i class="bi bi-download"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-info" onclick="leaveReview('${booking.id}')">
                                <i class="bi bi-star"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

function getStatusColor(status) {
    switch (status) {
        case 'completed': return 'success';
        case 'confirmed': return 'primary';
        case 'cancelled': return 'danger';
        default: return 'secondary';
    }
}

function viewBooking(bookingId) {
    const bookings = getUserBookings();
    const booking = bookings.find(b => b.id === bookingId);
    if (!booking) return;

    const packages = getPackages();
    const package = packages.find(p => p.id === booking.package_id) || {};

    document.getElementById('modalPackage').textContent = package.name || 'Unknown Package';
    document.getElementById('modalDate').textContent = booking.session_date;
    document.getElementById('modalTime').textContent = booking.session_time;
    document.getElementById('modalStatus').innerHTML = `<span class="badge bg-${getStatusColor(booking.status)}">${booking.status}</span>`;
    document.getElementById('modalAmount').textContent = `$${booking.total_amount || package.price || 0}`;
    document.getElementById('modalPaymentStatus').textContent = booking.payment_status || 'Paid';

    const modal = new bootstrap.Modal(document.getElementById('viewBookingModal'));
    modal.show();
}

function downloadPhotos(bookingId) {
    alert('Photo download functionality would be implemented here for booking ID: ' + bookingId);
}

function leaveReview(bookingId) {
    alert('Review functionality would be implemented here for booking ID: ' + bookingId);
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    displayBookings();
});
</script>
?>
<div class="container my-5">
    <h1 class="text-center mb-5">Booking History</h1>

    <!-- Filter and Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Search bookings..." id="searchInput">
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="completed">Completed</option>
                        <option value="confirmed">Confirmed</option>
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
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" onclick="clearFilters()">
                        <i class="bi bi-x-circle"></i> Clear
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings List -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="booking-item mb-4 p-4 border rounded">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                <div class="date-badge">
                                    <div class="month">OCT</div>
                                    <div class="day">25</div>
                                    <div class="year">2023</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-1">Premium Portrait Session</h5>
                                <p class="text-muted mb-2">2:00 PM - 4:00 PM at Studio Location</p>
                                <div>
                                    <span class="badge bg-primary me-2">Premium Package</span>
                                    <span class="badge bg-success">Completed</span>
                                </div>
                            </div>
                            <div class="col-md-2 text-center">
                                <div class="price">$199</div>
                                <small class="text-muted">Paid</small>
                            </div>
                            <div class="col-md-2 text-end">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewBookingModal">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-star"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="booking-item mb-4 p-4 border rounded">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                <div class="date-badge">
                                    <div class="month">AUG</div>
                                    <div class="day">15</div>
                                    <div class="year">2023</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-1">Premium Portrait Session</h5>
                                <p class="text-muted mb-2">1:00 PM - 3:00 PM at Studio Location</p>
                                <div>
                                    <span class="badge bg-primary me-2">Premium Package</span>
                                    <span class="badge bg-success">Completed</span>
                                </div>
                            </div>
                            <div class="col-md-2 text-center">
                                <div class="price">$199</div>
                                <small class="text-muted">Paid</small>
                            </div>
                            <div class="col-md-2 text-end">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewBookingModal">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-star"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="booking-item mb-4 p-4 border rounded">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                <div class="date-badge">
                                    <div class="month">JUN</div>
                                    <div class="day">10</div>
                                    <div class="year">2023</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-1">Deluxe Portrait Session</h5>
                                <p class="text-muted mb-2">10:00 AM - 1:00 PM at Studio Location</p>
                                <div>
                                    <span class="badge bg-success me-2">Deluxe Package</span>
                                    <span class="badge bg-success">Completed</span>
                                </div>
                            </div>
                            <div class="col-md-2 text-center">
                                <div class="price">$299</div>
                                <small class="text-muted">Paid</small>
                            </div>
                            <div class="col-md-2 text-end">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewBookingModal">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-star"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="booking-item p-4 border rounded">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                <div class="date-badge">
                                    <div class="month">APR</div>
                                    <div class="day">05</div>
                                    <div class="year">2023</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-1">Basic Portrait Session</h5>
                                <p class="text-muted mb-2">3:00 PM - 4:00 PM at Studio Location</p>
                                <div>
                                    <span class="badge bg-info me-2">Basic Package</span>
                                    <span class="badge bg-success">Completed</span>
                                </div>
                            </div>
                            <div class="col-md-2 text-center">
                                <div class="price">$99</div>
                                <small class="text-muted">Paid</small>
                            </div>
                            <div class="col-md-2 text-end">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewBookingModal">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-star"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Booking Modal -->
<div class="modal fade" id="viewBookingModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Booking Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Session Information</h6>
                        <p><strong>Package:</strong> Premium Portrait Session</p>
                        <p><strong>Date:</strong> October 25, 2023</p>
                        <p><strong>Time:</strong> 2:00 PM - 4:00 PM</p>
                        <p><strong>Location:</strong> Studio Location - 123 Studio St</p>
                        <p><strong>Status:</strong> <span class="badge bg-success">Completed</span></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Payment Details</h6>
                        <p><strong>Total Amount:</strong> $199</p>
                        <p><strong>Payment Status:</strong> <span class="text-success">Paid in Full</span></p>
                        <p><strong>Payment Method:</strong> Credit Card</p>
                        <p><strong>Transaction ID:</strong> TXN-2023-001</p>
                    </div>
                </div>
                <hr>
                <h6>Services Included</h6>
                <ul>
                    <li>2-hour professional photography session</li>
                    <li>25 professionally edited photos</li>
                    <li>Online gallery access</li>
                    <li>USB drive with high-resolution images</li>
                    <li>Makeup consultation</li>
                </ul>
                <hr>
                <h6>Photos</h6>
                <p>Your edited photos are available for download. <a href="#" class="text-decoration-none">Click here to access your gallery</a></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Download Photos</button>
                <button type="button" class="btn btn-info">Leave Review</button>
            </div>
        </div>
    </div>
</div>

<style>
.date-badge {
    background: linear-gradient(135deg, var(--bronze), var(--brown));
    color: white;
    border-radius: 10px;
    padding: 10px;
    display: inline-block;
    text-align: center;
    min-width: 70px;
}

.date-badge .month {
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.date-badge .day {
    font-size: 24px;
    font-weight: bold;
    line-height: 1;
}

.date-badge .year {
    font-size: 12px;
}

.booking-item {
    transition: all 0.3s ease;
}

.booking-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.price {
    font-size: 18px;
    font-weight: bold;
    color: var(--brown);
}
</style>

<script>
function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('packageFilter').value = '';
    filterBookings();
}

function filterBookings() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const statusFilter = document.getElementById('statusFilter').value;
    const packageFilter = document.getElementById('packageFilter').value;
    const bookingItems = document.querySelectorAll('.booking-item');

    bookingItems.forEach(item => {
        const packageName = item.querySelector('h5').textContent.toLowerCase();
        const details = item.querySelector('.text-muted').textContent.toLowerCase();
        const itemStatus = item.dataset.status;
        const itemPackage = item.dataset.package;

        const matchesSearch = packageName.includes(searchTerm) || details.includes(searchTerm);
        const matchesStatus = !statusFilter || itemStatus === statusFilter;
        const matchesPackage = !packageFilter || itemPackage.includes(packageFilter.toLowerCase());

        if (matchesSearch && matchesStatus && matchesPackage) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}

// Event listeners for filters
document.getElementById('searchInput').addEventListener('input', filterBookings);
document.getElementById('statusFilter').addEventListener('change', filterBookings);
document.getElementById('packageFilter').addEventListener('change', filterBookings);

function viewBooking(bookingId) {
    // This would typically make an AJAX call to get booking details
    // For now, we'll show a placeholder modal
    const modal = new bootstrap.Modal(document.getElementById('viewBookingModal'));
    modal.show();
}

function downloadPhotos(bookingId) {
    // This would redirect to a download page or trigger a download
    alert('Photo download functionality would be implemented here for booking ID: ' + bookingId);
}

function leaveReview(bookingId) {
    // This would open a review modal or redirect to a review page
    alert('Review functionality would be implemented here for booking ID: ' + bookingId);
}
</script>
<?php include '../Php/footer.php'; ?>
