<?php
require_once __DIR__ . '/common.php';
if (!empty($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'student') {
    header('Location: student_dashboard.php');
    exit;
}
$error = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Student Login - Student Grade Calculation System</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <h1>Student Login</h1>
    <?php if ($error): ?>
      <div class="card"><p style="color:#b91c1c;"><?php echo escape($error); ?></p></div>
    <?php endif; ?>
    <section class="card">
      <form method="post" action="auth.php?role=student">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login as Student</button>
      </form>
    </section>
    <section class="card">
      <p>Other access:</p>
      <ul>
        <li><a href="admin_login.php">Admin login</a></li>
        <li><a href="teacher_login.php">Teacher login</a></li>
      </ul>
    </section>
  </main>
</body>
</html>
