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

$pageTitle = 'Add Money';
// require_once __DIR__ . '/header.php'; // Commented out to use custom full-page styling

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

$successMsg = null;
$errorMsg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)($_POST['amount'] ?? 0);

    if ($walletId <= 0) {
        $errorMsg = 'Wallet not found or suspended.';
    } elseif ($amount <= 0) {
        $errorMsg = 'Please enter a valid positive amount.';
    } else {
        $conn->begin_transaction();
        try {
            // Update Balance
            $stmt = $conn->prepare('UPDATE wallets SET balance = balance + ? WHERE wallet_id = ?');
            $stmt->bind_param('di', $amount, $walletId);
            $stmt->execute();
            $stmt->close();

            // Record Transaction
            $type = 'Credit';
            $desc = 'Top Up';
            $stmt = $conn->prepare('INSERT INTO transactions (wallet_id, amount, type, description) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('idss', $walletId, $amount, $type, $desc);
            $stmt->execute();
            $stmt->close();

            $conn->commit();
            $successMsg = 'Top up successful.';

            // Refresh Balance
            $stmt = $conn->prepare('SELECT balance FROM wallets WHERE wallet_id = ?');
            $stmt->bind_param('i', $walletId);
            $stmt->execute();
            $balance = (float)($stmt->get_result()->fetch_assoc()['balance'] ?? 0);
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            $errorMsg = 'Transaction failed. Please try again.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Money - StudentWallet</title>
  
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

    /* Navbar styling */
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

    /* Card Styling */
    .card-action {
        border: none;
        border-radius: 1.5rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        background: white;
        overflow: hidden;
    }

    /* Balance Container */
    .balance-box {
        background: linear-gradient(to right, #f3f4f6, #f9fafb);
        border-radius: 1rem;
        padding: 1.5rem;
        text-align: center;
        border: 1px solid #e5e7eb;
    }
    .balance-amount {
        font-size: 2rem;
        font-weight: 800;
        color: var(--text-dark);
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Input Styling */
    .input-wrapper {
        position: relative;
        margin-bottom: 2rem;
    }
    .currency-symbol {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.5rem;
        color: #94a3b8;
        font-weight: bold;
    }
    .form-amount {
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        border: 2px solid #e2e8f0;
        border-radius: 1rem;
        padding: 1rem;
        color: var(--text-dark);
        transition: all 0.2s;
    }
    .form-amount:focus {
        border-color: #4F46E5;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        outline: none;
    }

    /* Quick Amount Buttons */
    .btn-preset {
        border: 1px solid #e2e8f0;
        background: white;
        color: var(--text-dark);
        border-radius: 50px;
        padding: 0.5rem 1.25rem;
        font-weight: 600;
        transition: all 0.2s;
    }
    .btn-preset:hover {
        border-color: #4F46E5;
        color: #4F46E5;
        background: #f5f3ff;
    }

    /* Submit Button */
    .btn-submit {
        background: var(--primary-gradient);
        border: none;
        color: white;
        padding: 1rem;
        border-radius: 1rem;
        font-weight: 600;
        font-size: 1.1rem;
        width: 100%;
        transition: transform 0.2s;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
    }
  </style>
</head>
<body>

<nav class="navbar-simple mb-5">
    <div class="container d-flex align-items-center">
        <a href="dashboard.php" class="btn-back">
            <i class="fa-solid fa-arrow-left me-2"></i> Back to Dashboard
        </a>
        <span class="ms-auto fw-bold text-dark small"><i class="fa-solid fa-wallet me-1 text-primary"></i> Add Money</span>
    </div>
</nav>

<div class="container pb-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      
      <div class="card card-action p-4 p-md-5">
        
        <div class="text-center mb-4">
            <h1 class="h3 fw-bold mb-1">Top Up Wallet</h1>
            <p class="text-muted small">Securely add funds to your account</p>
        </div>

        <div class="balance-box mb-4">
            <div class="text-muted text-uppercase small fw-bold ls-1 mb-1">Current Balance</div>
            <div class="balance-amount">$<?php echo number_format($balance, 2); ?></div>
        </div>

        <?php if ($successMsg): ?>
            <div class="alert alert-success d-flex align-items-center rounded-3 mb-4" role="alert">
                <i class="fa-solid fa-circle-check fs-4 me-3"></i>
                <div>
                    <strong>Success!</strong><br>
                    <?php echo htmlspecialchars($successMsg); ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($errorMsg): ?>
            <div class="alert alert-danger d-flex align-items-center rounded-3 mb-4" role="alert">
                <i class="fa-solid fa-circle-exclamation fs-4 me-3"></i>
                <div>
                    <strong>Error</strong><br>
                    <?php echo htmlspecialchars($errorMsg); ?>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            
            <label class="form-label fw-bold small text-muted ms-1">Enter Amount</label>
            <div class="input-wrapper">
                <span class="currency-symbol">$</span>
                <input type="number" class="form-control form-amount" name="amount" id="amountInput" step="0.01" min="0" placeholder="0.00" required>
            </div>

            <div class="d-flex justify-content-center gap-2 mb-4">
                <button type="button" class="btn btn-preset" onclick="setAmount(10)">$10</button>
                <button type="button" class="btn btn-preset" onclick="setAmount(20)">$20</button>
                <button type="button" class="btn btn-preset" onclick="setAmount(50)">$50</button>
                <button type="button" class="btn btn-preset" onclick="setAmount(100)">$100</button>
            </div>

            <button class="btn btn-submit" type="submit">
                <i class="fa-solid fa-lock me-2"></i> Confirm Payment
            </button>
            
            <div class="text-center mt-3">
                <span class="small text-muted"><i class="fa-solid fa-shield-halved me-1"></i> SSL Secure Transaction</span>
            </div>

        </form>
      </div>

    </div>
  </div>
</div>

<script>
    // Quick JS to handle preset buttons
    function setAmount(value) {
        document.getElementById('amountInput').value = value;
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>