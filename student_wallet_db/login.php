<?php

declare(strict_types=1);

require_once __DIR__ . '/db_connect.php';

session_start();

// Redirect if already logged in
if (isset($_SESSION['student_id'])) {
    header('Location: dashboard.php');
    exit;
}

$registered = (string)($_GET['registered'] ?? '');
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } else {
        $stmt = $conn->prepare('SELECT student_id, full_name, password_hash FROM students WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$student || !password_verify($password, (string)$student['password_hash'])) {
            $error = 'Invalid credentials.';
        } else {
            $_SESSION['student_id'] = (int)$student['student_id'];
            $_SESSION['full_name'] = (string)$student['full_name'];
            header('Location: dashboard.php');
            exit;
        }
    }
}

$pageTitle = 'Login - StudentWallet';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card-login {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 1rem 3rem rgba(0,0,0,0.2) !important;
    }
    .form-control {
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      border: 1px solid #e2e8f0;
    }
    .form-control:focus {
      box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
      border-color: #4F46E5;
    }
    .input-group-text {
      background-color: #f8fafc;
      border: 1px solid #e2e8f0;
      border-right: none;
      color: #64748b;
      border-top-left-radius: 0.5rem;
      border-bottom-left-radius: 0.5rem;
    }
    .input-group .form-control {
      border-left: none;
    }
    .btn-primary {
      background-color: #4F46E5;
      border-color: #4F46E5;
      padding: 0.75rem;
      font-weight: 600;
      border-radius: 0.5rem;
      transition: all 0.2s;
    }
    .btn-primary:hover {
      background-color: #4338ca;
      border-color: #4338ca;
      transform: translateY(-1px);
    }
    .brand-logo {
      width: 60px;
      height: 60px;
      background: rgba(79, 70, 229, 0.1);
      color: #4F46E5;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      margin: 0 auto 1.5rem;
      font-size: 1.75rem;
    }
    .link-custom {
      color: #4F46E5;
      font-weight: 600;
      text-decoration: none;
    }
    .link-custom:hover {
      color: #4338ca;
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-4">
      
      <div class="card card-login bg-white p-4 p-md-5">
        <div class="card-body p-0">
            
          <div class="text-center mb-4">
            <div class="brand-logo">
              <i class="fa-solid fa-right-to-bracket"></i>
            </div>
            <h2 class="fw-bold text-dark">Welcome Back</h2>
            <p class="text-muted small">Please enter your details to sign in</p>
          </div>

          <?php if ($registered !== ''): ?>
            <div class="alert alert-success d-flex align-items-center" role="alert">
              <i class="fa-solid fa-circle-check me-2"></i>
              <div>Registration successful! Please login.</div>
            </div>
          <?php endif; ?>

          <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center" role="alert">
              <i class="fa-solid fa-circle-exclamation me-2"></i>
              <div><?php echo htmlspecialchars($error); ?></div>
            </div>
          <?php endif; ?>

          <form method="post" autocomplete="off">
            
            <div class="mb-3">
              <label class="form-label small fw-bold text-muted">Email Address</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                <input class="form-control" type="email" name="email" placeholder="student@university.edu" required>
              </div>
            </div>
            
            <div class="mb-4">
              <label class="form-label small fw-bold text-muted">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input class="form-control" type="password" name="password" placeholder="Enter your password" required>
              </div>
            </div>

            <button class="btn btn-primary w-100 mb-4 shadow-sm" type="submit">
              Sign In <i class="fa-solid fa-arrow-right ms-2"></i>
            </button>

            <div class="text-center">
              <p class="text-muted small mb-2">Don't have an account?</p>
              <a class="link-custom" href="register.php">Create Free Account</a>
              
              <div class="mt-4 border-top pt-3">
                 <a href="index.php" class="text-secondary text-decoration-none small hover-text-dark">
                    <i class="fa-solid fa-house me-1"></i> Back to Home
                 </a>
              </div>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>