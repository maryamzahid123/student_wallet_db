<?php
declare(strict_types=1);

require_once __DIR__ . '/db_connect.php';

// -- PHP Logic (Unchanged) --
session_start();

// Auth Check
if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Pay Vendor';
// require_once __DIR__ . '/header.php'; // Using custom full-page styling

$studentId = (int)$_SESSION['student_id'];

$walletId = 0;
$balance = 0.0;
$stmt = $conn->prepare("SELECT wallet_id, balance FROM wallets WHERE student_id = ? AND status = 'active'");
$stmt->bind_param('i', $studentId);
$stmt->execute();
$wallet = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($wallet) {
    $walletId = (int)$wallet['wallet_id'];
    $balance = (float)$wallet['balance'];
}

// Fetch Vendors
$vendors = [];
$stmt = $conn->prepare('SELECT vendor_id, vendor_name, category FROM vendors ORDER BY vendor_name');
$stmt->execute();
$vendors = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$successMsg = null;
$errorMsg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vendorId = (int)($_POST['vendor_id'] ?? 0);
    $amount = (float)($_POST['amount'] ?? 0);

    if ($walletId <= 0) {
        $errorMsg = 'Wallet not found or suspended.';
    } elseif ($vendorId <= 0) {
        $errorMsg = 'Please select a vendor.';
    } elseif ($amount <= 0) {
        $errorMsg = 'Please enter a valid positive amount.';
    } elseif ($amount > $balance) {
        $errorMsg = 'Insufficient Funds';
    } else {
        $vendorName = '';
        $stmt = $conn->prepare('SELECT vendor_name FROM vendors WHERE vendor_id = ?');
        $stmt->bind_param('i', $vendorId);
        $stmt->execute();
        $vendorName = (string)($stmt->get_result()->fetch_assoc()['vendor_name'] ?? '');
        $stmt->close();

        if ($vendorName === '') {
            $errorMsg = 'Invalid vendor selected.';
        } else {
            $conn->begin_transaction();
            try {
                // Deduct Balance
                $stmt = $conn->prepare('UPDATE wallets SET balance = balance - ? WHERE wallet_id = ?');
                $stmt->bind_param('di', $amount, $walletId);
                $stmt->execute();
                $stmt->close();

                // Record Transaction
                $type = 'Debit';
                $desc = 'Paid to ' . $vendorName;
                $stmt = $conn->prepare('INSERT INTO transactions (wallet_id, amount, type, description) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('idss', $walletId, $amount, $type, $desc);
                $stmt->execute();
                $stmt->close();

                $conn->commit();
                $successMsg = 'Payment to ' . htmlspecialchars($vendorName) . ' successful.';

                // Update Balance
                $stmt = $conn->prepare('SELECT balance FROM wallets WHERE wallet_id = ?');
                $stmt->bind_param('i', $walletId);
                $stmt->execute();
                $balance = (float)($stmt->get_result()->fetch_assoc()['balance'] ?? 0);
                $stmt->close();
            } catch (mysqli_sql_exception $e) {
                $conn->rollback();
                $errorMsg = 'Payment failed. Please try again.';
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
  <title>Pay Vendor - StudentWallet</title>
  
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
      background-color: #f8fafc;
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Navbar */
    .navbar-simple {
        background: white;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        padding: 1rem 0;
    }
    .btn-back {
        color: var(--text-muted);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: color 0.2s;
    }
    .btn-back:hover { color: var(--text-dark); }

    /* Cards */
    .card-custom {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        background: white;
    }

    /* Balance Section */
    .balance-header {
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.5rem;
        border-radius: 1rem 1rem 0 0;
    }

    /* Form Elements */
    .form-control-lg, .form-select-lg {
        border-radius: 0.75rem;
        font-size: 1rem;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
    }
    .form-control-lg:focus, .form-select-lg:focus {
        border-color: #4F46E5;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }
    
    .input-amount {
        font-weight: 700;
        font-size: 1.5rem;
        color: var(--text-dark);
    }

    .btn-pay {
        background: var(--primary-gradient);
        border: none;
        color: white;
        padding: 1rem;
        border-radius: 0.75rem;
        font-weight: 600;
        font-size: 1.1rem;
        width: 100%;
        transition: transform 0.2s;
    }
    .btn-pay:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
    }

    /* Tips Card */
    .card-info {
        background: #fdfcff;
        border: 1px dashed #c7d2fe;
    }
    .info-icon {
        width: 40px;
        height: 40px;
        background: rgba(79, 70, 229, 0.1);
        color: #4F46E5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
    }
  </style>
</head>
<body>

<nav class="navbar-simple mb-5">
    <div class="container d-flex align-items-center">
        <a href="dashboard.php" class="btn-back">
            <i class="fa-solid fa-arrow-left me-2"></i> Back to Dashboard
        </a>
        <span class="ms-auto fw-bold text-dark small"><i class="fa-solid fa-credit-card me-1 text-primary"></i> Payments</span>
    </div>
</nav>

<div class="container pb-5">
  <div class="row g-4 justify-content-center">
    
    <div class="col-lg-7">
      <div class="card card-custom h-100">
        
        <div class="balance-header d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h5 fw-bold mb-0 text-dark">Make a Payment</h1>
                <p class="text-muted small mb-0">Select a vendor and enter amount</p>
            </div>
            <div class="text-end">
                <div class="small text-uppercase fw-bold text-muted ls-1">Available</div>
                <div class="h4 fw-bold text-dark mb-0">$<?php echo number_format($balance, 2); ?></div>
            </div>
        </div>

        <div class="card-body p-4">
            
            <?php if ($successMsg): ?>
                <div class="alert alert-success d-flex align-items-center rounded-3 mb-4">
                    <i class="fa-solid fa-circle-check fs-4 me-3"></i>
                    <div><?php echo htmlspecialchars($successMsg); ?></div>
                </div>
            <?php endif; ?>

            <?php if ($errorMsg): ?>
                <div class="alert alert-danger d-flex align-items-center rounded-3 mb-4">
                    <i class="fa-solid fa-circle-exclamation fs-4 me-3"></i>
                    <div><?php echo htmlspecialchars($errorMsg); ?></div>
                </div>
            <?php endif; ?>

            <form method="post" autocomplete="off">
                
                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted">Select Vendor</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-store text-muted"></i></span>
                        <select class="form-select form-select-lg border-start-0 ps-0" name="vendor_id" required>
                            <option value="" selected disabled>Choose recipient...</option>
                            <?php foreach ($vendors as $v): ?>
                                <option value="<?php echo (int)$v['vendor_id']; ?>">
                                    <?php echo htmlspecialchars((string)$v['vendor_name']); ?> (<?php echo htmlspecialchars((string)$v['category']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-muted">Amount to Pay</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-dollar-sign text-muted"></i></span>
                        <input class="form-control form-control-lg input-amount border-start-0 ps-0" type="number" name="amount" placeholder="0.00" step="0.01" min="0" required>
                    </div>
                    <?php if ($balance < 10): ?>
                        <div class="form-text text-danger mt-2"><i class="fa-solid fa-triangle-exclamation me-1"></i> Low balance warning</div>
                    <?php endif; ?>
                </div>

                <button class="btn btn-pay mt-2" type="submit">
                    <i class="fa-solid fa-paper-plane me-2"></i> Send Payment
                </button>

            </form>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card card-custom card-info p-4">
        <h5 class="fw-bold mb-4 text-dark">Payment Security</h5>
        
        <div class="d-flex mb-4">
            <div class="info-icon flex-shrink-0">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1">Instant Transfer</h6>
                <p class="text-muted small mb-0">Payments are processed instantly and deducted from your wallet immediately.</p>
            </div>
        </div>

        <div class="d-flex mb-4">
            <div class="info-icon flex-shrink-0">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1">Digital Receipts</h6>
                <p class="text-muted small mb-0">A transaction record is automatically generated for every payment you make.</p>
            </div>
        </div>

        <div class="d-flex">
            <div class="info-icon flex-shrink-0">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1">Secure Encryption</h6>
                <p class="text-muted small mb-0">Your financial data is protected with industry-standard encryption.</p>
            </div>
        </div>

      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>