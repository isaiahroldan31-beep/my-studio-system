<?php include '../Php/header.php'; ?>
<section class="py-5 bg-light" id="gallery-section">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: var(--brown);">Our Gallery</h1>
        <p class="text-center mb-4 text-muted">Explore our collection of stunning self-portrait photography</p>

        <!-- Masonry Grid Container -->
        <div class="masonry-grid" id="galleryGrid">
            <!-- Image 1 - Large Vertical -->
            <div class="masonry-item large-vertical">
                <div class="gallery-image-container">
                    <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&w=400&h=600&fit=crop&crop=face" alt="Professional Headshot" class="gallery-image">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Professional Headshot</h5>
                            <p>Perfect for LinkedIn profiles</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image 2 - Square -->
            <div class="masonry-item square">
                <div class="gallery-image-container">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&w=400&h=400&fit=crop&crop=face" alt="Natural Beauty Portrait" class="gallery-image">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Natural Beauty</h5>
                            <p>Captured with soft lighting</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image 3 - Horizontal -->
            <div class="masonry-item horizontal">
                <div class="gallery-image-container">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&w=600&h=400&fit=crop&crop=face" alt="Creative Session" class="gallery-image">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Creative Session</h5>
                            <p>Artistic self-expression</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image 4 - Vertical -->
            <div class="masonry-item vertical">
                <div class="gallery-image-container">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&w=300&h=500&fit=crop&crop=face" alt="Corporate Portrait" class="gallery-image">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Corporate Portrait</h5>
                            <p>Business professional look</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image 5 - Square -->
            <div class="masonry-item square">
                <div class="gallery-image-container">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&w=400&h=400&fit=crop&crop=face" alt="Casual Portrait" class="gallery-image">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Casual Portrait</h5>
                            <p>Relaxed and approachable</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image 6 - Large Horizontal -->
            <div class="masonry-item large-horizontal">
                <div class="gallery-image-container">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&w=800&h=400&fit=crop&crop=face" alt="Group Session" class="gallery-image">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Group Session</h5>
                            <p>Multiple looks in one session</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image 7 - Vertical -->
            <div class="masonry-item vertical">
                <div class="gallery-image-container">
                    <img src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?ixlib=rb-4.0.3&w=300&h=500&fit=crop&crop=face" alt="Studio Lighting" class="gallery-image">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Studio Lighting</h5>
                            <p>Professional studio setup</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image 8 - Square -->
            <div class="masonry-item square">
                <div class="gallery-image-container">
                    <img src="https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?ixlib=rb-4.0.3&w=400&h=400&fit=crop&crop=face" alt="Outdoor Session" class="gallery-image">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Outdoor Session</h5>
                            <p>Natural light photography</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image 9 - Horizontal -->
            <div class="masonry-item horizontal">
                <div class="gallery-image-container">
                    <img src="https://images.unsplash.com/photo-1493666438817-866a91353ca9?ixlib=rb-4.0.3&w=600&h=400&fit=crop&crop=face" alt="Fashion Portrait" class="gallery-image">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Fashion Portrait</h5>
                            <p>Style and personality</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image 10 - Square -->
            <div class="masonry-item square">
                <div class="gallery-image-container">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&w=400&h=400&fit=crop&crop=face" alt="Classic Portrait" class="gallery-image">
                    <div class="gallery-overlay">
                        <div class="gallery-overlay-content">
                            <h5>Classic Portrait</h5>
                            <p>Timeless elegance</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- View More Button -->
        <div class="text-center mt-5">
            <a href="packages.php" class="btn btn-primary btn-lg px-4 py-3" style="background-color: var(--bronze); border-color: var(--bronze);">
                <i class="bi bi-camera me-2"></i>Book Your Session
            </a>
        </div>
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const gallery = JSON.parse(localStorage.getItem('gallery')) || [
        { src: 'https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&w=400&h=600&fit=crop&crop=face', alt: 'Professional Headshot', title: 'Professional Headshot', desc: 'Perfect for LinkedIn profiles', size: 'large-vertical' },
        { src: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&w=400&h=400&fit=crop&crop=face', alt: 'Natural Beauty Portrait', title: 'Natural Beauty', desc: 'Captured with soft lighting', size: 'square' },
        { src: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&w=600&h=400&fit=crop&crop=face', alt: 'Creative Session', title: 'Creative Session', desc: 'Artistic self-expression', size: 'horizontal' },
        { src: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&w=300&h=500&fit=crop&crop=face', alt: 'Corporate Portrait', title: 'Corporate Portrait', desc: 'Business professional look', size: 'vertical' },
        { src: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&w=400&h=400&fit=crop&crop=face', alt: 'Casual Portrait', title: 'Casual Portrait', desc: 'Relaxed and approachable', size: 'square' },
        { src: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&w=800&h=400&fit=crop&crop=face', alt: 'Group Session', title: 'Group Session', desc: 'Multiple looks in one session', size: 'large-horizontal' },
        { src: 'https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?ixlib=rb-4.0.3&w=300&h=500&fit=crop&crop=face', alt: 'Studio Lighting', title: 'Studio Lighting', desc: 'Professional studio setup', size: 'vertical' },
        { src: 'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?ixlib=rb-4.0.3&w=400&h=400&fit=crop&crop=face', alt: 'Outdoor Session', title: 'Outdoor Session', desc: 'Natural light photography', size: 'square' },
        { src: 'https://images.unsplash.com/photo-1493666438817-866a91353ca9?ixlib=rb-4.0.3&w=600&h=400&fit=crop&crop=face', alt: 'Fashion Portrait', title: 'Fashion Portrait', desc: 'Style and personality', size: 'horizontal' },
        { src: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&w=400&h=400&fit=crop&crop=face', alt: 'Classic Portrait', title: 'Classic Portrait', desc: 'Timeless elegance', size: 'square' }
    ];
    // Save default if not present
    if (!localStorage.getItem('gallery')) {
        localStorage.setItem('gallery', JSON.stringify(gallery));
    }
    const grid = document.getElementById('galleryGrid');
    grid.innerHTML = ''; // Clear existing
    gallery.forEach(img => {
        const item = document.createElement('div');
        item.className = `masonry-item ${img.size}`;
        item.innerHTML = `
            <div class="gallery-image-container">
                <img src="${img.src}" alt="${img.alt}" class="gallery-image">
                <div class="gallery-overlay">
                    <div class="gallery-overlay-content">
                        <h5>${img.title}</h5>
                        <p>${img.desc}</p>
                    </div>
                </div>
            </div>
        `;
        grid.appendChild(item);
    });
});
</script>
<style>
/* Masonry Grid Styles */
:root {
    --brown: #8B4513;
    --bronze: #CD7F32;
    --ivory: #FFFFF0;
    --beige: #F5F5DC;
}

.masonry-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    grid-auto-rows: 200px;
    gap: 15px;
    margin-bottom: 2rem;
}

/* Different masonry item sizes */
.masonry-item {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.masonry-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.masonry-item.square {
    grid-row: span 1;
}

.masonry-item.vertical {
    grid-row: span 2;
}

.masonry-item.horizontal {
    grid-column: span 2;
    grid-row: span 1;
}

.masonry-item.large-vertical {
    grid-row: span 3;
}

.masonry-item.large-horizontal {
    grid-column: span 3;
    grid-row: span 1;
}

/* Gallery Image Container */
.gallery-image-container {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.gallery-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-image-container:hover .gallery-image {
    transform: scale(1.05);
}

/* Overlay Styles */
.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, rgba(139, 69, 19, 0.8), rgba(205, 127, 50, 0.8));
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-image-container:hover .gallery-overlay {
    opacity: 1;
}

.gallery-overlay-content {
    text-align: center;
    color: white;
    padding: 20px;
}

.gallery-overlay-content h5 {
    margin-bottom: 8px;
    font-weight: bold;
    font-size: 1.1rem;
}

.gallery-overlay-content p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.9;
}

/* Responsive Design */
@media (max-width: 768px) {
    .masonry-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        grid-auto-rows: 150px;
        gap: 10px;
    }

    .masonry-item.horizontal,
    .masonry-item.large-horizontal {
        grid-column: span 1;
    }

    .masonry-item.large-vertical {
        grid-row: span 2;
    }

    .gallery-overlay-content {
        padding: 15px;
    }

    .gallery-overlay-content h5 {
        font-size: 1rem;
    }

    .gallery-overlay-content p {
        font-size: 0.8rem;
    }
}

@media (max-width: 480px) {
    .masonry-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        grid-auto-rows: 120px;
        gap: 8px;
    }

    .masonry-item.vertical,
    .masonry-item.large-vertical {
        grid-row: span 1;
    }
}

/* Section Styling */
#gallery-section {
    background-color: var(--ivory);
}

#gallery-section h2 {
    color: var(--brown);
    margin-bottom: 1rem;
}

#gallery-section .text-muted {
    color: var(--brown) !important;
    opacity: 0.7;
}
</style>
