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
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    // Validation
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!validateEmail($email)) {
        $errors[] = 'Invalid email format';
    }

    if (empty($password)) {
        $errors[] = 'Password is required';
    }

    if (empty($errors)) {
        $user = getUserByEmail($email);
        
        if ($user && verifyPassword($password, $user['password'])) {
            if ($user['status'] === 'blocked') {
                $errors[] = 'Your account has been blocked. Please contact support.';
            } else {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                
                // Set remember me cookie if checked
                if ($remember) {
                    $token = generateToken();
                    setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/'); // 30 days
                    
                    // Store token in database (you'd need to create a remember_tokens table)
                    // For now, we'll just use session
                }
                
                logActivity('login', 'User logged in: ' . $email);
                
                // Redirect to intended page or dashboard
                $redirect_url = $_SESSION['redirect_url'] ?? 'dashboard.php';
                unset($_SESSION['redirect_url']);
                redirect($redirect_url);
            }
        } else {
            $errors[] = 'Invalid email or password';
        }
    }
}

$pageTitle = 'Login - ' . SITE_NAME;
include 'includes/header.php';
?>

<div class="container">
    <div class="row justify-center" style="min-height: 80vh; align-items: center;">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h1 class="h3 mb-3">Welcome Back</h1>
                        <p class="text-muted">Sign in to your account</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <p class="mb-1"><?php echo htmlspecialchars($error); ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php $flashMessages = getFlashMessages(); ?>
                    <?php foreach ($flashMessages as $message): ?>
                        <div class="alert alert-<?php echo $message['type']; ?>">
                            <?php echo htmlspecialchars($message['message']); ?>
                        </div>
                    <?php endforeach; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-between align-center">
                                <label class="form-check">
                                    <input type="checkbox" name="remember" class="form-check-input">
                                    <span class="form-check-label">Remember me</span>
                                </label>
                                <a href="forgot-password.php" class="text-primary small">Forgot password?</a>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            Sign In
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-0">
                            Don't have an account? 
                            <a href="register.php" class="text-primary">Sign Up</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
