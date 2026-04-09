<?php
require_once 'config/config.php';

// Get FAQ items
$faqItems = fetchAll("SELECT * FROM faq WHERE status = 'active' ORDER BY sort_order, question");

$pageTitle = 'FAQ - ' . SITE_NAME;
$metaDescription = 'Frequently asked questions about MALNADHONEY food products and services.';
$metaKeywords = 'FAQ, frequently asked questions, help, support';

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-5" style="background-color: var(--surface);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-3">Frequently Asked Questions</h1>
                <p class="text-muted">Find answers to common questions about our food products and services</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Content -->
<section class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8 mx-auto">
                <!-- Search FAQ -->
                <div class="mb-4">
                    <input type="text" id="faq-search" class="form-control" placeholder="Search FAQ..." onkeyup="searchFAQ()">
                </div>
                
                <!-- FAQ Categories -->
                <div class="mb-4">
                    <div class="d-flex gap-2 flex-wrap">
                        <button onclick="filterFAQ('all')" class="btn btn-outline-primary active">All</button>
                        <button onclick="filterFAQ('general')" class="btn btn-outline-primary">General</button>
                        <button onclick="filterFAQ('payment')" class="btn btn-outline-primary">Payment</button>
                        <button onclick="filterFAQ('downloads')" class="btn btn-outline-primary">Downloads</button>
                        <button onclick="filterFAQ('refunds')" class="btn btn-outline-primary">Refunds</button>
                        <button onclick="filterFAQ('account')" class="btn btn-outline-primary">Account</button>
                    </div>
                </div>
                
                <!-- FAQ Items -->
                <div id="faq-container">
                    <?php if (!empty($faqItems)): ?>
                        <?php foreach ($faqItems as $index => $faq): ?>
                            <div class="card mb-3 faq-item" data-category="<?php echo htmlspecialchars($faq['category'] ?? 'general'); ?>">
                                <div class="card-header">
                                    <button class="btn btn-link w-100 text-start text-decoration-none" 
                                            type="button" data-bs-toggle="collapse" 
                                            data-bs-target="#faq-<?php echo $index; ?>" 
                                            aria-expanded="false">
                                        <div class="d-flex justify-between align-center">
                                            <span class="fw-bold"><?php echo htmlspecialchars($faq['question']); ?></span>
                                            <span class="faq-toggle">+</span>
                                        </div>
                                    </button>
                                </div>
                                <div id="faq-<?php echo $index; ?>" class="collapse">
                                    <div class="card-body">
                                        <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div style="font-size: 4rem; margin-bottom: 1rem;">❓</div>
                            <h4 class="mb-3">No FAQ Available</h4>
                            <p class="text-muted mb-4">We're working on adding more FAQ content. Check back soon!</p>
                            <a href="<?php echo siteUrl('contact.php'); ?>" class="btn btn-primary">
                                Contact Support
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Contact Support -->
                <div class="card mt-5">
                    <div class="card-body text-center">
                        <h5 class="mb-3">Still have questions?</h5>
                        <p class="text-muted mb-4">Can't find the answer you're looking for? Our support team is here to help!</p>
                        <div class="d-flex justify-center gap-2 flex-wrap">
                            <a href="<?php echo siteUrl('contact.php'); ?>" class="btn btn-primary">
                                Contact Support
                            </a>
                            <a href="<?php echo siteUrl('support-ticket.php'); ?>" class="btn btn-outline-primary">
                                Create Ticket
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function searchFAQ() {
    const searchTerm = document.getElementById('faq-search').value.toLowerCase();
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.fw-bold').textContent.toLowerCase();
        const answer = item.querySelector('.card-body').textContent.toLowerCase();
        
        if (question.includes(searchTerm) || answer.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function filterFAQ(category) {
    const faqItems = document.querySelectorAll('.faq-item');
    const buttons = document.querySelectorAll('.btn-outline-primary');
    
    // Update active button
    buttons.forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // Filter items
    faqItems.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Handle FAQ toggle animation
document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(button => {
    button.addEventListener('click', function() {
        const toggle = this.querySelector('.faq-toggle');
        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        
        // Reset all toggles
        document.querySelectorAll('.faq-toggle').forEach(t => t.textContent = '+');
        
        // Set current toggle
        toggle.textContent = isExpanded ? '+' : '-';
    });
});
</script>

<?php include 'includes/footer.php'; ?>
