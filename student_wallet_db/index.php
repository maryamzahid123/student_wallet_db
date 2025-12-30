<?php
declare(strict_types=1);

session_start();

if (isset($_SESSION['student_id'])) {
    header('Location: dashboard.php');
    exit;
}

$pageTitle = 'StudentWallet - Smart Campus Payments';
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
    }
    .hero-section {
      background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%); /* Modern Indigo/Purple Gradient */
      color: white;
      padding: 100px 0 150px; /* Extra bottom padding for the wave shape */
      position: relative;
    }
    .hero-shape {
      position: absolute;
      bottom: -1px;
      left: 0;
      width: 100%;
      line-height: 0;
      transform: rotate(180deg);
    }
    .hero-shape svg {
      display: block;
      width: calc(100% + 1.3px);
      height: 100px;
    }
    .feature-card {
      transition: all 0.3s ease;
      border: none;
      border-radius: 1rem;
    }
    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important;
    }
    .icon-square {
      width: 3.5rem;
      height: 3.5rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 0.75rem;
      font-size: 1.75rem;
      margin-bottom: 1rem;
    }
    .btn-lg-custom {
      padding: 0.8rem 2rem;
      font-weight: 600;
      border-radius: 50px;
    }
  </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: rgba(79, 70, 229, 0.95); backdrop-filter: blur(5px);">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#"><i class="fa-solid fa-wallet me-2"></i>StudentWallet</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav gap-2 align-items-center">
        <li class="nav-item">
          <a class="nav-link text-white" href="login.php">Log In</a>
        </li>
        <li class="nav-item">
          <a class="btn btn-light btn-sm fw-bold text-primary rounded-pill px-4 py-2 mt-2 mt-lg-0 shadow-sm" href="register.php">Sign Up Free</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero-section text-center text-lg-start">
  <div class="container mt-5 pt-4">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 shadow-sm fw-bold"><i class="fa-solid fa-star me-2"></i>#1 Finance App for Campus</span>
        <h1 class="display-3 fw-bold mb-3">The Smartest Way for Students to Pay & Save</h1>
        <p class="lead mb-4 opacity-75">Manage your campus expenses effortlessly. Fast payments, a secure wallet, and goal-based savings designed just for you.</p>
        <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
          <a href="register.php" class="btn btn-light btn-lg-custom shadow-sm text-primary">
            <i class="fa-solid fa-rocket me-2"></i>Get Started
          </a>
          <a href="login.php" class="btn btn-outline-light btn-lg-custom">
            Log In
          </a>
        </div>
      </div>
      <div class="col-lg-6 text-center">
        <img src="https://img.freepik.com/free-vector/e-wallet-concept-illustration_114360-7561.jpg?w=826&t=st=1716888000~exp=1716888600~hmac=74a2962309277464611671084174636954766071266404136041141221405412" alt="Digital Wallet Illustration" class="img-fluid rounded-4 shadow-lg" style="max-height: 450px;">
      </div>
    </div>
  </div>
  
  <div class="hero-shape">
    <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#f8f9fa"></path>
    </svg>
  </div>
</section>

<section class="container py-5 mb-5" style="margin-top: -50px; position: relative; z-index: 10;">
  <div class="row g-4 justify-content-center">
    <div class="col-md-6 col-lg-4">
      <div class="card feature-card shadow-sm h-100 bg-white">
        <div class="card-body p-4 text-center">
          <div class="icon-square bg-primary bg-opacity-10 text-primary">
            <i class="fa-solid fa-bolt"></i>
          </div>
          <h3 class="h4 fw-bold mt-2">Fast Payments</h3>
          <p class="text-muted">Pay vendors instantly with a single tap. No cash, no waiting, just seamless transactions anytime.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card feature-card shadow-sm h-100 bg-white">
        <div class="card-body p-4 text-center">
          <div class="icon-square bg-success bg-opacity-10 text-success">
            <i class="fa-solid fa-shield-halved"></i>
          </div>
          <h3 class="h4 fw-bold mt-2">Bank-Grade Security</h3>
          <p class="text-muted">Your data is protected with industry-standard encryption, hashed passwords, and secure sessions.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card feature-card shadow-sm h-100 bg-white">
        <div class="card-body p-4 text-center">
          <div class="icon-square bg-warning bg-opacity-10 text-warning">
            <i class="fa-solid fa-bullseye"></i>
          </div>
          <h3 class="h4 fw-bold mt-2">Goal-Based Savings</h3>
          <p class="text-muted">Set financial goals and track your progress automatically. Save smarter, not harder.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-primary text-white text-center py-5">
  <div class="container py-3">
    <h2 class="fw-bold mb-3">Ready to take control of your finances?</h2>
    <p class="lead mb-4 opacity-75">Join thousands of students already using StudentWallet today.</p>
    <a href="register.php" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary shadow hover-zoom">Create Free Account</a>
  </div>
</section>

<footer class="bg-dark text-white py-5 mt-auto">
  <div class="container text-center">
    <div class="mb-4">
      <i class="fa-solid fa-wallet fs-3 text-primary mb-3"></i>
      <h5 class="fw-bold">StudentWallet</h5>
    </div>
    <div class="d-flex justify-content-center gap-4 mb-4">
        <a href="#" class="text-white-50 text-decoration-none hover-white">About Us</a>
        <a href="#" class="text-white-50 text-decoration-none hover-white">Support</a>
        <a href="#" class="text-white-50 text-decoration-none hover-white">Privacy</a>
        <a href="#" class="text-white-50 text-decoration-none hover-white">Terms</a>
    </div>
    <p class="mb-0 text-white-50 small">&copy; <?php echo date('Y'); ?> StudentWallet. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>