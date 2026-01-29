<?php include '../Php/header.php'; ?>
<div class="container my-5">
    <h1 class="text-center mb-5">Frequently Asked Questions</h1>

    <div class="mb-4">
        <input type="text" id="faqSearch" class="form-control" placeholder="Search FAQs...">
    </div>
    <div class="accordion" id="faqAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                    What should I wear for my self-portrait session?
                </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Wear comfortable clothing that makes you feel confident and reflects your personal style. Solid colors work best for portraits. Avoid busy patterns or logos that might distract from your face.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                    How long does a typical session take?
                </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Our sessions typically last 1-3 hours depending on the package you choose. This includes time for setup, shooting, and consultation with your photographer.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                    When will I receive my edited photos?
                </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    We typically deliver edited photos within 1-2 weeks after your session. You'll receive a private online gallery where you can view and download your images.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                    Do you provide makeup and styling services?
                </button>
            </h2>
            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Makeup and styling services are included in our Premium and Deluxe packages. For Basic packages, we can recommend trusted makeup artists for an additional fee.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                    Can I bring a friend or family member to my session?
                </button>
            </h2>
            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    We recommend keeping sessions focused on you for the best results. However, if you'd like moral support, one person may accompany you. Additional people may affect the session dynamic.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">
                    What if I need to reschedule my appointment?
                </button>
            </h2>
            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    We require 48 hours notice for rescheduling. Same-day cancellations or no-shows may forfeit the session fee. We'll work with you to find a suitable alternative time.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7" aria-expanded="false" aria-controls="faq7">
                    Do you offer refunds?
                </button>
            </h2>
            <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    Refunds are available up to 24 hours before your scheduled session. After that time, credits may be issued for future sessions. Please contact us to discuss your specific situation.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8" aria-expanded="false" aria-controls="faq8">
                    How many photos will I receive?
                </button>
            </h2>
            <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    This depends on your package: Basic (10 edited photos), Premium (25 edited photos), Deluxe (50 edited photos). All photos are professionally edited and retouched.
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <h3>Still have questions?</h3>
        <p class="mb-4">We're here to help! Contact us for personalized assistance.</p>
        <a href="contact.php" class="btn btn-primary">Contact Us</a>
    </div>
</div>
<?php include '../Php/footer.php'; ?>
