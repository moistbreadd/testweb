<?php
// session_start();

// // SECURITY CHECK: If no session exists, kick them back to the login page
// if (!isset($_SESSION['studentnumber']) && !isset($_SESSION['staffnumber'])) {
//     header("Location: login.php");
//     exit();
// }

// // Get the logged-in user's data
// $userName = isset($_SESSION['studentname']) ? $_SESSION['studentname'] : $_SESSION['staffname'];
// $userRole = isset($_SESSION['user_role']) ? ucfirst($_SESSION['user_role']) : 'Student';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | UiTM FBS</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>

  <header class="top-nav">
    <div class="nav-container">
      <div class="logo">
        <a href="index.php" style="text-decoration: none;">
          <span class="logo-uitm">UiTM</span>
          <span class="logo-point">FBS</span>
        </a>
      </div>
      <div class="nav-links">
        <span style="margin-right: 16px; font-weight: 600; color: #4b5563;">
          Hello, <?php echo htmlspecialchars($userName); ?>
        </span>
        <a href="logout.php" class="btn-solid" style="background-color: #dc2626;">Logout</a>
      </div>
    </div>
  </header>

  <main class="main-content">
    <div class="section-header">
      <h2>Your Dashboard</h2>
      <span class="category-badge"><?php echo $userRole; ?> Account</span>
    </div>

    <div class="grid" style="grid-template-columns: 1fr;">
      <article class="facility-card" style="padding: 24px; text-align: left; cursor: default;">
        <h3>Welcome to UiTM Raub One-Stop Facilities Booking</h3>
        <p style="color: #6b7280; margin-top: 8px;">
          From here, you will be able to track your pending requests, view approved bookings, and manage your campus activities.
        </p>
        <br>
        <a href="index.php" class="btn-solid">Browse Facilities to Book</a>
      </article>
    </div>
  </main>

</body>
</html>