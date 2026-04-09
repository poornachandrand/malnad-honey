<?php
require_once 'config/config.php';

// Require login
requireLogin();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = sanitizeInput($_POST['subject'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    $priority = sanitizeInput($_POST['priority'] ?? 'medium');
    
    // Validation
    if (empty($subject)) {
        $errors[] = 'Subject is required';
    } elseif (strlen($subject) < 3) {
        $errors[] = 'Subject must be at least 3 characters';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    } elseif (strlen($message) < 10) {
        $errors[] = 'Message must be at least 10 characters';
    }
    
    if (!in_array($priority, ['low', 'medium', 'high'])) {
        $errors[] = 'Invalid priority level';
    }
    
    if (empty($errors)) {
        if (createSupportTicket($_SESSION['user_id'], $subject, $message)) {
            // Update priority if specified
            $ticketId = getLastInsertId();
            updateRecord('support_tickets', ['priority' => $priority], 'id = ?', [$ticketId]);
            
            logActivity('support_ticket', 'Created support ticket: ' . $subject);
            flashMessage('success', 'Support ticket created successfully! We\'ll respond within 24-48 hours.');
            redirect('dashboard.php#support');
        } else {
            $errors[] = 'Failed to create support ticket. Please try again.';
        }
    }
}

$pageTitle = 'Create Support Ticket - ' . SITE_NAME;
$metaDescription = 'Contact our support team for help with your orders and food products.';
$metaKeywords = 'support, help, customer service, contact';

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-5" style="background-color: var(--surface);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-3">Create Support Ticket</h1>
                <p class="text-muted">Get help from our support team. We typically respond within 24-48 hours.</p>
            </div>
        </div>
    </div>
</section>

<!-- Support Ticket Form -->
<section class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Support Request</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <p class="mb-1"><?php echo htmlspecialchars($error); ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="subject" class="form-label">Subject *</label>
                                    <input type="text" id="subject" name="subject" class="form-control" 
                                           value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" 
                                           placeholder="Brief description of your issue" required>
                                </div>
                                
                                <div class="col-12 mb-3">
                                    <label for="priority" class="form-label">Priority</label>
                                    <select id="priority" name="priority" class="form-select">
                                        <option value="low" <?php echo ($_POST['priority'] ?? '') === 'low' ? 'selected' : ''; ?>>
                                            🟢 Low - General question
                                        </option>
                                        <option value="medium" <?php echo ($_POST['priority'] ?? 'medium') === 'medium' ? 'selected' : ''; ?>>
                                            🟡 Medium - Need assistance
                                        </option>
                                        <option value="high" <?php echo ($_POST['priority'] ?? '') === 'high' ? 'selected' : ''; ?>>
                                            🔴 High - Urgent issue
                                        </option>
                                    </select>
                                    <small class="text-muted">Select the urgency of your request</small>
                                </div>
                                
                                <div class="col-12 mb-3">
                                    <label for="message" class="form-label">Message *</label>
                                    <textarea id="message" name="message" class="form-control" rows="8" 
                                              placeholder="Please describe your issue in detail. Include order numbers, error messages, and any relevant information." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                    <small class="text-muted">Provide as much detail as possible to help us assist you better</small>
                                </div>
                                
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        <h6>📝 Tips for Better Support:</h6>
                                        <ul class="list-unstyled small mb-0">
                                            <li>• Include your order number if your issue is order-related</li>
                                            <li>• Describe the issue step-by-step</li>
                                            <li>• Include any error messages you're seeing</li>
                                            <li>• Mention what you've already tried to resolve the issue</li>
                                            <li>• For download issues, specify which product and when you purchased</li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        📤 Create Support Ticket
                                    </button>
                                    <a href="<?php echo siteUrl('dashboard.php#support'); ?>" class="btn btn-outline-secondary ms-2">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Common Issues -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Common Issues & Quick Solutions</h5>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="commonIssues">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#issue1">
                                        🔗 Download Links Not Working
                                    </button>
                                </h2>
                                <div id="issue1" class="accordion-collapse collapse" data-bs-parent="#commonIssues">
                                    <div class="accordion-body">
                                        <p><strong>Solution:</strong></p>
                                        <ol>
                                            <li>Check if the download link has expired (links expire after 7 days)</li>
                                            <li>Verify you haven't exceeded the download limit (5 downloads per product)</li>
                                            <li>Try using a different browser or device</li>
                                            <li>Clear your browser cache and cookies</li>
                                            <li>If issues persist, create a ticket with your order number</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#issue2">
                                        💳 Payment Issues
                                    </button>
                                </h2>
                                <div id="issue2" class="accordion-collapse collapse" data-bs-parent="#commonIssues">
                                    <div class="accordion-body">
                                        <p><strong>Solution:</strong></p>
                                        <ol>
                                            <li>Check if your card has sufficient funds</li>
                                            <li>Verify your billing information is correct</li>
                                            <li>Try a different payment method</li>
                                            <li>Contact your bank if the payment is declined</li>
                                            <li>For payment gateway errors, wait a few minutes and try again</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#issue3">
                                        📧 Not Receiving Emails
                                    </button>
                                </h2>
                                <div id="issue3" class="accordion-collapse collapse" data-bs-parent="#commonIssues">
                                    <div class="accordion-body">
                                        <p><strong>Solution:</strong></p>
                                        <ol>
                                            <li>Check your spam/junk folder</li>
                                            <li>Add <?php echo SITE_EMAIL; ?> to your contacts</li>
                                            <li>Verify your email address is correct in your profile</li>
                                            <li>Check if your email provider is blocking our emails</li>
                                            <li>Try using a different email address if necessary</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#issue4">
                                        🔐 Account Login Issues
                                    </button>
                                </h2>
                                <div id="issue4" class="accordion-collapse collapse" data-bs-parent="#commonIssues">
                                    <div class="accordion-body">
                                        <p><strong>Solution:</strong></p>
                                        <ol>
                                            <li>Use the "Forgot Password" link to reset your password</li>
                                            <li>Check if you're using the correct email address</li>
                                            <li>Clear your browser cache and cookies</li>
                                            <li>Try disabling browser extensions that might interfere</li>
                                            <li>Ensure your account hasn't been blocked (contact support if unsure)</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">Other Ways to Contact Us</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-4 mb-3">
                                <h6>📧 Email Support</h6>
                                <p class="mb-2">
                                    <a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a>
                                </p>
                                <small class="text-muted">Response time: 24-48 hours</small>
                            </div>
                            
                            <div class="col-12 col-md-4 mb-3">
                                <h6>❓ FAQ Section</h6>
                                <p class="mb-2">
                                    <a href="<?php echo siteUrl('faq.php'); ?>">Browse FAQ</a>
                                </p>
                                <small class="text-muted">Find instant answers to common questions</small>
                            </div>
                            
                            <div class="col-12 col-md-4 mb-3">
                                <h6>📚 Documentation</h6>
                                <p class="mb-2">
                                    <a href="#">Help Center</a>
                                </p>
                                <small class="text-muted">Detailed guides and tutorials</small>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning mt-3">
                            <h6>⏰ Support Hours</h6>
                            <p class="mb-0">
                                <strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM UTC<br>
                                <strong>Saturday:</strong> 10:00 AM - 4:00 PM UTC<br>
                                <strong>Sunday:</strong> Closed
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Character counter for message field
document.getElementById('message').addEventListener('input', function() {
    const length = this.value.length;
    const minLength = 10;
    
    if (length < minLength) {
        this.classList.add('is-invalid');
    } else {
        this.classList.remove('is-invalid');
    }
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const subject = document.getElementById('subject').value.trim();
    const message = document.getElementById('message').value.trim();
    
    if (subject.length < 3) {
        e.preventDefault();
        alert('Subject must be at least 3 characters long.');
        return false;
    }
    
    if (message.length < 10) {
        e.preventDefault();
        alert('Message must be at least 10 characters long.');
        return false;
    }
    
    return true;
});

// Auto-save draft (optional)
let autoSaveTimer;
document.getElementById('message').addEventListener('input', function() {
    clearTimeout(autoSaveTimer);
    autoSaveTimer = setTimeout(() => {
        localStorage.setItem('support_draft', this.value);
    }, 1000);
});

// Load draft if exists
window.addEventListener('load', function() {
    const draft = localStorage.getItem('support_draft');
    if (draft && !document.getElementById('message').value) {
        document.getElementById('message').value = draft;
    }
});

// Clear draft on submit
document.querySelector('form').addEventListener('submit', function() {
    localStorage.removeItem('support_draft');
});
</script>

<?php include 'includes/footer.php'; ?>
