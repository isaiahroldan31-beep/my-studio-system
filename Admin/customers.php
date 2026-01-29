<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Customer Management</h2>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary">
                    <i class="bi bi-download"></i> Export List
                </button>
                <button class="btn btn-primary">
                    <i class="bi bi-person-plus"></i> Add Customer
                </button>
            </div>
        </div>

        <!-- Customer Stats -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-people display-4 text-primary mb-2"></i>
                        <h4 class="mb-1">1,247</h4>
                        <p class="text-muted mb-0">Total Customers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-person-check display-4 text-success mb-2"></i>
                        <h4 class="mb-1">892</h4>
                        <p class="text-muted mb-0">Active Customers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-person-plus display-4 text-info mb-2"></i>
                        <h4 class="mb-1">45</h4>
                        <p class="text-muted mb-0">New This Month</p>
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

        <!-- Search and Filter -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" placeholder="Search customers..." id="searchInput">
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="vip">VIP</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="packageFilter">
                            <option value="">All Packages</option>
                            <option value="basic">Basic</option>
                            <option value="premium">Premium</option>
                            <option value="deluxe">Deluxe</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="sortBy">
                            <option value="name">Sort by Name</option>
                            <option value="date">Sort by Join Date</option>
                            <option value="spending">Sort by Total Spending</option>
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

        <!-- Customers Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Total Sessions</th>
                                <th>Total Spent</th>
                                <th>Last Visit</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&w=150&h=150&fit=crop&crop=face" class="rounded-circle me-3" width="40" height="40" alt="Customer">
                                        <div>
                                            <div class="fw-bold">Sarah Johnson</div>
                                            <small class="text-muted">Member since Oct 2022</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>sarah.j@email.com</div>
                                    <small class="text-muted">(555) 123-4567</small>
                                </td>
                                <td>
                                    <span class="badge bg-success">Active</span>
                                    <span class="badge bg-warning ms-1">VIP</span>
                                </td>
                                <td>4</td>
                                <td class="fw-bold text-success">$797</td>
                                <td>Oct 25, 2023</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewCustomerModal">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-envelope"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&w=150&h=150&fit=crop&crop=face" class="rounded-circle me-3" width="40" height="40" alt="Customer">
                                        <div>
                                            <div class="fw-bold">Mike Chen</div>
                                            <small class="text-muted">Member since Mar 2023</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>mike.chen@email.com</div>
                                    <small class="text-muted">(555) 234-5678</small>
                                </td>
                                <td>
                                    <span class="badge bg-success">Active</span>
                                </td>
                                <td>3</td>
                                <td class="fw-bold text-success">$597</td>
                                <td>Oct 24, 2023</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewCustomerModal">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-envelope"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&w=150&h=150&fit=crop&crop=face" class="rounded-circle me-3" width="40" height="40" alt="Customer">
                                        <div>
                                            <div class="fw-bold">Emma Davis</div>
                                            <small class="text-muted">Member since Jul 2023</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>emma.davis@email.com</div>
                                    <small class="text-muted">(555) 345-6789</small>
                                </td>
                                <td>
                                    <span class="badge bg-success">Active</span>
                                </td>
                                <td>2</td>
                                <td class="fw-bold text-success">$398</td>
                                <td>Oct 23, 2023</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewCustomerModal">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-envelope"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&w=150&h=150&fit=crop&crop=face" class="rounded-circle me-3" width="40" height="40" alt="Customer">
                                        <div>
                                            <div class="fw-bold">Alex Rodriguez</div>
                                            <small class="text-muted">Member since Jan 2023</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>alex.rodriguez@email.com</div>
                                    <small class="text-muted">(555) 456-7890</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">Inactive</span>
                                </td>
                                <td>1</td>
                                <td class="fw-bold text-success">$199</td>
                                <td>Aug 15, 2023</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewCustomerModal">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-envelope"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&w=150&h=150&fit=crop&crop=face" class="rounded-circle me-3" width="40" height="40" alt="Customer">
                                        <div>
                                            <div class="fw-bold">Lisa Wang</div>
                                            <small class="text-muted">Member since Sep 2023</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>lisa.wang@email.com</div>
                                    <small class="text-muted">(555) 567-8901</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">New</span>
                                </td>
                                <td>1</td>
                                <td class="fw-bold text-success">$99</td>
                                <td>Oct 20, 2023</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewCustomerModal">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-warning">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-envelope"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav aria-label="Customers pagination" class="mt-4">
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
    </div>
</div>

<!-- View Customer Modal -->
<div class="modal fade" id="viewCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Customer Details - Sarah Johnson</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&w=400&h=400&fit=crop&crop=face" class="img-fluid rounded mb-3" alt="Customer Photo">
                        <div class="text-center">
                            <h5>Sarah Johnson</h5>
                            <p class="text-muted">Member since October 2022</p>
                            <span class="badge bg-success">Active</span>
                            <span class="badge bg-warning ms-1">VIP</span>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Contact Information</h6>
                                <p><strong>Email:</strong> sarah.j@email.com</p>
                                <p><strong>Phone:</strong> (555) 123-4567</p>
                                <p><strong>Address:</strong> 123 Main St, City, State 12345</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Statistics</h6>
                                <p><strong>Total Sessions:</strong> 4</p>
                                <p><strong>Total Spent:</strong> $797</p>
                                <p><strong>Average Rating:</strong> 5.0 ⭐</p>
                                <p><strong>Last Visit:</strong> October 25, 2023</p>
                            </div>
                        </div>
                        <hr>
                        <h6>Booking History</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Package</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Oct 25, 2023</td>
                                        <td>Premium</td>
                                        <td>$199</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>Aug 15, 2023</td>
                                        <td>Premium</td>
                                        <td>$199</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>Jun 10, 2023</td>
                                        <td>Basic</td>
                                        <td>$99</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>Apr 5, 2023</td>
                                        <td>Deluxe</td>
                                        <td>$299</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <h6>Preferences</h6>
                        <p><strong>Preferred Time:</strong> Morning</p>
                        <p><strong>Favorite Package:</strong> Premium</p>
                        <p><strong>Special Notes:</strong> Prefers natural lighting, allergic to certain makeup products</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Edit Customer</button>
                <button type="button" class="btn btn-info">Send Message</button>
            </div>
        </div>
    </div>
</div>

<script>
function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('packageFilter').value = '';
    document.getElementById('sortBy').value = 'name';
}

// Simple search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');

    rows.forEach(row => {
        const customerName = row.cells[0].textContent.toLowerCase();
        const customerEmail = row.cells[1].textContent.toLowerCase();

        if (customerName.includes(searchTerm) || customerEmail.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
