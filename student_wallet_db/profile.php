<?php
declare(strict_types=1);

require_once __DIR__ . '/db_connect.php';

session_start();

// Auth Check
if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$studentId = (int)$_SESSION['student_id'];
$error = null;
$success = null;

// Fetch current user data
$stmt = $conn->prepare('SELECT full_name, email, created_at FROM students WHERE student_id = ?');
$stmt->bind_param('i', $studentId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header('Location: logout.php');
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    
    // 1. Update Profile Info
    if ($action === 'update_profile') {
        $fullName = trim((string)($_POST['full_name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        
        if ($fullName === '' || $email === '') {
            $error = 'Name and email are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            try {
                $stmt = $conn->prepare('UPDATE students SET full_name = ?, email = ? WHERE student_id = ?');
                $stmt->bind_param('ssi', $fullName, $email, $studentId);
                $stmt->execute();
                $stmt->close();
                
                // Update session
                $_SESSION['full_name'] = $fullName;
                $user['full_name'] = $fullName;
                $user['email'] = $email;
                
                $success = 'Profile updated successfully!';
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() === 1062) {
                    $error = 'Email already exists. Please use a different email.';
                } else {
                    $error = 'Failed to update profile. Please try again.';
                }
            }
        }
    } 
    // 2. Change Password
    elseif ($action === 'change_password') {
        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');
        
        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $error = 'All password fields are required.';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'New passwords do not match.';
        } elseif (strlen($newPassword) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else {
            // Verify current password
            $stmt = $conn->prepare('SELECT password_hash FROM students WHERE student_id = ?');
            $stmt->bind_param('i', $studentId);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            
            if ($result && password_verify($currentPassword, $result['password_hash'])) {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('UPDATE students SET password_hash = ? WHERE student_id = ?');
                $stmt->bind_param('si', $hash, $studentId);
                $stmt->execute();
                $stmt->close();
                
                $success = 'Password changed successfully!';
            } else {
                $error = 'Current password is incorrect.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile - StudentWallet</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
      --text-dark: #1e293b;
      --text-muted: #64748b;
    }
    
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f3f4f6;
    }

    /* Header Background */
    .profile-bg {
      background: var(--primary-gradient);
      padding-bottom: 100px; /* Space for floating cards */
      color: white;
      border-bottom-left-radius: 2rem;
      border-bottom-right-radius: 2rem;
    }

    /* Navbar Styling */
    .navbar-profile .nav-link {
      color: rgba(255,255,255,0.8);
      font-weight: 500;
    }
    .navbar-profile .nav-link:hover, .navbar-profile .nav-link.active {
      color: white;
    }
    .btn-logout {
      background: rgba(255,255,255,0.2);
      color: white;
      border: none;
      border-radius: 50px;
      padding: 0.4rem 1.2rem;
      transition: all 0.2s;
    }
    .btn-logout:hover {
      background: white;
      color: #4F46E5;
    }

    /* Floating Content */
    .profile-container {
      margin-top: -80px;
    }

    /* Cards */
    .profile-card {
      background: white;
      border: none;
      border-radius: 1rem;
      padding: 2rem;
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      margin-bottom: 2rem;
    }

    /* Avatar Section */
    .profile-avatar {
      width: 100px;
      height: 100px;
      background: var(--primary-gradient);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      color: white;
      margin: 0 auto 1rem;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      border: 4px solid white;
    }

    /* Read-only Info Items */
    .info-item {
      display: flex;
      align-items: center;
      padding: 1rem;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 0.75rem;
      margin-bottom: 1rem;
    }
    .info-item i {
      width: 40px;
      color: #4F46E5;
      font-size: 1.2rem;
      text-align: center;
    }
    .info-item .label {
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--text-muted);
      font-weight: 600;
    }
    .info-item .value {
      color: var(--text-dark);
      font-weight: 600;
      font-size: 1rem;
    }

    /* Form Styles */
    .form-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
    }
    .input-group-text {
      background-color: #f8fafc;
      border: 1px solid #e2e8f0;
      border-right: none;
      color: #64748b;
    }
    .form-control {
      border: 1px solid #e2e8f0;
      border-left: none;
      padding: 0.7rem 1rem;
    }
    .form-control:focus {
      box-shadow: none;
      border-color: #4F46E5;
    }
    .input-group:focus-within .input-group-text {
       border-color: #4F46E5; 
    }

    .btn-save {
      background: var(--primary-gradient);
      border: none;
      color: white;
      font-weight: 600;
      padding: 0.75rem 1.5rem;
      border-radius: 0.5rem;
      transition: transform 0.2s;
    }
    .btn-save:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 6px rgba(79, 70, 229, 0.3);
    }
  </style>
</head>
<body>

<div class="profile-bg">
  <nav class="navbar navbar-expand-lg navbar-dark navbar-profile pt-4">
    <div class="container">
      <a class="navbar-brand fw-bold" href="dashboard.php"><i class="fa-solid fa-wallet me-2"></i>StudentWallet</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#profileNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="profileNav">
        <ul class="navbar-nav align-items-center gap-3">
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="transactions.php">Transactions</a></li>
          <li class="nav-item"><a class="nav-link" href="savings.php">Savings</a></li>
          <li class="nav-item"><a class="nav-link active" href="profile.php">Profile</a></li>
          <li class="nav-item">
            <a href="logout.php" class="btn-logout text-decoration-none small fw-bold">
              Sign Out <i class="fa-solid fa-arrow-right-from-bracket ms-1"></i>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-5 mb-5 text-center">
    <h1 class="display-6 fw-bold">My Profile</h1>
    <p class="lead opacity-75">Manage your personal information and security.</p>
  </div>
</div>

<div class="container profile-container pb-5">
  
  <?php if ($error): ?>
    <div class="alert alert-danger d-flex align-items-center shadow-sm border-0 mb-4" role="alert">
      <i class="fa-solid fa-circle-exclamation fs-4 me-3"></i>
      <div><?php echo htmlspecialchars($error); ?></div>
    </div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="alert alert-success d-flex align-items-center shadow-sm border-0 mb-4" role="alert">
      <i class="fa-solid fa-circle-check fs-4 me-3"></i>
      <div><?php echo htmlspecialchars($success); ?></div>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    
    <div class="col-lg-4">
      <div class="profile-card text-center">
        <div class="profile-avatar">
            <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
        </div>
        <h3 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($user['full_name']); ?></h3>
        <p class="text-muted small mb-4"><i class="fa-solid fa-graduation-cap me-1"></i> Student Account</p>

        <div class="text-start">
            <div class="info-item">
              <i class="fa-solid fa-id-card"></i>
              <div>
                <div class="label">Student ID</div>
                <div class="value">#<?php echo str_pad((string)$studentId, 6, '0', STR_PAD_LEFT); ?></div>
              </div>
            </div>

            <div class="info-item">
              <i class="fa-regular fa-calendar-check"></i>
              <div>
                <div class="label">Member Since</div>
                <div class="value"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></div>
              </div>
            </div>
            
            <div class="info-item mb-0">
               <i class="fa-solid fa-shield-halved"></i>
               <div>
                 <div class="label">Account Status</div>
                 <div class="value text-success">Active & Verified</div>
               </div>
            </div>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      
      <div class="profile-card">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-light p-3 rounded-circle me-3 text-primary">
                <i class="fa-solid fa-user-pen fs-5"></i>
            </div>
            <h4 class="fw-bold mb-0">Edit Details</h4>
        </div>

        <form method="post">
          <input type="hidden" name="action" value="update_profile">
          
          <div class="row g-3">
              <div class="col-md-6">
                  <label class="form-label">Full Name</label>
                  <div class="input-group">
                      <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                      <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                  </div>
              </div>
              
              <div class="col-md-6">
                  <label class="form-label">Email Address</label>
                  <div class="input-group">
                      <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                      <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                  </div>
              </div>
          </div>

          <div class="mt-4 text-end">
              <button class="btn btn-save" type="submit">
                Save Changes <i class="fa-solid fa-floppy-disk ms-2"></i>
              </button>
          </div>
        </form>
      </div>

      <div class="profile-card">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-light p-3 rounded-circle me-3 text-primary">
                <i class="fa-solid fa-lock fs-5"></i>
            </div>
            <h4 class="fw-bold mb-0">Security</h4>
        </div>

        <form method="post">
          <input type="hidden" name="action" value="change_password">
          
          <div class="mb-3">
            <label class="form-label">Current Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
              <input type="password" class="form-control" name="current_password" placeholder="Verify your current password" required>
            </div>
          </div>

          <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">New Password</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                  <input type="password" class="form-control" name="new_password" placeholder="Min. 6 characters" required>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Confirm Password</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="fa-solid fa-check-double"></i></span>
                  <input type="password" class="form-control" name="confirm_password" placeholder="Re-enter new password" required>
                </div>
              </div>
          </div>

          <div class="mt-4 text-end">
              <button class="btn btn-save" type="submit">
                Update Password <i class="fa-solid fa-arrow-right ms-2"></i>
              </button>
          </div>
        </form>
      </div>
      
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>