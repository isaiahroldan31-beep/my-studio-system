<?php include '../Php/header.php'; ?>
<div class="container my-5">
    <h1 class="text-center mb-5">Our Packages</h1>
    <div class="row" id="packagesContainer">
        <!-- Packages will be loaded here -->
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const packages = JSON.parse(localStorage.getItem('packages')) || [
        { name: 'Basic Package', price: 99, features: ['1-hour session', '10 edited photos', 'Online gallery'], color: 'primary' },
        { name: 'Premium Package', price: 199, features: ['2-hour session', '25 edited photos', 'Online gallery + USB', 'Makeup consultation'], color: 'success' },
        { name: 'Deluxe Package', price: 299, features: ['3-hour session', '50 edited photos', 'Online gallery + USB + Prints', 'Makeup & styling', 'Wardrobe consultation'], color: 'warning' }
    ];
    // Save default if not present
    if (!localStorage.getItem('packages')) {
        localStorage.setItem('packages', JSON.stringify(packages));
    }
    const container = document.getElementById('packagesContainer');
    packages.forEach(pkg => {
        const card = document.createElement('div');
        card.className = 'col-md-4 mb-4';
        card.innerHTML = `
            <div class="card h-100">
                <div class="card-header bg-${pkg.color} text-white">
                    <h5 class="card-title">${pkg.name}</h5>
                </div>
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">$${pkg.price}</h6>
                    <ul class="list-unstyled">
                        ${pkg.features.map(f => `<li><i class="bi bi-check-circle"></i> ${f}</li>`).join('')}
                    </ul>
                </div>
                <div class="card-footer">
                    <button class="btn btn-${pkg.color} w-100 book-btn" data-package="${pkg.name}">Book Now</button>
                </div>
            </div>
        `;
        container.appendChild(card);
    });
    // Add event listeners to book buttons
    document.querySelectorAll('.book-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const packageName = this.getAttribute('data-package');
            localStorage.setItem('selectedPackage', packageName);
            window.location.href = 'booking.php';
        });
    });
});
</script>
<?php include '../Php/footer.php'; ?>
