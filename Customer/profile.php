<?php include '../Php/header.php'; ?>
<div class="container my-5">
    <h1 class="text-center mb-5">My Profile</h1>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <!-- Profile Picture and Basic Info -->
            <div class="card border-0 shadow-sm text-center mb-4">
                <div class="card-body">
                    <div class="mb-3">
                    <img id="profilePic" src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=387&q=80" class="rounded-circle" alt="Profile Picture" style="width: 120px; height: 120px; object-fit: cover;">
                    </div>
                    <h4>Jane Doe</h4>
                    <p class="text-muted">Member since October 2023</p>
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editPhotoModal">
                        <i class="bi bi-camera"></i> Change Photo
                    </button>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Quick Stats</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Sessions:</span>
                        <strong>4</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Photos Received:</span>
                        <strong>75</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Favorite Package:</span>
                        <strong>Premium</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Total Spent:</span>
                        <strong>$797</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Personal Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Personal Information</h5>
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">First Name</label>
                            <p id="firstName">Jane</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Last Name</label>
                            <p id="lastName">Doe</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <p id="email">jane.doe@email.com</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Phone</label>
                            <p id="phone">(555) 123-4567</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Date of Birth</label>
                            <p id="dob">January 15, 1990</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Gender</label>
                            <p id="gender">Female</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preferences -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Photography Preferences</h5>
                    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editPreferencesModal">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Preferred Session Time</label>
                            <p id="preferredTime">Morning (9 AM - 12 PM)</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Preferred Package</label>
                            <p id="preferredPackage">Premium Package</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Style Preferences</label>
                            <p id="stylePreferences">Natural, Professional, Glamour</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Special Requirements</label>
                            <p id="specialReq">Allergic to certain makeup products</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Settings -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Account Settings</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-1">Email Notifications</h6>
                            <p class="text-muted small mb-0">Receive updates about your bookings and promotions</p>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-1">SMS Notifications</h6>
                            <p class="text-muted small mb-0">Receive text reminders about your sessions</p>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="smsNotifications" checked>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-1">Newsletter</h6>
                            <p class="text-muted small mb-0">Receive our monthly newsletter with tips and offers</p>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="newsletter" checked>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#changePasswordModal">Change Password</button>
                        <button class="btn btn-outline-danger">Delete Account</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editFirstName" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="editFirstName" value="Jane">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editLastName" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="editLastName" value="Doe">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" value="jane.doe@email.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editPhone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="editPhone" value="(555) 123-4567">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editDob" class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" id="editDob" value="1990-01-15">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editGender" class="form-label">Gender</label>
                            <select class="form-select" id="editGender">
                                <option value="female" selected>Female</option>
                                <option value="male">Male</option>
                                <option value="other">Other</option>
                                <option value="prefer-not">Prefer not to say</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Preferences Modal -->
<div class="modal fade" id="editPreferencesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Preferences</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label for="preferredTime" class="form-label">Preferred Session Time</label>
                        <select class="form-select" id="preferredTime">
                            <option value="morning" selected>Morning (9 AM - 12 PM)</option>
                            <option value="afternoon">Afternoon (12 PM - 5 PM)</option>
                            <option value="evening">Evening (5 PM - 8 PM)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="preferredPackage" class="form-label">Preferred Package</label>
                        <select class="form-select" id="preferredPackage">
                            <option value="basic">Basic Package</option>
                            <option value="premium" selected>Premium Package</option>
                            <option value="deluxe">Deluxe Package</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="stylePreferences" class="form-label">Style Preferences</label>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="natural" checked>
                                    <label class="form-check-label" for="natural">Natural</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="professional" checked>
                                    <label class="form-check-label" for="professional">Professional</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="glamour" checked>
                                    <label class="form-check-label" for="glamour">Glamour</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="vintage">
                                    <label class="form-check-label" for="vintage">Vintage</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="specialReq" class="form-label">Special Requirements</label>
                        <textarea class="form-control" id="specialReq" rows="3">Allergic to certain makeup products</textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Save Preferences</button>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label for="currentPassword" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="currentPassword">
                    </div>
                    <div class="mb-3">
                        <label for="newPassword" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="newPassword">
                    </div>
                    <div class="mb-3">
                        <label for="confirmNewPassword" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirmNewPassword">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Change Password</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Photo Modal -->
<div class="modal fade" id="editPhotoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Profile Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=387&q=80" class="rounded-circle mb-3" alt="Current Photo" style="width: 100px; height: 100px; object-fit: cover;">
                </div>
                <div class="mb-3">
                    <label for="photoUpload" class="form-label">Choose new photo</label>
                    <input class="form-control" type="file" id="photoUpload" accept="image/*">
                </div>
                <p class="text-muted small">Maximum file size: 5MB. Supported formats: JPG, PNG, GIF</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Upload Photo</button>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentUser = JSON.parse(localStorage.getItem('currentUser'));
    if (!currentUser) {
        window.location.href = 'login.php';
        return;
    }
    // Populate profile
    document.getElementById('firstName').innerText = currentUser.firstName || 'Jane';
    document.getElementById('lastName').innerText = currentUser.lastName || 'Doe';
    document.getElementById('email').innerText = currentUser.email || 'jane.doe@email.com';
    document.getElementById('phone').innerText = currentUser.phone || '(555) 123-4567';
    document.getElementById('dob').innerText = currentUser.dob || 'January 15, 1990';
    document.getElementById('gender').innerText = currentUser.gender || 'Female';
    if (currentUser.photoUrl) {
        document.getElementById('profilePic').src = currentUser.photoUrl;
    }
    // Populate preferences
    if (currentUser.preferences) {
        document.getElementById('preferredTime').innerText = currentUser.preferences.time || 'Morning (9 AM - 12 PM)';
        document.getElementById('preferredPackage').innerText = currentUser.preferences.package || 'Premium Package';
        document.getElementById('stylePreferences').innerText = currentUser.preferences.styles ? currentUser.preferences.styles.join(', ') : 'Natural, Professional, Glamour';
        document.getElementById('specialReq').innerText = currentUser.preferences.specialReq || 'Allergic to certain makeup products';
    }
    // Populate modal values
    document.getElementById('editFirstName').value = currentUser.firstName || 'Jane';
    document.getElementById('editLastName').value = currentUser.lastName || 'Doe';
    document.getElementById('editEmail').value = currentUser.email || 'jane.doe@email.com';
    document.getElementById('editPhone').value = currentUser.phone || '(555) 123-4567';
    document.getElementById('editDob').value = currentUser.dob || '1990-01-15';
    document.getElementById('editGender').value = currentUser.gender || 'female';
    // For preferences modal
    if (currentUser.preferences) {
        document.getElementById('preferredTime').value = currentUser.preferences.time || 'morning';
        document.getElementById('preferredPackage').value = currentUser.preferences.package || 'premium';
        // for checkboxes, set checked
        if (currentUser.preferences.styles) {
            currentUser.preferences.styles.forEach(style => {
                const el = document.getElementById(style);
                if (el) el.checked = true;
            });
        }
        document.getElementById('specialReq').value = currentUser.preferences.specialReq || '';
    }
    // Event listeners
    // Save profile
    document.querySelector('#editProfileModal .btn-primary').addEventListener('click', function() {
        currentUser.firstName = document.getElementById('editFirstName').value;
        currentUser.lastName = document.getElementById('editLastName').value;
        currentUser.email = document.getElementById('editEmail').value;
        currentUser.phone = document.getElementById('editPhone').value;
        currentUser.dob = document.getElementById('editDob').value;
        currentUser.gender = document.getElementById('editGender').value;
        // Update localStorage
        localStorage.setItem('currentUser', JSON.stringify(currentUser));
        const users = JSON.parse(localStorage.getItem('users')) || [];
        const index = users.findIndex(u => u.email === currentUser.email);
        if (index !== -1) {
            users[index] = currentUser;
            localStorage.setItem('users', JSON.stringify(users));
        }
        // Update display
        document.getElementById('firstName').innerText = currentUser.firstName;
        document.getElementById('lastName').innerText = currentUser.lastName;
        document.getElementById('email').innerText = currentUser.email;
        document.getElementById('phone').innerText = currentUser.phone;
        document.getElementById('dob').innerText = currentUser.dob;
        document.getElementById('gender').innerText = currentUser.gender;
        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('editProfileModal'));
        modal.hide();
    });
    // Save preferences
    document.querySelector('#editPreferencesModal .btn-primary').addEventListener('click', function() {
        if (!currentUser.preferences) currentUser.preferences = {};
        currentUser.preferences.time = document.getElementById('preferredTime').value;
        currentUser.preferences.package = document.getElementById('preferredPackage').value;
        const styles = [];
        ['natural', 'professional', 'glamour', 'vintage'].forEach(id => {
            if (document.getElementById(id).checked) styles.push(id);
        });
        currentUser.preferences.styles = styles;
        currentUser.preferences.specialReq = document.getElementById('specialReq').value;
        // Update localStorage
        localStorage.setItem('currentUser', JSON.stringify(currentUser));
        const users = JSON.parse(localStorage.getItem('users')) || [];
        const index = users.findIndex(u => u.email === currentUser.email);
        if (index !== -1) {
            users[index] = currentUser;
            localStorage.setItem('users', JSON.stringify(users));
        }
        // Update display
        document.getElementById('preferredTime').innerText = currentUser.preferences.time;
        document.getElementById('preferredPackage').innerText = currentUser.preferences.package;
        document.getElementById('stylePreferences').innerText = styles.join(', ');
        document.getElementById('specialReq').innerText = currentUser.preferences.specialReq;
        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('editPreferencesModal'));
        modal.hide();
    });
    // Change password
    document.querySelector('#changePasswordModal .btn-primary').addEventListener('click', function() {
        const currentPass = document.getElementById('currentPassword').value;
        const newPass = document.getElementById('newPassword').value;
        const confirmPass = document.getElementById('confirmNewPassword').value;
        if (currentPass !== currentUser.password) {
            alert('Current password is incorrect');
            return;
        }
        if (newPass !== confirmPass) {
            alert('New passwords do not match');
            return;
        }
        currentUser.password = newPass;
        // Update localStorage
        localStorage.setItem('currentUser', JSON.stringify(currentUser));
        const users = JSON.parse(localStorage.getItem('users')) || [];
        const index = users.findIndex(u => u.email === currentUser.email);
        if (index !== -1) {
            users[index] = currentUser;
            localStorage.setItem('users', JSON.stringify(users));
        }
        alert('Password changed successfully');
        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('changePasswordModal'));
        modal.hide();
    });
    // Photo upload
    document.querySelector('#editPhotoModal .btn-primary').addEventListener('click', function() {
        const fileInput = document.getElementById('photoUpload');
        const file = fileInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                currentUser.photoUrl = e.target.result;
                localStorage.setItem('currentUser', JSON.stringify(currentUser));
                const users = JSON.parse(localStorage.getItem('users')) || [];
                const index = users.findIndex(u => u.email === currentUser.email);
                if (index !== -1) {
                    users[index] = currentUser;
                    localStorage.setItem('users', JSON.stringify(users));
                }
                document.getElementById('profilePic').src = currentUser.photoUrl;
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('editPhotoModal'));
                modal.hide();
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
<?php include '../Php/footer.php'; ?>
