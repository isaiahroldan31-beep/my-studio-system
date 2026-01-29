<?php include '../Php/header.php'; ?>
<div class="container-fluid p-0">
    <!-- Hero Section -->
    <section class="bg-image" style="background-image: url('https://images.unsplash.com/photo-1606788075819-c2d3827d0ce5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80'); background-size: cover; background-position: center; height: 80vh;">
        <div class="d-flex align-items-center justify-content-center h-100 bg-dark bg-opacity-50">
            <div class="text-center text-white">
                <h1 class="display-4 fw-bold mb-4">Welcome to My Studio</h1>
                <p class="lead mb-4">Professional Self Portrait Photography</p>
                <a href="packages.php" class="btn btn-primary btn-lg me-3">View Packages</a>
                <a href="booking.php" class="btn btn-outline-light btn-lg">Book Now</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="mb-4">Capture Your Best Self</h2>
                    <p class="mb-4">At My Studio, we specialize in professional self-portrait photography that brings out your natural beauty and confidence. Our experienced photographers use state-of-the-art equipment to create stunning images you'll treasure forever.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Professional lighting and equipment</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Experienced photographers</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Quick turnaround time</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>High-quality digital images</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1542038784456-1ea8e935640e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" class="img-fluid rounded shadow" alt="Photography Studio">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Our Services</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-camera display-4 text-primary mb-3"></i>
                            <h5 class="card-title">Professional Photography</h5>
                            <p class="card-text">High-quality self-portrait sessions with professional equipment and expert guidance.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-palette display-4 text-primary mb-3"></i>
                            <h5 class="card-title">Expert Editing</h5>
                            <p class="card-text">Professional photo editing to enhance your natural beauty and create stunning results.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-clock display-4 text-primary mb-3"></i>
                            <h5 class="card-title">Quick Delivery</h5>
                            <p class="card-text">Fast turnaround times so you can enjoy your beautiful photos as soon as possible.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Carousel Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Our Work</h2>
            <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="2"></button>
                    <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="3"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&w=1200&h=600&fit=crop&crop=face" class="d-block w-100 rounded" alt="Portrait 1" style="height: 500px; object-fit: cover;">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Professional Headshots</h5>
                            <p>Perfect for LinkedIn profiles and professional use</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&w=1200&h=600&fit=crop&crop=face" class="d-block w-100 rounded" alt="Portrait 2" style="height: 500px; object-fit: cover;">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Natural Beauty</h5>
                            <p>Capturing your authentic self with professional lighting</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&w=1200&h=600&fit=crop&crop=face" class="d-block w-100 rounded" alt="Portrait 3" style="height: 500px; object-fit: cover;">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Creative Sessions</h5>
                            <p>Unique and artistic self-portrait experiences</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&w=1200&h=600&fit=crop&crop=face" class="d-block w-100 rounded" alt="Portrait 4" style="height: 500px; object-fit: cover;">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Corporate Portraits</h5>
                            <p>Professional headshots for business and branding</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Sample Images Grid Gallery -->
    <section class="py-5">
        <div class="container-fluid px-0">
            <h2 class="text-center mb-5">Sample Gallery</h2>
            <div class="row g-0">
                <div class="col-md-3 col-sm-6">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&w=300&h=400&fit=crop&crop=face" class="img-fluid w-100" alt="Sample 1" style="height: 300px; object-fit: cover;">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&w=300&h=400&fit=crop&crop=face" class="img-fluid w-100" alt="Sample 2" style="height: 300px; object-fit: cover;">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&w=300&h=400&fit=crop&crop=face" class="img-fluid w-100" alt="Sample 3" style="height: 300px; object-fit: cover;">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&w=300&h=400&fit=crop&crop=face" class="img-fluid w-100" alt="Sample 4" style="height: 300px; object-fit: cover;">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&w=300&h=400&fit=crop&crop=face" class="img-fluid w-100" alt="Sample 5" style="height: 300px; object-fit: cover;">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&w=300&h=400&fit=crop&crop=face" class="img-fluid w-100" alt="Sample 6" style="height: 300px; object-fit: cover;">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?ixlib=rb-4.0.3&w=300&h=400&fit=crop&crop=face" class="img-fluid w-100" alt="Sample 7" style="height: 300px; object-fit: cover;">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?ixlib=rb-4.0.3&w=300&h=400&fit=crop&crop=face" class="img-fluid w-100" alt="Sample 8" style="height: 300px; object-fit: cover;">
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="packages.php" class="btn btn-primary">View More Samples</a>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">How It Works</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">
                            1
                        </div>
                        <h4 class="mb-3">Choose Your Package</h4>
                        <p class="text-muted">Browse our three professional packages and select the one that best fits your needs and budget.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">
                            2
                        </div>
                        <h4 class="mb-3">Book Your Session</h4>
                        <p class="text-muted">Select your preferred date and time. We'll confirm your booking and send you preparation tips.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">
                            3
                        </div>
                        <h4 class="mb-3">Enjoy Your Photos</h4>
                        <p class="text-muted">Arrive for your session, relax, and let us capture your best self. Receive your edited photos within 5-7 days.</p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="booking.php" class="btn btn-primary btn-lg">Start Booking Now</a>
            </div>
        </div>
    </section>



    <!-- CTA Section -->
    <section class="py-5" style="background-color: var(--bronze); color: white;">
        <div class="container text-center">
            <h2 class="mb-4">Ready to Book Your Session?</h2>
            <p class="lead mb-4">Join hundreds of satisfied customers who have captured their best selves with us.</p>
            <a href="packages.php" class="btn btn-light btn-lg">View Our Packages</a>
        </div>
    </section>
</div>
<?php include '../Php/footer.php'; ?>
