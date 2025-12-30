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

$pageTitle = 'Savings Goals';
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

$successMsg = null;
$errorMsg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');

    // 1. Create Goal
    if ($action === 'create_goal') {
        $goalName = trim((string)($_POST['goal_name'] ?? ''));
        $target = (float)($_POST['target_amount'] ?? 0);

        if ($walletId <= 0) {
            $errorMsg = 'Wallet not found or suspended.';
        } elseif ($goalName === '' || $target <= 0) {
            $errorMsg = 'Please enter a goal name and a valid target amount.';
        } else {
            $stmt = $conn->prepare('INSERT INTO savings_goals (student_id, goal_name, target_amount, current_amount) VALUES (?, ?, ?, 0.0000)');
            $stmt->bind_param('isd', $studentId, $goalName, $target);
            $stmt->execute();
            $stmt->close();
            $successMsg = 'Goal "' . htmlspecialchars($goalName) . '" created successfully.';
        }
    }

    // 2. Transfer to Goal
    if ($action === 'transfer') {
        $goalId = (int)($_POST['goal_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);

        if ($walletId <= 0) {
            $errorMsg = 'Wallet not found or suspended.';
        } elseif ($goalId <= 0 || $amount <= 0) {
            $errorMsg = 'Please enter a valid amount.';
        } elseif ($amount > $balance) {
            $errorMsg = 'Insufficient Funds';
        } else {
            $stmt = $conn->prepare('SELECT goal_name FROM savings_goals WHERE goal_id = ? AND student_id = ?');
            $stmt->bind_param('ii', $goalId, $studentId);
            $stmt->execute();
            $goalName = (string)($stmt->get_result()->fetch_assoc()['goal_name'] ?? '');
            $stmt->close();

            if ($goalName === '') {
                $errorMsg = 'Goal not found.';
            } else {
                $conn->begin_transaction();
                try {
                    // Deduct Wallet
                    $stmt = $conn->prepare('UPDATE wallets SET balance = balance - ? WHERE wallet_id = ?');
                    $stmt->bind_param('di', $amount, $walletId);
                    $stmt->execute();
                    $stmt->close();

                    // Add to Goal
                    $stmt = $conn->prepare('UPDATE savings_goals SET current_amount = current_amount + ? WHERE goal_id = ? AND student_id = ?');
                    $stmt->bind_param('dii', $amount, $goalId, $studentId);
                    $stmt->execute();
                    $stmt->close();

                    // Record Transaction
                    $type = 'Debit';
                    $desc = 'Transfer to Goal: ' . $goalName;
                    $stmt = $conn->prepare('INSERT INTO transactions (wallet_id, amount, type, description) VALUES (?, ?, ?, ?)');
                    $stmt->bind_param('idss', $walletId, $amount, $type, $desc);
                    $stmt->execute();
                    $stmt->close();

                    $conn->commit();
                    $successMsg = 'Transferred $' . number_format($amount, 2) . ' to ' . htmlspecialchars($goalName);

                    // Refresh Balance
                    $stmt = $conn->prepare('SELECT balance FROM wallets WHERE wallet_id = ?');
                    $stmt->bind_param('i', $walletId);
                    $stmt->execute();
                    $balance = (float)($stmt->get_result()->fetch_assoc()['balance'] ?? 0);
                    $stmt->close();
                } catch (mysqli_sql_exception $e) {
                    $conn->rollback();
                    $errorMsg = 'Transfer failed. Please try again.';
                }
            }
        }
    }
}

// Fetch Goals
$goals = [];
$stmt = $conn->prepare('SELECT goal_id, goal_name, target_amount, current_amount, created_at FROM savings_goals WHERE student_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $studentId);
$stmt->execute();
$goals = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Savings Goals - StudentWallet</title>
  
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

    /* Create Goal Section */
    .balance-box {
        background: #eff6ff;
        border-radius: 0.75rem;
        padding: 1rem;
        border: 1px solid #dbeafe;
        color: #1e40af;
        margin-bottom: 1.5rem;
    }

    /* Goals List */
    .goal-card {
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        padding: 1.5rem;
        background: white;
        transition: all 0.2s;
    }
    .goal-card:hover {
        border-color: #c7d2fe;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    /* Progress Bars */
    .progress {
        height: 10px;
        background-color: #f1f5f9;
        border-radius: 20px;
        overflow: hidden;
    }
    .progress-bar {
        background: var(--primary-gradient);
    }
    .progress-bar.complete {
        background: #10b981; /* Green for 100% */
    }

    /* Buttons */
    .btn-primary-custom {
        background: var(--primary-gradient);
        border: none;
        color: white;
        padding: 0.6rem 1.2rem;
        border-radius: 0.5rem;
        font-weight: 600;
        width: 100%;
    }
    .btn-primary-custom:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .btn-transfer {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: none;
        color: #4F46E5;
        font-weight: 600;
    }
    .btn-transfer:hover {
        background-color: #eef2ff;
        color: #4338ca;
    }
    .form-control-transfer {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

  </style>
</head>
<body>

<nav class="navbar-simple mb-5">
    <div class="container d-flex align-items-center">
        <a href="dashboard.php" class="btn-back">
            <i class="fa-solid fa-arrow-left me-2"></i> Back to Dashboard
        </a>
        <span class="ms-auto fw-bold text-dark small"><i class="fa-solid fa-piggy-bank me-1 text-primary"></i> Savings Hub</span>
    </div>
</nav>

<div class="container pb-5">
  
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


  <div class="row g-4">
    
    <div class="col-lg-4">
      <div class="card card-custom p-4 sticky-top" style="top: 20px; z-index: 1;">
        
        <div class="balance-box d-flex justify-content-between align-items-center">
            <span class="small fw-bold text-uppercase ls-1">Available</span>
            <span class="h5 fw-bold mb-0">$<?php echo number_format($balance, 2); ?></span>
        </div>

        <h5 class="fw-bold mb-3">Create New Goal</h5>
        <form method="post" autocomplete="off">
            <input type="hidden" name="action" value="create_goal">
            
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Goal Name</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-tag text-muted"></i></span>
                    <input type="text" class="form-control" name="goal_name" placeholder="e.g. New Laptop" required>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">Target Amount</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-dollar-sign text-muted"></i></span>
                    <input type="number" class="form-control" name="target_amount" step="0.01" min="1" placeholder="0.00" required>
                </div>
            </div>
            
            <button class="btn btn-primary-custom" type="submit">
                <i class="fa-solid fa-plus me-2"></i> Create Goal
            </button>
        </form>
        
        <div class="mt-4 pt-3 border-top text-center text-muted small">
            <i class="fa-solid fa-lock me-1"></i> Savings are kept separate from your spending balance.
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <h5 class="fw-bold mb-3 text-dark">My Savings Goals</h5>
      
      <?php if (!$goals): ?>
        <div class="card card-custom p-5 text-center">
            <div class="mb-3">
                <i class="fa-solid fa-piggy-bank fs-1 text-light bg-light rounded-circle p-4 text-muted" style="background-color: #f1f5f9 !important;"></i>
            </div>
            <h6 class="fw-bold text-dark">No goals yet</h6>
            <p class="text-muted small">Start saving for something special today.</p>
        </div>
      <?php else: ?>
        
        <div class="d-flex flex-column gap-3">
            <?php foreach ($goals as $g): 
                $current = (float)$g['current_amount'];
                $target = (float)$g['target_amount'];
                $pct = $target > 0 ? min(100, ($current / $target) * 100) : 0;
                $isComplete = $pct >= 100;
            ?>
            <div class="goal-card">
                <div class="d-flex justify-content-between align-items-end mb-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">
                            <?php echo htmlspecialchars((string)$g['goal_name']); ?>
                            <?php if ($isComplete): ?>
                                <span class="badge bg-success ms-2 rounded-pill"><i class="fa-solid fa-check me-1"></i> Done</span>
                            <?php endif; ?>
                        </h5>
                        <div class="small text-muted">
                            <span class="fw-bold text-dark">$<?php echo number_format($current, 2); ?></span> 
                            of $<?php echo number_format($target, 2); ?>
                        </div>
                    </div>
                    <div class="fw-bold small <?php echo $isComplete ? 'text-success' : 'text-primary'; ?>">
                        <?php echo (int)$pct; ?>%
                    </div>
                </div>

                <div class="progress mb-4">
                    <div class="progress-bar <?php echo $isComplete ? 'complete' : ''; ?>" role="progressbar" style="width: <?php echo (int)$pct; ?>%"></div>
                </div>

                <?php if (!$isComplete): ?>
                <form method="post" class="mt-3">
                    <input type="hidden" name="action" value="transfer">
                    <input type="hidden" name="goal_id" value="<?php echo (int)$g['goal_id']; ?>">
                    
                    <label class="small fw-bold text-muted mb-1">Add funds to this goal</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted">$</span>
                        <input type="number" class="form-control form-control-transfer border-end-0" name="amount" placeholder="Amount" step="0.01" min="0.01" required>
                        <button class="btn btn-transfer" type="submit">Transfer</button>
                    </div>
                </form>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

      <?php endif; ?>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>