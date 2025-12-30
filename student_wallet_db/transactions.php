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

// Get Wallet ID
$walletId = 0;
$stmt = $conn->prepare("SELECT wallet_id FROM wallets WHERE student_id = ? AND status = 'active'");
$stmt->bind_param('i', $studentId);
$stmt->execute();
$walletId = (int)($stmt->get_result()->fetch_assoc()['wallet_id'] ?? 0);
$stmt->close();

// Fetch Transactions
$rows = [];
if ($walletId > 0) {
    // Limit to 50 for performance, or add pagination in future
    $stmt = $conn->prepare('SELECT created_at, description, amount, type FROM transactions WHERE wallet_id = ? ORDER BY created_at DESC LIMIT 50');
    $stmt->bind_param('i', $walletId);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Transactions - StudentWallet</title>
  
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
    .header-bg {
      background: var(--primary-gradient);
      padding-bottom: 100px; /* Space for floating card */
      color: white;
      border-bottom-left-radius: 2rem;
      border-bottom-right-radius: 2rem;
    }

    /* Navbar */
    .navbar-trans .nav-link {
      color: rgba(255,255,255,0.8);
      font-weight: 500;
    }
    .navbar-trans .nav-link:hover, .navbar-trans .nav-link.active {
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
    .content-container {
      margin-top: -80px;
    }

    /* Card & Table */
    .card-table {
      background: white;
      border: none;
      border-radius: 1rem;
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      overflow: hidden;
    }

    .table thead th {
      background-color: #f8fafc;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--text-muted);
      font-weight: 600;
      border-bottom: 1px solid #e2e8f0;
      padding: 1rem 1.5rem;
    }

    .table tbody td {
      padding: 1rem 1.5rem;
      vertical-align: middle;
      border-bottom: 1px solid #f1f5f9;
      color: var(--text-dark);
    }
    
    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table-hover tbody tr:hover {
        background-color: #fdfcff;
    }

    /* Icons and Badges */
    .trans-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        margin-right: 1rem;
    }
    .icon-credit { background-color: #dcfce7; color: #166534; }
    .icon-debit { background-color: #fee2e2; color: #991b1b; }

    .badge-credit { background-color: #dcfce7; color: #166534; }
    .badge-debit { background-color: #fee2e2; color: #991b1b; }

    .amount-credit { color: #166534; font-weight: 600; }
    .amount-debit { color: #991b1b; font-weight: 600; }
  </style>
</head>
<body>

<div class="header-bg">
  <nav class="navbar navbar-expand-lg navbar-dark navbar-trans pt-4">
    <div class="container">
      <a class="navbar-brand fw-bold" href="dashboard.php"><i class="fa-solid fa-wallet me-2"></i>StudentWallet</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#transNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="transNav">
        <ul class="navbar-nav align-items-center gap-3">
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link active" href="transactions.php">Transactions</a></li>
          <li class="nav-item"><a class="nav-link" href="savings.php">Savings</a></li>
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
    <h1 class="display-6 fw-bold">Transaction History</h1>
    <p class="lead opacity-75">Track your spending and income.</p>
  </div>
</div>

<div class="container content-container pb-5">
  <div class="card card-table">
    <div class="card-body p-0">
      
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th scope="col">Date & Time</th>
              <th scope="col">Description</th>
              <th scope="col">Type</th>
              <th scope="col" class="text-end">Amount</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr>
                <td colspan="4" class="text-center py-5">
                   <div class="text-muted">
                       <i class="fa-solid fa-receipt fs-1 mb-3 opacity-25"></i>
                       <p class="mb-0 fw-medium">No transactions found.</p>
                       <p class="small opacity-75">Your activity will show up here.</p>
                   </div>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($rows as $r): 
                  $isCredit = $r['type'] === 'Credit';
              ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                        <div class="trans-icon <?php echo $isCredit ? 'icon-credit' : 'icon-debit'; ?> d-none d-md-flex">
                            <i class="fa-solid <?php echo $isCredit ? 'fa-arrow-down' : 'fa-arrow-up'; ?>"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark"><?php echo date('M d, Y', strtotime($r['created_at'])); ?></div>
                            <div class="small text-muted"><?php echo date('h:i A', strtotime($r['created_at'])); ?></div>
                        </div>
                    </div>
                  </td>
                  <td>
                    <span class="fw-medium text-dark"><?php echo htmlspecialchars((string)$r['description']); ?></span>
                  </td>
                  <td>
                    <span class="badge rounded-pill <?php echo $isCredit ? 'badge-credit' : 'badge-debit'; ?> px-3 py-2">
                        <?php echo htmlspecialchars((string)$r['type']); ?>
                    </span>
                  </td>
                  <td class="text-end">
                    <span class="<?php echo $isCredit ? 'amount-credit' : 'amount-debit'; ?>">
                        <?php echo $isCredit ? '+' : '-'; ?> $<?php echo number_format((float)$r['amount'], 2); ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
  
  <div class="text-center mt-4 text-muted small">
      Showing recent transactions. <a href="#" class="text-decoration-none">Load more</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>