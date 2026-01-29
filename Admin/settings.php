<?php

include 'header.php';
include 'sidebar.php';
?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Settings</h2>
            <button class="btn btn-primary">
                <i class="bi bi-check-circle"></i> Save Changes
            </button>
        </div>

        <!-- Image Upload Section -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Upload Customer Display Images</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($message)) echo $message; ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="imageName" class="form-label">Image Name</label>
                            <input type="text" class="form-control" id="imageName" name="imageName" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="altText" class="form-label">Alt Text</label>
                            <input type="text" class="form-control" id="altText" name="altText" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="displaySection" class="form-label">Display Section</label>
                            <select class="form-control" id="displaySection" name="displaySection" required>
                                <option value="hero">Hero Section</option>
                                <option value="gallery">Gallery</option>
                                <option value="carousel">Carousel</option>
                                <option value="about">About Section</option>
                                <option value="general">General</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="imageFile" class="form-label">Select Image</label>
                            <input type="file" class="form-control" id="imageFile" name="imageFile" accept="image/*" required>
                            <div class="form-text">Allowed formats: JPG, PNG, GIF. Max size: 5MB</div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload Image</button>
                </form>
            </div>
        </div>

        <!-- Existing Images -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">Existing Images</h5>
            </div>
            <div class="card-body">
                <?php if (empty($existing_images)): ?>
                    <p class="text-muted">No images uploaded yet.</p>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($existing_images as $image): ?>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <img src="<?php echo htmlspecialchars($image['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($image['alt_text']); ?>" style="height: 200px; object-fit: cover;">
                                    <div class="card-body">
                                        <h6 class="card-title"><?php echo htmlspecialchars($image['image_name']); ?></h6>
                                        <p class="card-text small text-muted">Section: <?php echo htmlspecialchars($image['display_section']); ?></p>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteImage(<?php echo $image['image_id']; ?>)">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        </div>
    </div>
</div>

<!-- Mobile Overlay -->
<div class="mobile-overlay" id="mobileOverlay"></div>

<script>
function deleteImage(imageId) {
    if (confirm('Are you sure you want to delete this image?')) {
        // TODO: Implement delete functionality
        alert('Delete functionality not implemented yet.');
    }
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
