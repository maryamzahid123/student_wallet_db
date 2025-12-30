<?php

declare(strict_types=1);

require_once __DIR__ . '/db_connect.php';

session_start();

// Redirect if already logged in
if (isset($_SESSION['student_id'])) {
    header('Location: dashboard.php');
    exit;
}

$success = (string)($_GET['success'] ?? '');
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim((string)($_POST['full_name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    if ($fullName === '' || $email === '' || $password === '' || $confirm === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $conn->begin_transaction();
        try {
            // Create Student
            $stmt = $conn->prepare('INSERT INTO students (full_name, email, password_hash) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $fullName, $email, $hash);
            $stmt->execute();
            $studentId = (int)$conn->insert_id;
            $stmt->close();

            // Create Wallet
            $stmt = $conn->prepare("INSERT INTO wallets (student_id, balance, status) VALUES (?, 0.0000, 'active')");
            $stmt->bind_param('i', $studentId);
            $stmt->execute();
            $stmt->close();

            $conn->commit();
            header('Location: login.php?registered=1');
            exit;
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            if ($e->getCode() === 1062) {
                $error = 'Email already exists.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

$pageTitle = 'Create Account - StudentWallet';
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
    .card-registration {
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
      width: 50px;
      height: 50px;
      background: rgba(79, 70, 229, 0.1);
      color: #4F46E5;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      margin: 0 auto 1rem;
      font-size: 1.5rem;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
      
      <div class="card card-registration bg-white p-4 p-md-5">
        <div class="text-center mb-4">
          <div class="brand-logo">
            <i class="fa-solid fa-wallet"></i>
          </div>
          <h2 class="fw-bold text-dark">Create Account</h2>
          <p class="text-muted small">Join StudentWallet and start saving today</p>
        </div>

        <?php if ($success !== ''): ?>
          <div class="alert alert-success d-flex align-items-center" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            <div><?php echo htmlspecialchars($success); ?></div>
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
            <label class="form-label small fw-bold text-muted">Full Name</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
              <input type="text" class="form-control" name="full_name" placeholder="John Doe" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-bold text-muted">Email Address</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
              <input type="email" class="form-control" name="email" placeholder="student@university.edu" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-bold text-muted">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
              <input type="password" class="form-control" name="password" placeholder="Min. 6 characters" required>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label small fw-bold text-muted">Confirm Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-shield-halved"></i></span>
              <input type="password" class="form-control" name="confirm_password" placeholder="Re-enter password" required>
            </div>
          </div>

          <button class="btn btn-primary w-100 mb-3 shadow-sm" type="submit">
            Create Account <i class="fa-solid fa-arrow-right ms-1"></i>
          </button>

          <div class="text-center">
            <p class="text-muted small mb-0">Already have an account? <a href="login.php" class="text-primary text-decoration-none fw-bold">Sign In</a></p>
            <div class="mt-3 border-top pt-3">
               <a href="index.php" class="text-secondary text-decoration-none small"><i class="fa-solid fa-house me-1"></i> Back to Home</a>
            </div>
          </div>

        </form>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>