<?php include '../Php/header.php'; ?>
<div class="container my-5">
    <h1 class="text-center mb-5">Contact Us</h1>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-4">Get In Touch</h3>
                    <form id="contactForm">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" placeholder="Your full name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" placeholder="your@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" placeholder="(555) 123-4567">
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <select class="form-select" id="subject" required>
                                <option selected disabled>Choose a subject</option>
                                <option value="booking">Booking Inquiry</option>
                                <option value="packages">Package Information</option>
                                <option value="reschedule">Reschedule Request</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="Tell us how we can help you..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                    <div id="contactMessage" class="mt-3"></div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h3 class="card-title mb-4">Visit Our Studio</h3>
                    <div class="mb-3">
                        <h5><i class="bi bi-geo-alt text-primary me-2"></i>Address</h5>
                        <p class="mb-0">123 Studio Street<br>Photography District<br>City, State 12345</p>
                    </div>
                    <div class="mb-3">
                        <h5><i class="bi bi-telephone text-primary me-2"></i>Phone</h5>
                        <p class="mb-0">(555) 123-4567</p>
                    </div>
                    <div class="mb-3">
                        <h5><i class="bi bi-envelope text-primary me-2"></i>Email</h5>
                        <p class="mb-0">info@mystudio.com</p>
                    </div>
                    <div class="mb-3">
                        <h5><i class="bi bi-clock text-primary me-2"></i>Hours</h5>
                        <p class="mb-0">
                            Monday - Friday: 9:00 AM - 7:00 PM<br>
                            Saturday: 8:00 AM - 5:00 PM<br>
                            Sunday: Closed
                        </p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-4">Follow Us</h3>
                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-outline-primary"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-outline-primary"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-outline-primary"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="btn btn-outline-primary"><i class="bi bi-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Placeholder -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div style="height: 400px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                        <div class="text-center">
                            <i class="bi bi-geo-alt display-4 text-muted mb-3"></i>
                            <h4 class="text-muted">Interactive Map</h4>
                            <p class="text-muted">Map integration would be displayed here</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value;
        if (!name || !email || !subject || !message) {
            document.getElementById('contactMessage').innerHTML = '<div class="alert alert-danger">Please fill in all required fields.</div>';
            return;
        }
        const contactMessage = {
            name,
            email,
            phone,
            subject,
            message,
            timestamp: new Date().toISOString()
        };
        const messages = JSON.parse(localStorage.getItem('contactMessages')) || [];
        messages.push(contactMessage);
        localStorage.setItem('contactMessages', JSON.stringify(messages));
        document.getElementById('contactMessage').innerHTML = '<div class="alert alert-success">Thank you for your message! We will get back to you soon.</div>';
        document.getElementById('contactForm').reset();
    });
});
</script>
<?php include '../Php/footer.php'; ?>
