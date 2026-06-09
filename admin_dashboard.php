<?php
require_once __DIR__ . '/common.php';
requireLogin('admin');
$accounts = loadAccounts();
$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard - Student Grade Calculation System</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?php echo escape($_SESSION['user']['name']); ?>.</p>
    <?php if ($error): ?>
      <div class="card"><p style="color:#b91c1c;"><?php echo escape($error); ?></p></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="card"><p style="color:#166534;"><?php echo escape($success); ?></p></div>
    <?php endif; ?>
    <section class="card admin-panel">
      <div class="panel-heading">
        <div>
          <h2>Manage Teacher and Student Accounts</h2>
          <p>Use the panel below to create new users and see a quick summary of existing teacher and student accounts.</p>
        </div>
        <div class="panel-summary">
          <div class="summary-card">
            <div>
              <h3><?php echo count($accounts['teacher']); ?></h3>
              <p>Teacher accounts</p>
            </div>
          </div>
          <div class="summary-card">
            <div>
              <h3><?php echo count($accounts['student']); ?></h3>
              <p>Student accounts</p>
            </div>
          </div>
        </div>
      </div>
      <div class="panel-grid">
        <div class="account-lists">
          <div class="account-list-block">
            <h3>Teachers</h3>
            <ul>
              <?php foreach ($accounts['teacher'] as $teacher): ?>
                <li><?php echo escape($teacher['username'] . ' — ' . $teacher['name']); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="account-list-block">
            <h3>Students</h3>
            <ul>
              <?php foreach ($accounts['student'] as $student): ?>
                <li><?php echo escape($student['username'] . ' — ' . $student['name']); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
        <div class="create-account-form">
          <h3>Create a New Account</h3>
          <p>Admin accounts are configured separately. Create Teacher or Student accounts below and share credentials securely.</p>
          <form method="post" action="manage_accounts.php">
            <label for="role">Role</label>
            <select id="role" name="role" required>
              <option value="teacher">Teacher</option>
              <option value="student">Student</option>
            </select>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required>

            <input type="hidden" name="action" value="add">
            <button type="submit">Create Account</button>
          </form>
        </div>
      </div>
    </section>
    <section class="card">
      <p><a href="logout.php?role=admin">Logout</a></p>
      <p>Quick links:</p>
      <ul>
        <li><a href="teacher_login.php">Teacher login</a></li>
        <li><a href="student_login.php">Student login</a></li>
      </ul>
    </section>
  </main>
</body>
</html>
