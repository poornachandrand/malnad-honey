<?php
require_once 'config/config.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $subject = sanitizeInput($_POST['subject'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    // Validation
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!validateEmail($email)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($subject)) {
        $errors[] = 'Subject is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    } elseif (strlen($message) < 10) {
        $errors[] = 'Message must be at least 10 characters';
    }
    
    if (empty($errors)) {
        // Send email
        $to = SITE_EMAIL;
        $emailSubject = "Contact Form: " . $subject;
        $emailMessage = "
        <html>
        <body>
            <h2>Contact Form Submission</h2>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Subject:</strong> {$subject}</p>
            <p><strong>Message:</strong></p>
            <p>" . nl2br($message) . "</p>
            <hr>
            <p><small>Sent from: " . siteUrl() . "</small></p>
        </body>
        </html>";
        
        if (sendEmail($to, $emailSubject, $emailMessage)) {
            // Send auto-reply to user
            $autoReplySubject = "Thank you for contacting " . SITE_NAME;
            $autoReplyMessage = "
            <html>
            <body>
                <h2>Thank You for Contacting Us</h2>
                <p>Dear {$name},</p>
                <p>Thank you for reaching out to us. We have received your message and will get back to you within 24-48 hours.</p>
                <p><strong>Your message:</strong></p>
                <p><em>" . nl2br($message) . "</em></p>
                <p>If you have any urgent questions, please don't hesitate to contact us directly at " . SITE_EMAIL . ".</p>
                <p>Best regards,<br>The " . SITE_NAME . " Team</p>
            </body>
            </html>";
            
            sendEmail($email, $autoReplySubject, $autoReplyMessage);
            
            logActivity('contact_form', 'Contact form submission from: ' . $email);
            
            $success = 'Thank you for your message! We will get back to you soon.';
            
            // Clear form
            $_POST = [];
        } else {
            $errors[] = 'Failed to send message. Please try again later.';
        }
    }
}

$pageTitle = 'Contact Us - ' . SITE_NAME;
$metaDescription = 'Get in touch with MALNADHONEY. Contact our support team for any questions or assistance.';
$metaKeywords = 'contact, support, help, customer service';

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="py-5" style="background-color: var(--surface);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-3">Contact Us</h1>
                <p class="text-muted">Get in touch with our support team for any questions or assistance</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="py-4">
    <div class="container">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-12 col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Send us a Message</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <p class="mb-1"><?php echo htmlspecialchars($error); ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <p class="mb-0"><?php echo htmlspecialchars($success); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="name" class="form-label">Your Name *</label>
                                    <input type="text" id="name" name="name" class="form-control" 
                                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" id="email" name="email" class="form-control" 
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-12 mb-3">
                                    <label for="subject" class="form-label">Subject *</label>
                                    <input type="text" id="subject" name="subject" class="form-control" 
                                           value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" required>
                                </div>
                                
                                <div class="col-12 mb-3">
                                    <label for="message" class="form-label">Message *</label>
                                    <textarea id="message" name="message" class="form-control" rows="6" 
                                              placeholder="Tell us how we can help you..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                </div>
                                
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Contact Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h6>📧 Email</h6>
                            <p class="mb-0">
                                <a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a>
                            </p>
                            <small class="text-muted">We respond within 24-48 hours</small>
                        </div>
                        
                        <div class="mb-4">
                            <h6>🕐 Business Hours</h6>
                            <p class="mb-0">Monday - Friday: 9:00 AM - 6:00 PM</p>
                            <p class="mb-0">Saturday: 10:00 AM - 4:00 PM</p>
                            <p class="mb-0">Sunday: Closed</p>
                            <small class="text-muted">All times are in UTC</small>
                        </div>
                        
                        <div class="mb-4">
                            <h6>📍 Location</h6>
                            <p class="mb-0">Online Business</p>
                            <p class="mb-0">Digital Products Marketplace</p>
                            <small class="text-muted">We operate 100% online</small>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Help</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <a href="<?php echo siteUrl('faq.php'); ?>" class="text-decoration-none">
                                    ❓ Frequently Asked Questions
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="<?php echo siteUrl('terms.php'); ?>" class="text-decoration-none">
                                    📄 Terms of Service
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="<?php echo siteUrl('privacy.php'); ?>" class="text-decoration-none">
                                    🔒 Privacy Policy
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="<?php echo siteUrl('dashboard.php'); ?>" class="text-decoration-none">
                                    👤 Customer Dashboard
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Support Channels -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Other Ways to Reach Us</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6>🎫 Support Tickets</h6>
                            <p class="mb-2">For existing customers with order issues.</p>
                            <a href="<?php echo siteUrl('support-ticket.php'); ?>" class="btn btn-outline-primary btn-sm">
                                Create Ticket
                            </a>
                        </div>
                        
                        <div class="mb-3">
                            <h6>💬 Live Chat</h6>
                            <p class="mb-2">Chat with our support team (Coming Soon).</p>
                            <button class="btn btn-outline-secondary btn-sm" disabled>
                                Coming Soon
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
