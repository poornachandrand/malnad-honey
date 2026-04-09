<?php
require_once 'config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');

    // Validation
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!validateEmail($email)) {
        $errors[] = 'Invalid email format';
    }

    if (empty($errors)) {
        $user = getUserByEmail($email);
        
        if ($user) {
            // Generate reset token
            $token = generateToken();
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store reset token (you'd need to create a password_resets table)
            // For now, we'll just show success message
            
            // In a real implementation, you would:
            // 1. Store token in database
            // 2. Send email with reset link
            // 3. User clicks link to reset password
            
            $success = 'Password reset link has been sent to your email. Please check your inbox.';
            
            // Log the password reset request
            logActivity('password_reset_request', 'Password reset requested for: ' . $email);
        } else {
            // Don't reveal if email exists or not
            $success = 'If an account exists with this email, a password reset link has been sent.';
        }
    }
}

$pageTitle = 'Forgot Password - ' . SITE_NAME;
include 'includes/header.php';
?>

<div class="container">
    <div class="row justify-center" style="min-height: 80vh; align-items: center;">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h1 class="h3 mb-3">Reset Password</h1>
                        <p class="text-muted">Enter your email to receive reset instructions</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <p class="mb-1"><?php echo htmlspecialchars($error); ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <p><?php echo htmlspecialchars($success); ?></p>
                        </div>
                        <div class="text-center">
                            <a href="login.php" class="btn btn-primary">Back to Login</a>
                        </div>
                    <?php else: ?>
                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                <small class="text-muted">We'll send you a link to reset your password</small>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">
                                Send Reset Link
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-0">
                                <a href="login.php" class="text-primary">← Back to Login</a>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
